<?php

namespace App\Http\Controllers;

use App\Models\Receivable;
use App\Models\Bank;
use App\Models\PaymentGateway;
use App\Models\ReceivablePayment;
use App\Models\Collector;
use Illuminate\Http\Request;

class ReceivableController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $query = Receivable::with('income');

        if (!empty($search)) {
            $query->whereRaw('LOWER(customer_name) LIKE ?', ['%' . strtolower($search) . '%']);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $receivables = $query->orderBy('due_date')->paginate(10);
        $banks = Bank::where('status', 'aktif')->get();
        $paymentGateways = PaymentGateway::where('status', 'aktif')->get();
        $collectors = Collector::all();

        $stats = [
            'total_receivable' => Receivable::sum('total_amount'),
            'total_paid' => Receivable::sum('paid_amount'),
            'remaining' => Receivable::sum('total_amount') - Receivable::sum('paid_amount'),
            'overdue_count' => Receivable::where('status', '!=', 'lunas')
                ->whereNotNull('due_date')
                ->where('due_date', '<', now())
                ->count(),
        ];

        if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('pages.piutang', compact('receivables', 'banks', 'paymentGateways', 'collectors', 'stats', 'search'));
        }

        return view('pages.piutang', compact('receivables', 'banks', 'paymentGateways', 'collectors', 'stats', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'collector_id' => 'nullable|exists:collectors,id',
            'category' => 'required|string',
            'total_amount' => 'required|numeric|min:1',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:2000',
        ]);

        $validated['paid_amount'] = 0;
        $validated['status'] = 'aktif';

        $receivable = Receivable::create($validated);

        // Update collector's total_receivable if collector is assigned
        if ($validated['collector_id']) {
            $collector = Collector::find($validated['collector_id']);
            $collector->increment('total_receivable', $validated['total_amount']);
        }

        return redirect()->route('piutang.index')
            ->with('success', 'Piutang berhasil ditambahkan!');
    }

    public function show(Receivable $piutang)
    {
        return response()->json($piutang);
    }

    public function update(Request $request, Receivable $piutang)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => 'required|string',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:2000',
        ]);

        $piutang->update($validated);

        return redirect()->route('piutang.index')
            ->with('success', 'Piutang berhasil diperbarui!');
    }

    public function destroy(Receivable $piutang)
    {
        // Delete related income records
        $piutang->income()->delete();

        // Delete related receivable payments
        $piutang->payments()->delete();

        $piutang->delete();

        return redirect()->route('piutang.index')
            ->with('success', 'Piutang berhasil dihapus!');
    }

    public function payment(Request $request, Receivable $receivable)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:tunai,bank',
            'bank_id' => 'required_if:payment_method,bank|nullable|exists:banks,id',
            'notes' => 'nullable|string|max:2000',
        ]);

        // Validate payment does not exceed remaining receivable
        $remaining = $receivable->total_amount - $receivable->paid_amount;
        if ($validated['amount'] > $remaining) {
            return back()->with('error', 'Jumlah pembayaran (Rp ' . number_format($validated['amount'], 0, ',', '.') . ') melebihi sisa piutang (Rp ' . number_format($remaining, 0, ',', '.') . ')');
        }

        // Create Income record for the payment
        $income = \App\Models\Income::create([
            'user_id' => auth()->id(),
            'customer_name' => $receivable->customer_name,
            'amount' => $validated['amount'],
            'category' => 'bayar-piutang',
            'payment_method' => $validated['payment_method'],
            'bank_id' => $validated['bank_id'] ?? null,
            'payment_gateway_id' => $validated['payment_gateway_id'] ?? null,
            'collector_id' => $receivable->collector_id,
            'receivable_id' => $receivable->id,
            'description' => 'Pembayaran Piutang dari ' . $receivable->customer_name,
            'reference_number' => 'INC-' . date('Ymd') . '-' . str_pad(\App\Models\Income::count() + 1, 4, '0', STR_PAD_LEFT),
            'transaction_date' => now(),
        ]);

        // Update receivable paid amount
        $receivable->increment('paid_amount', $validated['amount']);

        // Check if now fully paid
        $isFullyPaid = $receivable->paid_amount >= $receivable->total_amount;
        if ($isFullyPaid) {
            $receivable->update(['status' => 'lunas']);
        }

        // Record payment in receivable_payments table
        $transactionNumber = 'RP-' . date('YmdHis') . '-' . uniqid();
        ReceivablePayment::create([
            'receivable_id' => $receivable->id,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'bank_id' => $validated['bank_id'] ?? null,
            'payment_gateway_id' => $validated['payment_gateway_id'] ?? null,
            'transaction_number' => $transactionNumber,
            'transaction_date' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        // Increase bank balance if payment method is bank
        if ($validated['payment_method'] === 'bank' && $validated['bank_id']) {
            $bank = Bank::find($validated['bank_id']);
            $bank->increment('current_balance', $validated['amount']);
        }

        // Update collector if assigned
        if ($receivable->collector_id) {
            $collector = \App\Models\Collector::find($receivable->collector_id);
            $collector->increment('total_paid', $validated['amount']);

            // Auto-update collector status to 'lunas' if fully paid
            if ($collector->total_paid >= $collector->total_receivable) {
                $collector->update(['status' => 'lunas']);
            }
        }

        return redirect()->route('piutang.index')
            ->with('success', 'Pembayaran piutang berhasil dicatat!');
    }
}
