<?php

namespace App\Http\Controllers;

use App\Models\Collector;
use App\Models\Income;
use App\Models\CollectorPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CollectorController extends Controller
{
    public function index(Request $request)
    {
        $query = Collector::query();
        $search = $request->get('search', '');

        if (!empty($search)) {
            $query->whereRaw('LOWER(name) LIKE ? OR LOWER(phone) LIKE ?', ['%'.Str::lower($search).'%','%'.Str::lower($search).'%']);
        }

        // No status filtering: collectors are always considered active

        $collectors = $query->orderBy('name')->paginate(10);

        $stats = [
            'total' => Collector::count(),
            'active' => Collector::count(),
            'total_receivable' => Collector::sum('total_receivable'),
            'total_paid' => Collector::sum('total_paid'),
            'remaining' => Collector::sum('total_receivable') - Collector::sum('total_paid'),
        ];

        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('pages.collector', compact('collectors', 'stats', 'search'))->render();
        }

        return view('pages.collector', compact('collectors', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'total_receivable' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['total_paid'] = 0;
        $validated['total_receivable'] = $validated['total_receivable'] ?? 0;
        // Ensure collector is active by default
        $validated['status'] = 'aktif';

        Collector::create($validated);

        return redirect()->route('collector.index')
            ->with('success', 'Collector berhasil ditambahkan!');
    }

    public function show(Collector $collector)
    {
        return response()->json($collector);
    }

    public function update(Request $request, Collector $collector)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Keep collector status as aktif
        $validated['status'] = 'aktif';

        $collector->update($validated);

        return redirect()->route('collector.index')
            ->with('success', 'Data collector berhasil diperbarui!');
    }

    public function destroy(Collector $collector)
    {
        $collector->delete();

        return redirect()->route('collector.index')
            ->with('success', 'Collector berhasil dihapus!');
    }

    public function detail(Collector $collector)
    {
        $payments = \App\Models\CollectorPayment::where('collector_id', $collector->id)
            ->orderBy('transaction_date', 'desc')
            ->get();

        return response()->json([
            'collector' => $collector,
            'payments' => $payments,
        ]);
    }

    public function payment(Request $request, Collector $collector)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:tunai,bank',
            'bank_id' => 'nullable|exists:banks,id',
            'notes' => 'nullable|string',
        ]);

        $collector->increment('total_paid', $validated['amount']);

        // Check if fully paid
        if ($collector->total_paid >= $collector->total_receivable) {
            $collector->update(['status' => 'lunas']);
        }

        // Record collector payment
        $transactionNumber = 'CP-' . date('YmdHis') . '-' . uniqid();
        CollectorPayment::create([
            'collector_id' => $collector->id,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'bank_id' => $validated['bank_id'] ?? null,
            'transaction_number' => $transactionNumber,
            'transaction_date' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('collector.index')
            ->with('success', 'Pembayaran piutang berhasil dicatat!');
    }
}
