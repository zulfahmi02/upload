<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Bank;
use App\Models\Collector;
use App\Models\User;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayTransaction;
use App\Models\Receivable;
use App\Models\ReceivablePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Carbon\Carbon;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $query = Income::with(['bank', 'collector', 'paymentGateway'])
            ->orderBy('transaction_date', 'desc');

        if (!empty($search)) {
            $query->whereRaw('LOWER(customer_name) LIKE ? OR LOWER(description) LIKE ?', ['%'.Str::lower($search).'%','%'.Str::lower($search).'%']);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        $incomes = $query->paginate(10);

        // Cache summary statistics for 5 minutes
        $totalIncome = Cache::remember('total_income_sum', 300, function() {
            return Income::sum('amount');
        });

        $cacheKeyMonthly = 'monthly_income_' . now()->format('Y-m');
        $monthlyIncome = Cache::remember($cacheKeyMonthly, 300, function() {
            return Income::whereMonth('transaction_date', now()->month)
                ->whereYear('transaction_date', now()->year)
                ->sum('amount');
        });

        // Cache active banks list for 10 minutes
        $banks = Cache::remember('active_banks', 600, function() {
            return Bank::where('status', 'aktif')->get();
        });
        $collectors = Collector::all();
        $paymentGateways = PaymentGateway::where('status', 'aktif')->get();
        $receivables = Receivable::where('status', '!=', 'lunas')
            ->with('collector')
            ->orderBy('due_date')
            ->get();

        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('pages.pemasukan', compact(
                'incomes',
                'totalIncome',
                'monthlyIncome',
                'banks',
                'collectors',
                'paymentGateways',
                'receivables',
                'search'
            ))->render();
        }

        return view('pages.pemasukan', compact(
            'incomes',
            'totalIncome',
            'monthlyIncome',
            'banks',
            'collectors',
            'paymentGateways',
            'receivables'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'category' => 'required|string',
            'payment_method' => 'required|in:tunai,bank,gateway,tempo',
            'bank_id' => 'nullable|exists:banks,id',
            'payment_gateway_id' => 'nullable|exists:payment_gateways,id',
            'receivable_id' => 'nullable|exists:receivables,id',
            'collector_id' => 'nullable|exists:collectors,id',
            'description' => 'nullable|string',
            'transaction_date' => 'required|date',
            'due_date' => 'nullable|date',
            'payment_status' => 'nullable|in:lunas,belum_lunas',
            'cash_notes' => 'nullable|string',
            'phone' => 'nullable|string',
        ]);

        // For tempo: ONLY create receivable record, DO NOT create income yet
        if ($request->payment_method === 'tempo') {
            // Create receivable record and attach collector if provided
            $receivable = \App\Models\Receivable::create([
                'customer_name' => $request->customer_name,
                'phone' => $request->phone ?? null,
                'collector_id' => $request->collector_id ?? null,
                'category' => $request->category,
                'total_amount' => $request->amount,
                'paid_amount' => 0,
                'due_date' => $request->due_date,
                'status' => 'aktif',
                'notes' => $request->description ?? 'Piutang dari transaksi tempo',
            ]);

            // If a collector was assigned, update their total_receivable
            if ($receivable->collector_id) {
                $collector = Collector::find($receivable->collector_id);
                if ($collector) {
                    $collector->increment('total_receivable', $receivable->total_amount);
                }
            }

            // Clear dashboard cache
            $this->clearDashboardCache();

            return redirect()->route('piutang.index')
                ->with('success', 'Piutang berhasil ditambahkan! Income akan tercatat saat piutang dibayar.');
        }

        // For non-tempo payments: create income record
        $validated['user_id'] = Auth::id();
        $validated['reference_number'] = 'INC-' . date('Ymd') . '-' . str_pad(Income::count() + 1, 4, '0', STR_PAD_LEFT);

        $income = Income::create($validated);

        // If payment via gateway, record gateway transaction
        if ($request->payment_method === 'gateway' && $request->payment_gateway_id) {
            $transactionNumber = 'PGW-D-' . date('YmdHis') . '-' . uniqid();
            PaymentGatewayTransaction::create([
                'payment_gateway_id' => $request->payment_gateway_id,
                'type' => 'deposit',
                'amount' => $request->amount,
                'bank_id' => null,
                'transaction_number' => $transactionNumber,
                'transaction_date' => $request->transaction_date ?? now(),
                'notes' => 'Income via gateway',
            ]);
        }

        // Update bank balance if payment method is bank
        if ($request->payment_method === 'bank' && $request->bank_id) {
            $bank = Bank::find($request->bank_id);
            $bank->increment('current_balance', $request->amount);
        }

        // Update payment gateway balance
        if ($request->payment_method === 'gateway' && $request->payment_gateway_id) {
            $gateway = PaymentGateway::find($request->payment_gateway_id);
            $gateway->increment('available_balance', $request->amount);
        }

        // Handle bayar-piutang: update receivable and collector
        if ($request->category === 'bayar-piutang' && $request->receivable_id) {
            $receivable = Receivable::find($request->receivable_id);

            // Update receivable paid amount
            $receivable->increment('paid_amount', $request->amount);

            // Check if now fully paid
            $isFullyPaid = $receivable->paid_amount >= $receivable->total_amount;
            if ($isFullyPaid) {
                $receivable->update(['status' => 'lunas']);
            }

            // Link income to receivable and set collector from receivable
            $income->update([
                'receivable_id' => $receivable->id,
                'collector_id' => $receivable->collector_id, // Auto from receivable
            ]);

            // Update collector if assigned on receivable
            if ($receivable->collector_id) {
                $collector = Collector::find($receivable->collector_id);
                if ($collector) {
                    $collector->increment('total_paid', $request->amount);

                    // Auto-update collector status to 'lunas' if fully paid
                    if ($collector->total_paid >= $collector->total_receivable) {
                        $collector->update(['status' => 'lunas']);
                    }
                }
            }
        }

        return redirect()->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil ditambahkan!');
    }

    public function show(Income $pemasukan)
    {
        return response()->json($pemasukan->load(['bank', 'collector', 'paymentGateway']));
    }

    public function update(Request $request, Income $pemasukan)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'category' => 'required|string',
            'payment_method' => 'required|in:tunai,bank,gateway',
            'bank_id' => 'nullable|exists:banks,id',
            'description' => 'nullable|string',
            'transaction_date' => 'required|date',
        ]);

        // Revert old bank balance
        if ($pemasukan->payment_method === 'bank' && $pemasukan->bank_id) {
            $oldBank = Bank::find($pemasukan->bank_id);
            $oldBank->decrement('current_balance', $pemasukan->amount);
        }

        $pemasukan->update($validated);

        // Update new bank balance
        if ($request->payment_method === 'bank' && $request->bank_id) {
            $bank = Bank::find($request->bank_id);
            $bank->increment('current_balance', $request->amount);
        }

        return redirect()->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil diperbarui!');
    }

    public function destroy(Income $pemasukan)
    {
        // Delete linked receivable payment if exists
        if ($pemasukan->receivable_id) {
            $receivable = Receivable::find($pemasukan->receivable_id);
            if ($receivable) {
                // Revert paid_amount
                $receivable->decrement('paid_amount', $pemasukan->amount);
                // Delete related receivable payment
                ReceivablePayment::where('income_id', $pemasukan->id)->delete();
            }
        }
        
        // Revert bank balance
        if ($pemasukan->payment_method === 'bank' && $pemasukan->bank_id) {
            $bank = Bank::find($pemasukan->bank_id);
            $bank->decrement('current_balance', $pemasukan->amount);
        }
        
        // Revert payment gateway balance
        if ($pemasukan->payment_method === 'gateway' && $pemasukan->payment_gateway_id) {
            $gateway = PaymentGateway::find($pemasukan->payment_gateway_id);
            $gateway->decrement('available_balance', $pemasukan->amount);
        }

        $pemasukan->delete();

        return redirect()->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil dihapus!');
    }

    private function clearDashboardCache()
    {
        // Clear dashboard cache for all users
        $users = \App\Models\User::pluck('id');
        foreach ($users as $userId) {
            foreach (['daily', 'monthly', 'yearly'] as $period) {
                Cache::forget('dashboard_data_' . $userId . '_' . $period . '_' . \Carbon\Carbon::now()->format('Y-m-d-H'));
            }
        }
    }

    public function exportExcel()
    {
        // Export logic here
        return back()->with('info', 'Fitur export sedang dalam pengembangan.');
    }
}
