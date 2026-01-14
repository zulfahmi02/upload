<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Income;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BankController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $query = Bank::query();

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('account_number', 'like', '%' . $search . '%')
                  ->orWhere('account_name', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $banks = $query->orderBy('name')->paginate(10);

        // Cache stats untuk 5 menit
        $stats = Cache::remember('bank_stats', 300, function() {
            return [
                'total_banks' => Bank::count(),
                'active_banks' => Bank::where('status', 'aktif')->count(),
                'total_initial' => Bank::sum('initial_balance'),
                'total_current' => Bank::where('status', 'aktif')->sum('current_balance'),
            ];
        });

        return view('pages.bank', compact('banks', 'stats', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:10',
            'account_number' => 'required|string|max:50|unique:banks',
            'account_name' => 'required|string|max:255',
            'branch' => 'nullable|string|max:255',
            'initial_balance' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'color' => 'nullable|string|max:20',
        ]);

        $validated['current_balance'] = $validated['initial_balance'];

        Bank::create($validated);

        return redirect()->route('bank.index')
            ->with('success', 'Bank berhasil ditambahkan!');
    }

    public function show(Bank $bank)
    {
        return response()->json($bank);
    }

    public function update(Request $request, Bank $bank)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:10',
            'account_number' => 'required|string|max:50|unique:banks,account_number,' . $bank->id,
            'account_name' => 'required|string|max:255',
            'branch' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
            'color' => 'nullable|string|max:20',
        ]);

        $bank->update($validated);

        return redirect()->route('bank.index')
            ->with('success', 'Data bank berhasil diperbarui!');
    }

    public function destroy(Bank $bank)
    {
        $bank->delete();

        return redirect()->route('bank.index')
            ->with('success', 'Bank berhasil dihapus!');
    }

    public function mutation(Request $request, Bank $bank)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $incomes = Income::where('bank_id', $bank->id)
            ->where('payment_method', 'bank')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->transaction_date->format('d-m-Y'),
                    'time' => $item->created_at->format('H:i'),
                    'type' => 'Kredit',
                    'description' => $item->description ?? $item->customer_name,
                    'amount' => $item->amount,
                    'sort' => $item->transaction_date->format('Y-m-d') . ' ' . $item->created_at->format('H:i:s'),
                ];
            });

        $expenses = Expense::where('bank_id', $bank->id)
            ->where('payment_method', 'bank')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->transaction_date->format('d-m-Y'),
                    'time' => $item->created_at->format('H:i'),
                    'type' => 'Debet',
                    'description' => $item->description,
                    'amount' => $item->amount,
                    'sort' => $item->transaction_date->format('Y-m-d') . ' ' . $item->created_at->format('H:i:s'),
                ];
            });

        $mutations = $incomes->concat($expenses)
            ->sortByDesc('sort')
            ->values()
            ->map(function ($m) {
                // ensure amount is numeric
                $m['amount'] = (float) $m['amount'];
                return $m;
            });

        // compute starting balance as initial_balance plus all mutations before startDate
        $initial = (float) ($bank->initial_balance ?? 0);

        $creditBefore = Income::where('bank_id', $bank->id)
            ->where('payment_method', 'bank')
            ->where('transaction_date', '<', $startDate)
            ->sum('amount');

        $debitBefore = Expense::where('bank_id', $bank->id)
            ->where('payment_method', 'bank')
            ->where('transaction_date', '<', $startDate)
            ->sum('amount');

        $startingBalance = $initial + (float) $creditBefore - (float) $debitBefore;

        // totals in range
        $creditInRange = $incomes->sum('amount');
        $debitInRange = $expenses->sum('amount');

        $endingBalance = $startingBalance + (float) $creditInRange - (float) $debitInRange;

        return response()->json([
            'bank' => $bank,
            'mutations' => $mutations,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'starting_balance' => $startingBalance,
            'ending_balance' => $endingBalance,
        ]);
    }
}
