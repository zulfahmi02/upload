<?php

namespace App\Http\Controllers;

use App\Models\Settlement;
use App\Models\Bank;
use Illuminate\Http\Request;

class SettlementController extends Controller
{
    public function index(Request $request)
    {
        $query = Settlement::with('bank')->orderBy('transaction_date', 'desc');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $settlements = $query->paginate(10);
        $banks = Bank::where('status', 'aktif')->get();

        // Get cash balance (sum of tunai incomes - sum of tunai expenses + settlements)
        $cashBalance = \App\Models\Income::where('payment_method', 'tunai')->sum('amount')
            - \App\Models\Expense::where('payment_method', 'tunai')->sum('amount');

        // Adjust cash balance based on settlements
        $tunaiToBank = Settlement::where('type', 'tunai-to-bank')->sum('amount');
        $bankToTunai = Settlement::where('type', 'bank-to-tunai')->sum('amount');
        $cashBalance = $cashBalance - $tunaiToBank + $bankToTunai;

        $bankBalance = Bank::where('status', 'aktif')->sum('current_balance');

        return view('pages.settlement', compact('settlements', 'banks', 'cashBalance', 'bankBalance'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:tunai-to-bank,bank-to-tunai',
            'bank_id' => 'required|exists:banks,id',
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        // Validate source funds before creating settlement
        if ($validated['type'] === 'tunai-to-bank') {
            // Calculate current cash balance
            $cashIncome = \App\Models\Income::where('payment_method', 'tunai')->sum('amount');
            $cashExpense = \App\Models\Expense::where('payment_method', 'tunai')->sum('amount');
            $cashSettlementOut = Settlement::where('type', 'tunai-to-bank')->sum('amount');
            $cashSettlementIn = Settlement::where('type', 'bank-to-tunai')->sum('amount');
            $cashBalance = $cashIncome - $cashExpense - $cashSettlementOut + $cashSettlementIn;

            if ($cashBalance < $validated['amount']) {
                return back()->with('error', 'Saldo tunai tidak mencukupi. Saldo saat ini: Rp ' . number_format($cashBalance, 0, ',', '.'));
            }
        } else {
            // For bank-to-tunai, check bank balance
            $bank = Bank::find($validated['bank_id']);
            if ($bank->current_balance < $validated['amount']) {
                return back()->with('error', 'Saldo bank ' . $bank->name . ' tidak mencukupi. Saldo saat ini: Rp ' . number_format($bank->current_balance, 0, ',', '.'));
            }
        }

        $validated['transaction_number'] = 'STL-' . date('Ymd') . '-' . str_pad(Settlement::count() + 1, 4, '0', STR_PAD_LEFT);
        $validated['status'] = 'completed';

        if ($validated['type'] === 'tunai-to-bank') {
            $validated['from_source'] = 'Kas Tunai';
            $validated['to_destination'] = Bank::find($validated['bank_id'])->name;
        } else {
            $validated['from_source'] = Bank::find($validated['bank_id'])->name;
            $validated['to_destination'] = 'Kas Tunai';
        }

        $settlement = Settlement::create($validated);

        // Update bank balance
        $bank = Bank::find($validated['bank_id']);
        if ($validated['type'] === 'tunai-to-bank') {
            $bank->increment('current_balance', $validated['amount']);
        } else {
            $bank->decrement('current_balance', $validated['amount']);
        }

        return redirect()->route('settlement.index')
            ->with('success', 'Settlement berhasil ditambahkan!');
    }

    public function destroy(Settlement $settlement)
    {
        // Revert bank balance
        $bank = Bank::find($settlement->bank_id);
        if ($settlement->type === 'tunai-to-bank') {
            $bank->decrement('current_balance', $settlement->amount);
        } else {
            $bank->increment('current_balance', $settlement->amount);
        }

        $settlement->delete();

        return redirect()->route('settlement.index')
            ->with('success', 'Settlement berhasil dihapus!');
    }

    public function transfer(Request $request)
    {
        return $this->store($request);
    }
}
