<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\ZakatPayment;
use App\Models\Bank;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ZakatController extends Controller
{
    private const ZAKAT_RATE = 0.025; // 2.5%
    private const NISAB_GOLD_GRAM = 85; // 85 gram emas

    public function index(Request $request)
    {
        $year = $request->get('year', now()->year);
        $goldPrice = $request->get('gold_price', 1100000); // Harga emas per gram (default)

        $nisab = self::NISAB_GOLD_GRAM * $goldPrice;

        $totalIncome = Income::whereYear('transaction_date', $year)->sum('amount');
        $totalExpense = Expense::whereYear('transaction_date', $year)->sum('amount');
        $netIncome = $totalIncome - $totalExpense;

        $isWajibZakat = $netIncome >= $nisab;
        $zakatAmount = $isWajibZakat ? $netIncome * self::ZAKAT_RATE : 0;

        $monthlyData = [];
        for ($month = 1; $month <= 12; $month++) {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($year, $month, 1)->endOfMonth();

            $income = Income::whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
            $expense = Expense::whereBetween('transaction_date', [$startDate, $endDate])->sum('amount');
            $net = $income - $expense;
            $zakat = $net > 0 ? $net * self::ZAKAT_RATE : 0;

            $monthlyData[] = [
                'month' => $startDate->translatedFormat('F'),
                'income' => $income,
                'expense' => $expense,
                'net' => $net,
                'zakat' => $zakat,
            ];
        }

        // Get zakat payment history
        $zakatHistory = ZakatPayment::with(['bank', 'paymentGateway', 'expense'])
            ->where('user_id', auth()->id())
            ->orderBy('year', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get payment methods for modal
        $banks = Bank::where('status', 'aktif')->get();
        $paymentGateways = PaymentGateway::where('status', 'aktif')->get();

        return view('pages.zakat', compact(
            'year', 'goldPrice', 'nisab', 'totalIncome', 'totalExpense',
            'netIncome', 'isWajibZakat', 'zakatAmount', 'monthlyData',
            'zakatHistory', 'banks', 'paymentGateways'
        ));
    }

    public function calculate(Request $request)
    {
        $year = $request->get('year', now()->year);

        $totalIncome = Income::whereYear('transaction_date', $year)->sum('amount');
        $totalExpense = Expense::whereYear('transaction_date', $year)->sum('amount');
        $netIncome = $totalIncome - $totalExpense;
        $zakatAmount = $netIncome > 0 ? $netIncome * self::ZAKAT_RATE : 0;

        return response()->json([
            'success' => true,
            'year' => $year,
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'net_income' => $netIncome,
            'zakat_amount' => $zakatAmount,
            'zakat_rate' => self::ZAKAT_RATE * 100 . '%',
            'formatted_income' => 'Rp ' . number_format($totalIncome, 0, ',', '.'),
            'formatted_expense' => 'Rp ' . number_format($totalExpense, 0, ',', '.'),
            'formatted_net' => 'Rp ' . number_format($netIncome, 0, ',', '.'),
            'formatted_zakat' => 'Rp ' . number_format($zakatAmount, 0, ',', '.'),
        ]);
    }

    public function pay(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer',
            'penghasilan_bersih' => 'required|numeric|min:0',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:tunai,bank,gateway',
            'bank_id' => 'required_if:payment_method,bank|nullable|exists:banks,id',
            'payment_gateway_id' => 'required_if:payment_method,gateway|nullable|exists:payment_gateways,id',
            'notes' => 'nullable|string|max:2000',
        ]);

        // Check if already paid for this year
        $existingPayment = ZakatPayment::where('user_id', auth()->id())
            ->where('year', $validated['year'])
            ->where('status', 'dibayar')
            ->first();

        if ($existingPayment) {
            return back()->with('error', 'Zakat untuk tahun ' . $validated['year'] . ' sudah dibayar sebelumnya pada ' . $existingPayment->payment_date->format('d/m/Y'));
        }

        // Check balance before payment (for tunai method)
        if ($validated['payment_method'] === 'tunai') {
            // Calculate current cash balance
            $cashIncome = \App\Models\Income::where('payment_method', 'tunai')->sum('amount');
            $cashExpense = \App\Models\Expense::where('payment_method', 'tunai')->sum('amount');
            $cashSettlementOut = \App\Models\Settlement::where('type', 'tunai-to-bank')->sum('amount');
            $cashSettlementIn = \App\Models\Settlement::where('type', 'bank-to-tunai')->sum('amount');
            $cashBalance = $cashIncome - $cashExpense - $cashSettlementOut + $cashSettlementIn;

            if ($cashBalance <= 0 || $cashBalance < $validated['amount']) {
                return back()->with('error', 'Saldo tunai tidak mencukupi. Saldo saat ini: Rp ' . number_format($cashBalance, 0, ',', '.') . ', Dibutuhkan: Rp ' . number_format($validated['amount'], 0, ',', '.'));
            }
        }

        // Check balance before payment (for bank method)
        if ($validated['payment_method'] === 'bank' && isset($validated['bank_id'])) {
            $bank = Bank::find($validated['bank_id']);
            if ($bank->current_balance < $validated['amount']) {
                return back()->with('error', 'Saldo bank ' . $bank->name . ' tidak mencukupi. Saldo saat ini: Rp ' . number_format($bank->current_balance, 0, ',', '.'));
            }
        }

        if ($validated['payment_method'] === 'gateway' && isset($validated['payment_gateway_id'])) {
            $gateway = PaymentGateway::find($validated['payment_gateway_id']);
            if ($gateway->available_balance < $validated['amount']) {
                return back()->with('error', 'Saldo ' . $gateway->provider . ' tidak mencukupi. Saldo saat ini: Rp ' . number_format($gateway->available_balance, 0, ',', '.'));
            }
        }

        try {
            DB::beginTransaction();

            // Create expense record
            $expense = Expense::create([
                'user_id' => auth()->id(),
                'category' => 'Zakat Penghasilan',
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'bank_id' => $validated['bank_id'] ?? null,
                'payment_gateway_id' => $validated['payment_gateway_id'] ?? null,
                'recipient' => 'Lembaga Zakat',
                'reference_number' => 'ZKT-' . date('Ymd') . '-' . str_pad(Expense::count() + 1, 4, '0', STR_PAD_LEFT),
                'description' => 'Pembayaran Zakat Penghasilan Tahun ' . $validated['year'],
                'transaction_date' => now(),
                'notes' => $validated['notes'],
            ]);

            // Create zakat payment record
            $zakatPayment = ZakatPayment::create([
                'user_id' => auth()->id(),
                'year' => $validated['year'],
                'penghasilan_bersih' => $validated['penghasilan_bersih'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'bank_id' => $validated['bank_id'] ?? null,
                'payment_gateway_id' => $validated['payment_gateway_id'] ?? null,
                'expense_id' => $expense->id,
                'status' => 'dibayar',
                'notes' => $validated['notes'],
                'payment_date' => now(),
            ]);

            // Link expense to zakat payment bidirectionally
            $expense->update(['zakat_payment_id' => $zakatPayment->id]);

            // Update bank balance if payment method is bank
            if ($validated['payment_method'] === 'bank' && isset($validated['bank_id'])) {
                $bank = Bank::find($validated['bank_id']);
                if ($bank) {
                    $bank->decrement('current_balance', $validated['amount']);
                }
            }

            // Update payment gateway balance if payment method is gateway
            if ($validated['payment_method'] === 'gateway' && isset($validated['payment_gateway_id'])) {
                $gateway = PaymentGateway::find($validated['payment_gateway_id']);
                if ($gateway) {
                    $gateway->decrement('available_balance', $validated['amount']);
                }
            }

            DB::commit();

            return redirect()->route('zakat.index', ['year' => $validated['year']])
                ->with('success', 'Alhamdulillah, pembayaran zakat berhasil dicatat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
