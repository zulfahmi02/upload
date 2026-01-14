<?php

namespace App\Http\Controllers;

use App\Models\PaymentGateway;
use App\Models\Bank;
use App\Models\PaymentGatewayTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentGatewayController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('query', '');

        $gateways = PaymentGateway::all();
        $banks = Bank::where('status', 'aktif')->get();

        $transactions = PaymentGatewayTransaction::with('paymentGateway', 'bank')
            ->when($query, function ($q) use ($query) {
                $q->whereRaw('LOWER(transaction_number) LIKE ? OR LOWER(notes) LIKE ?', ['%'.Str::lower($query).'%','%'.Str::lower($query).'%']);
            })
            ->orderBy('transaction_date', 'desc')
            ->paginate(10);

        // Return rendered HTML for AJAX table loads
        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('pages.payment-gateway', compact('gateways', 'banks', 'transactions', 'query'))->render();
        }

        return view('pages.payment-gateway', compact('gateways', 'banks', 'transactions', 'query'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|string|max:50',
            'api_key' => 'nullable|string',
            'secret_key' => 'nullable|string',
            'is_sandbox' => 'boolean',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $validated['available_balance'] = 0;
        $validated['pending_balance'] = 0;

        PaymentGateway::create($validated);

        return redirect()->route('payment-gateway.index')
            ->with('success', 'Payment Gateway berhasil ditambahkan!');
    }

    public function update(Request $request, PaymentGateway $paymentGateway)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|string|max:50',
            'api_key' => 'nullable|string',
            'secret_key' => 'nullable|string',
            'is_sandbox' => 'boolean',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $paymentGateway->update($validated);

        return redirect()->route('payment-gateway.index')
            ->with('success', 'Payment Gateway berhasil diperbarui!');
    }

    public function destroy(PaymentGateway $paymentGateway)
    {
        $paymentGateway->delete();

        return redirect()->route('payment-gateway.index')
            ->with('success', 'Payment Gateway berhasil dihapus!');
    }

    public function updateBalance(Request $request, PaymentGateway $paymentGateway)
    {
        $validated = $request->validate([
            'available_balance' => 'required|numeric|min:0',
            'pending_balance' => 'required|numeric|min:0',
        ]);

        $paymentGateway->update([
            'available_balance' => $validated['available_balance'],
            'pending_balance' => $validated['pending_balance'],
        ]);

        return redirect()->route('payment-gateway.index')
            ->with('success', 'Saldo berhasil diperbarui!');
    }

    public function withdraw(Request $request, PaymentGateway $gateway)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10000',
            'bank_id' => 'required|exists:banks,id',
        ]);

        if ($validated['amount'] > $gateway->available_balance) {
            return back()->with('error', 'Saldo tidak mencukupi!');
        }

        $bank = Bank::find($validated['bank_id']);

        $gateway->decrement('available_balance', $validated['amount']);
        $bank->increment('current_balance', $validated['amount']);

        // Record gateway withdrawal transaction
        $transactionNumber = 'PGW-W-' . date('YmdHis') . '-' . uniqid();
        PaymentGatewayTransaction::create([
            'payment_gateway_id' => $gateway->id,
            'type' => 'withdraw',
            'amount' => $validated['amount'],
            'bank_id' => $validated['bank_id'],
            'transaction_number' => $transactionNumber,
            'transaction_date' => now(),
            'notes' => 'Withdraw to bank',
        ]);

        return redirect()->route('payment-gateway.index')
            ->with('success', 'Penarikan dana berhasil diajukan!');
    }
}
