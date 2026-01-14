<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Bank;
use App\Models\PaymentGateway;
use App\Models\Debt;
use App\Models\DebtPayment;
use App\Models\PaymentGatewayTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $query = Expense::with(['bank', 'debt', 'tax', 'zakatPayment'])->orderBy('transaction_date', 'desc');

        if (!empty($search)) {
            $query->whereRaw('LOWER(description) LIKE ? OR LOWER(recipient) LIKE ?', ['%' . Str::lower($search) . '%', '%' . Str::lower($search) . '%']);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $expenses = $query->paginate(10);

        // Cache summary statistics for 5 minutes
        $totalExpense = Cache::remember('total_expense_sum', 300, function () {
            return Expense::sum('amount');
        });

        $cacheKeyMonthly = 'monthly_expense_' . now()->format('Y-m');
        $monthlyExpense = Cache::remember($cacheKeyMonthly, 300, function () {
            return Expense::whereMonth('transaction_date', now()->month)
                ->whereYear('transaction_date', now()->year)
                ->sum('amount');
        });

        // Cache active banks and payment gateways for 10 minutes
        $banks = Cache::remember('active_banks', 600, function () {
            return Bank::where('status', 'aktif')->get();
        });

        $paymentGateways = Cache::remember('active_payment_gateways', 600, function () {
            return PaymentGateway::where('status', 'aktif')->get();
        });

        // Cache unpaid debts for 5 minutes
        $debts = Cache::remember('unpaid_debts', 300, function () {
            return Debt::where('status', '!=', 'lunas')->get();
        });

        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('pages.pengeluaran', compact(
                'expenses',
                'totalExpense',
                'monthlyExpense',
                'banks',
                'paymentGateways',
                'debts',
                'search'
            ))->render();
        }

        return view('pages.pengeluaran', compact(
            'expenses',
            'totalExpense',
            'monthlyExpense',
            'banks',
            'paymentGateways',
            'debts',
            'search'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'category' => 'required|string',
            'payment_method' => 'required|in:tunai,bank,tempo,paylater',
            'bank_id' => 'required_if:payment_method,bank|nullable|exists:banks,id',
            'debt_id' => 'nullable|exists:debts,id',
            'recipient' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
            'transaction_date' => 'required|date',
            'due_date' => 'required_if:payment_method,tempo|nullable|date|after_or_equal:today',
            'payment_status' => 'nullable|in:lunas,belum_lunas',
            'cash_notes' => 'nullable|string|max:2000',
            'installments' => 'nullable|numeric|min:1',
            'paylater_due_date' => 'required_if:payment_method,paylater|nullable|date|after_or_equal:today',
        ]);

        // Check balance before creating expense (except for tempo and paylater)
        if ($request->payment_method === 'tunai') {
            // Calculate current cash balance
            $cashIncome = \App\Models\Income::where('payment_method', 'tunai')->sum('amount');
            $cashExpense = \App\Models\Expense::where('payment_method', 'tunai')->sum('amount');
            $cashSettlementOut = \App\Models\Settlement::where('type', 'tunai-to-bank')->sum('amount');
            $cashSettlementIn = \App\Models\Settlement::where('type', 'bank-to-tunai')->sum('amount');
            $cashBalance = $cashIncome - $cashExpense - $cashSettlementOut + $cashSettlementIn;

            if ($cashBalance < $validated['amount']) {
                return back()->with('error', 'Saldo tunai tidak mencukupi. Saldo saat ini: Rp ' . number_format($cashBalance, 0, ',', '.'));
            }
        }

        if ($request->payment_method === 'bank' && $request->bank_id) {
            $bank = Bank::find($request->bank_id);
            if ($bank->current_balance <= 0 || $bank->current_balance < $validated['amount']) {
                return back()->with('error', 'Saldo bank ' . $bank->name . ' tidak mencukupi. Saldo saat ini: Rp ' . number_format($bank->current_balance, 0, ',', '.'));
            }
        }

        $validated['user_id'] = Auth::id();
        $validated['reference_number'] = 'EXP-' . date('Ymd') . '-' . str_pad(Expense::count() + 1, 4, '0', STR_PAD_LEFT);

        $expense = Expense::create($validated);

        // For tempo: create debt record (don't decrease bank/gateway balance yet)
        if ($request->payment_method === 'tempo') {
            // Create debt record
            $debt = Debt::create([
                'creditor_name' => $request->recipient ?? 'Tidak disebutkan',
                'category' => $request->category,
                'total_amount' => $request->amount,
                'paid_amount' => 0,
                'due_date' => $request->due_date ?? now()->addDays(30),
                'status' => 'aktif',
                'notes' => 'Hutang dari pengeluaran tempo: ' . $request->description,
            ]);

            // Link expense to debt
            $expense->update(['debt_id' => $debt->id]);
        } elseif ($request->payment_method === 'paylater') {
            // For paylater: create debt record and redirect to hutang page
            $debt = Debt::create([
                'creditor_name' => $request->recipient ?? 'Tidak disebutkan',
                'category' => $request->category,
                'total_amount' => $request->amount,
                'paid_amount' => 0,
                'due_date' => $request->paylater_due_date ?? now()->addDays(30),
                'status' => 'aktif',
                'notes' => 'Hutang paylater dari pengeluaran: ' . $request->description,
            ]);

            // Link expense to debt
            $expense->update(['debt_id' => $debt->id]);

            // Redirect to hutang page instead of pengeluaran page
            return redirect()->route('hutang.index')
                ->with('success', 'Pengeluaran paylater berhasil ditambahkan dan tercatat sebagai hutang!');
        } else {
            // For non-tempo/paylater payments, decrease bank balance immediately

            // Decrease bank balance if payment method is bank
            if ($request->payment_method === 'bank' && $request->bank_id) {
                $bank = Bank::find($request->bank_id);
                $bank->decrement('current_balance', $request->amount);
            }

            // Update debt if assigned (for bayar-hutang category with non-tempo/paylater payment)
            if ($request->debt_id && $request->category === 'bayar-hutang') {
                $debt = Debt::find($request->debt_id);
                $debt->increment('paid_amount', $request->amount);

                // Auto-update status to 'lunas' if fully paid
                if ($debt->paid_amount >= $debt->total_amount) {
                    $debt->update(['status' => 'lunas']);
                }
            }
        }

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan!');
    }

    public function show(Expense $pengeluaran)
    {
        return response()->json($pengeluaran->load('bank'));
    }

    public function update(Request $request, Expense $pengeluaran)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'category' => 'required|string',
            'payment_method' => 'required|in:tunai,bank',
            'bank_id' => 'nullable|exists:banks,id',
            'recipient' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'transaction_date' => 'required|date',
        ]);

        // Revert old bank balance
        if ($pengeluaran->payment_method === 'bank' && $pengeluaran->bank_id) {
            $oldBank = Bank::find($pengeluaran->bank_id);
            $oldBank->increment('current_balance', $pengeluaran->amount);
        }

        $pengeluaran->update($validated);

        // Update new bank balance
        if ($request->payment_method === 'bank' && $request->bank_id) {
            $bank = Bank::find($request->bank_id);
            $bank->decrement('current_balance', $request->amount);
        }

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui!');
    }

    public function destroy(Expense $pengeluaran)
    {
        // Revert bank balance first (before deletion)
        if ($pengeluaran->payment_method === 'bank' && $pengeluaran->bank_id) {
            $bank = Bank::find($pengeluaran->bank_id);
            $bank->increment('current_balance', $pengeluaran->amount);
        }

        // For expenses linked to debt payments made through ExpenseController
        // We need to revert the debt paid_amount
        if ($pengeluaran->debt_id && $pengeluaran->category === 'bayar-hutang') {
            $debt = Debt::find($pengeluaran->debt_id);
            if ($debt) {
                // Revert paid_amount when deleting expense
                $debt->decrement('paid_amount', $pengeluaran->amount);

                // Update debt status back to aktif if it was lunas
                if ($debt->status === 'lunas' && $debt->paid_amount < $debt->total_amount) {
                    $debt->update(['status' => 'aktif']);
                }
            }
        }

        $pengeluaran->delete();

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus!');
    }

    public function exportExcel()
    {
        return back()->with('info', 'Fitur export sedang dalam pengembangan.');
    }
}
