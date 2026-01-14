<?php

namespace App\Http\Controllers;

use App\Models\Tax;
use App\Models\Bank;
use App\Models\PaymentGateway;
use App\Models\TaxPayment;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaxController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $query = Tax::with('expense');

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('tax_type', 'like', '%' . $search . '%')
                  ->orWhere('period', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $taxes = $query->orderBy('due_date', 'desc')->paginate(10);
        $banks = Bank::where('status', 'aktif')->get();
        $paymentGateways = PaymentGateway::where('status', 'aktif')->get();

        $currentMonth = now()->format('Y-m');

        $stats = [
            'current_month' => Tax::where('period', $currentMonth)->sum('amount'),
            'paid' => Tax::where('status', 'sudah_bayar')->sum('amount'),
            'unpaid' => Tax::where('status', 'belum_bayar')->sum('amount'),
        ];

        // Return full view for AJAX requests
        if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('pages.pajak', compact('taxes', 'banks', 'paymentGateways', 'stats', 'search'));
        }

        return view('pages.pajak', compact('taxes', 'banks', 'paymentGateways', 'stats', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'period' => 'required|string',
            'tax_type' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:2000',
        ]);

        $validated['status'] = 'belum_bayar';

        Tax::create($validated);

        return redirect()->route('pajak.index')
            ->with('success', 'Pajak berhasil ditambahkan!');
    }

    public function show(Tax $pajak)
    {
        return response()->json($pajak);
    }

    public function update(Request $request, Tax $pajak)
    {
        $validated = $request->validate([
            'period' => 'required|string',
            'tax_type' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:2000',
        ]);

        $pajak->update($validated);

        return redirect()->route('pajak.index')
            ->with('success', 'Pajak berhasil diperbarui!');
    }

    public function destroy(Tax $pajak)
    {
        // Delete related expense records
        $pajak->expense()->delete();

        $pajak->delete();

        return redirect()->route('pajak.index')
            ->with('success', 'Pajak berhasil dihapus!');
    }

    public function payment(Request $request, Tax $pajak = null)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:tunai,bank',
            'bank_id' => 'required_if:payment_method,bank|nullable|exists:banks,id',
            'notes' => 'nullable|string|max:2000',
        ]);

        // Support fallback when JS didn't set route model binding: accept tax_id in request
        $tax = $pajak;
        if (!$tax) {
            $taxId = $request->input('tax_id');
            $tax = Tax::find($taxId);
            if (!$tax) {
                return redirect()->route('pajak.index')->with('error', 'Pajak tidak ditemukan.');
            }
        }

        // Validate tax is not already paid
        if ($tax->status === 'sudah_bayar') {
            return back()->with('error', 'Pajak ini sudah dibayar sebelumnya.');
        }

        // Check balance before payment (for tunai method)
        if ($validated['payment_method'] === 'tunai') {
            // Calculate current cash balance
            $cashIncome = \App\Models\Income::where('payment_method', 'tunai')->sum('amount');
            $cashExpense = \App\Models\Expense::where('payment_method', 'tunai')->sum('amount');
            $cashSettlementOut = \App\Models\Settlement::where('type', 'tunai-to-bank')->sum('amount');
            $cashSettlementIn = \App\Models\Settlement::where('type', 'bank-to-tunai')->sum('amount');
            $cashBalance = $cashIncome - $cashExpense - $cashSettlementOut + $cashSettlementIn;

            if ($cashBalance <= 0 || $cashBalance < $tax->amount) {
                return back()->with('error', 'Saldo tunai tidak mencukupi. Saldo saat ini: Rp ' . number_format($cashBalance, 0, ',', '.') . ', Dibutuhkan: Rp ' . number_format($tax->amount, 0, ',', '.'));
            }
        }

        // Check balance before payment (for bank method)
        if ($validated['payment_method'] === 'bank' && $validated['bank_id']) {
            $bank = Bank::find($validated['bank_id']);
            if ($bank->current_balance <= 0) {
                return back()->with('error', 'Saldo bank ' . $bank->name . ' adalah Rp 0. Mohon tambahkan saldo terlebih dahulu.');
            }
            if ($bank->current_balance < $tax->amount) {
                return back()->with('error', 'Saldo bank ' . $bank->name . ' tidak mencukupi. Saldo saat ini: Rp ' . number_format($bank->current_balance, 0, ',', '.'));
            }
        }

        $validated['status'] = 'sudah_bayar';
        $validated['payment_date'] = now();

        $tax->update($validated);

        // Record tax payment
        $transactionNumber = 'TP-' . date('YmdHis') . '-' . uniqid();
        TaxPayment::create([
            'tax_id' => $tax->id,
            'amount' => $tax->amount,
            'payment_method' => $validated['payment_method'],
            'bank_id' => $validated['bank_id'] ?? null,
            'payment_gateway_id' => $validated['payment_gateway_id'] ?? null,
            'transaction_number' => $transactionNumber,
            'transaction_date' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        // Create Expense record for all payment methods
        $expenseData = [
            'user_id' => Auth::id(),
            'description' => 'Pembayaran Pajak - ' . $tax->tax_type . ' (' . $tax->period . ')',
            'amount' => $tax->amount,
            'category' => 'pajak',
            'payment_method' => $validated['payment_method'],
            'bank_id' => $validated['bank_id'] ?? null,
            'payment_gateway_id' => $validated['payment_gateway_id'] ?? null,
            'recipient' => 'Kantor Pajak',
            'reference_number' => 'EXP-' . date('Ymd') . '-' . str_pad(Expense::count() + 1, 4, '0', STR_PAD_LEFT),
            'transaction_date' => now(),
            'notes' => $validated['notes'] ?? null,
        ];

        $expense = Expense::create($expenseData);

        // Link tax to expense
        $tax->update(['expense_id' => $expense->id]);
        $expense->update(['tax_id' => $tax->id]);

        // Decrease bank balance if payment method is bank
        if ($validated['payment_method'] === 'bank' && $validated['bank_id']) {
            $bank = Bank::find($validated['bank_id']);
            $bank->decrement('current_balance', $tax->amount);
        }

        // Return JSON for AJAX requests, redirect for regular form submissions
        if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'message' => 'Pembayaran pajak berhasil dicatat!',
                'tax' => $tax
            ]);
        }

        return redirect()->route('pajak.index')
            ->with('success', 'Pembayaran pajak berhasil dicatat!');
    }
}
