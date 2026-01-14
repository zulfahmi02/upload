<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Bank;
use App\Models\PaymentGateway;
use App\Models\DebtPayment;
use Illuminate\Http\Request;

class DebtController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $query = Debt::with(['income', 'expense']);

        if (!empty($search)) {
            $query->whereRaw('LOWER(creditor_name) LIKE ?', ['%' . strtolower($search) . '%']);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $debts = $query->orderBy('due_date')->paginate(10);
        $banks = Bank::where('status', 'aktif')->get();
        $paymentGateways = PaymentGateway::where('status', 'aktif')->get();

        $stats = [
            'total_debt' => Debt::sum('total_amount'),
            'total_paid' => Debt::sum('paid_amount'),
            'remaining' => Debt::sum('total_amount') - Debt::sum('paid_amount'),
            'overdue_count' => Debt::where('status', '!=', 'lunas')
                ->where('due_date', '<', now())
                ->count(),
        ];

        if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('pages.hutang', compact('debts', 'banks', 'paymentGateways', 'stats', 'search'));
        }

        return view('pages.hutang', compact('debts', 'banks', 'paymentGateways', 'stats', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'creditor_name' => 'required|string|max:255',
            'category' => 'required|string',
            'total_amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:tunai,bank',
            'bank_id' => 'required_if:payment_method,bank|nullable|exists:banks,id',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:2000',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['paid_amount'] = 0;
        $validated['status'] = 'aktif';

        // Create income record to track cash flow when receiving debt money
        $income = new \App\Models\Income();
        $income->user_id = auth()->id();
        $income->customer_name = $validated['creditor_name'];
        $income->description = 'Penerimaan Hutang dari ' . $validated['creditor_name'];
        $income->amount = $validated['total_amount'];
        $income->transaction_date = now();
        $income->category = 'Hutang';
        $income->payment_method = $validated['payment_method'];
        $income->bank_id = $validated['bank_id'] ?? null;
        $income->reference_number = 'HUT-IN-' . date('YmdHis') . '-' . uniqid();
        $income->save();

        // Create debt record and link to income
        $validated['income_id'] = $income->id;
        $debt = Debt::create($validated);

        // Increase balance based on payment method (when receiving debt money)
        if ($request->payment_method === 'bank' && $request->bank_id) {
            $bank = Bank::find($request->bank_id);
            $bank->increment('current_balance', $request->total_amount);
        }

        // NOTE: For 'tunai' method, the income record will automatically increase kas tunai
        // because kas tunai is calculated from incomes where payment_method = 'tunai'

        return redirect()->route('hutang.index')
            ->with('success', 'Hutang berhasil ditambahkan!');
    }

    public function show(Debt $hutang)
    {
        return response()->json($hutang);
    }

    public function update(Request $request, Debt $hutang)
    {
        $validated = $request->validate([
            'creditor_name' => 'required|string|max:255',
            'category' => 'required|string',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:2000',
        ]);

        $hutang->update($validated);

        return redirect()->route('hutang.index')
            ->with('success', 'Hutang berhasil diperbarui!');
    }

    public function destroy(Debt $hutang)
    {
        // Delete related expense records
        $hutang->expense()->delete();

        // Delete related debt payments
        $hutang->payments()->delete();

        $hutang->delete();

        return redirect()->route('hutang.index')
            ->with('success', 'Hutang berhasil dihapus!');
    }

    public function payment(Request $request, Debt $debt)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:tunai,bank',
            'bank_id' => 'required_if:payment_method,bank|nullable|exists:banks,id',
            'notes' => 'nullable|string|max:2000',
        ]);

        // Validate payment does not exceed remaining debt
        $remaining = $debt->total_amount - $debt->paid_amount;
        if ($validated['amount'] > $remaining) {
            return back()->with('error', 'Jumlah pembayaran (Rp ' . number_format($validated['amount'], 0, ',', '.') . ') melebihi sisa hutang (Rp ' . number_format($remaining, 0, ',', '.') . ')');
        }

        // Check balance before payment
        if ($validated['payment_method'] === 'tunai') {
            // Calculate current cash balance
            $cashIncome = \App\Models\Income::where('payment_method', 'tunai')->sum('amount');
            $cashExpense = \App\Models\Expense::where('payment_method', 'tunai')->sum('amount');
            $cashSettlementOut = \App\Models\Settlement::where('type', 'tunai-to-bank')->sum('amount');
            $cashSettlementIn = \App\Models\Settlement::where('type', 'bank-to-tunai')->sum('amount');
            $cashBalance = $cashIncome - $cashExpense - $cashSettlementOut + $cashSettlementIn;

            if ($cashBalance <= 0 || $cashBalance < $validated['amount']) {
                return back()->with('error', 'Saldo tunai tidak mencukupi. Saldo saat ini: Rp ' . number_format($cashBalance, 0, ',', '.'));
            }
        }

        if ($validated['payment_method'] === 'bank' && $validated['bank_id']) {
            $bank = Bank::find($validated['bank_id']);
            if ($bank->current_balance <= 0 || $bank->current_balance < $validated['amount']) {
                return back()->with('error', 'Saldo bank ' . $bank->name . ' tidak mencukupi. Saldo saat ini: Rp ' . number_format($bank->current_balance, 0, ',', '.'));
            }
        }

        $debt->increment('paid_amount', $validated['amount']);

        // Update status if fully paid
        if ($debt->paid_amount >= $debt->total_amount) {
            $debt->update(['status' => 'lunas']);
        }

        // Create expense record to track cash flow when paying debt
        $expense = new \App\Models\Expense();
        $expense->user_id = auth()->id();
        $expense->description = 'Pembayaran Hutang ke ' . $debt->creditor_name;
        $expense->amount = $validated['amount'];
        $expense->transaction_date = now();
        $expense->category = 'Pembayaran Hutang';
        $expense->payment_method = $validated['payment_method'];
        $expense->bank_id = $validated['bank_id'] ?? null;
        $expense->notes = $validated['notes'] ?? 'Pembayaran untuk hutang: ' . $debt->creditor_name;
        $expense->save();

        // Record payment in debt_payments table
        $transactionNumber = 'DP-' . date('YmdHis') . '-' . uniqid();
        DebtPayment::create([
            'debt_id' => $debt->id,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'bank_id' => $validated['bank_id'] ?? null,
            'transaction_number' => $transactionNumber,
            'transaction_date' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        // Decrease bank balance if payment method is bank (paying debt)
        if ($validated['payment_method'] === 'bank' && $validated['bank_id']) {
            $bank = Bank::find($validated['bank_id']);
            $bank->decrement('current_balance', $validated['amount']);
        }

        // NOTE: For 'tunai' method, the expense record will automatically decrease kas tunai
        // because kas tunai is calculated from expenses where payment_method = 'tunai'

        return redirect()->route('hutang.index')
            ->with('success', 'Pembayaran hutang berhasil dicatat!');
    }

    public function history(Debt $debt)
    {
        return response()->json([
            'debt' => $debt,
            'history' => $debt->payments()->orderByDesc('created_at')->get(),
        ]);
    }
}
