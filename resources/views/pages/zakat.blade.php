@extends('layouts.app')

@section('title', 'Zakat Penghasilan')
@section('page-title', 'Zakat Penghasilan')
@section('page-subtitle', 'Hitung dan bayar zakat penghasilan')

@section('content')
<div class="space-y-6">
    {{-- Top Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Card Kiri - Total Zakat dengan Gradient --}}
        <div class="rounded-2xl p-8" style="background: linear-gradient(135deg, #14b8a6, #0d9488);">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center bg-white/20 backdrop-blur-sm">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-white text-lg">Zakat Penghasilan</h3>
                    <p class="text-white/80 text-sm">Total zakat yang harus dibayar</p>
                </div>
            </div>

            <div class="mt-8 mb-8">
                <p class="text-white/70 text-sm mb-2">Total Laba</p>
                <p id="gradient-laba" class="text-white font-bold text-3xl mb-6">Rp {{ number_format($netIncome, 0, ',', '.') }}</p>

                <div class="h-px bg-white/20 my-6"></div>

                <p class="text-white/70 text-sm mb-2">Zakat Penghasilan (2.5%)</p>
                <p id="gradient-zakat" class="text-white font-bold text-4xl">Rp {{ number_format($zakatAmount, 0, ',', '.') }}</p>
            </div>

            @if($isWajibZakat && $zakatAmount > 0)
            <button onclick="openPaymentModal()" class="w-full px-6 py-4 rounded-xl text-white font-semibold shadow-lg" style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3);">
                Bayar Zakat
            </button>
            @else
            <button disabled class="w-full px-6 py-4 rounded-xl text-white font-semibold bg-white/10 cursor-not-allowed">
                Bayar Zakat
            </button>
            <p class="text-white/60 text-xs text-center mt-3">Belum wajib zakat atau zakat sudah 0</p>
            @endif
        </div>

        {{-- Card Kanan - Form Perhitungan --}}
        <div class="rounded-2xl p-6" style="background: var(--card); border: 1px solid var(--border);">
            <h3 class="font-semibold mb-6 text-lg" style="color: var(--text);">Perhitungan Detail</h3>

            <div class="space-y-4 mb-6">
                <div class="p-4 rounded-xl" style="background: var(--bg);">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm text-slate-500">Total Laba</span>
                        <span id="display-laba" class="font-bold text-lg" style="color: var(--text);">Rp {{ number_format($netIncome, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-3 pb-3" style="border-bottom: 1px solid var(--border);">
                        <span class="text-xs text-slate-400">Nisab (85gr emas)</span>
                        <span class="text-xs font-medium text-slate-500">Rp {{ number_format($nisab, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-3 pb-3" style="border-bottom: 1px solid var(--border);">
                        <span class="text-xs text-slate-400">Penghasilan Zakat</span>
                        <span id="detail-penghasilan" class="text-xs font-medium text-slate-500">Rp {{ number_format($netIncome, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-400">Persentase</span>
                        <span class="text-xs font-medium text-slate-500">2.5%</span>
                    </div>
                </div>
            </div>

            <form id="calculate-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Laba Bersih</label>
                    <input type="number" id="manual-laba" name="laba" value="{{ $netIncome }}" min="0" step="1000" class="w-full px-4 py-3 rounded-lg text-sm font-medium" style="background: var(--bg); color: var(--text); border: 1px solid var(--border);" placeholder="Masukkan laba bersih">
                </div>
                <button type="submit" class="w-full px-6 py-3.5 rounded-lg text-white font-semibold text-sm shadow-md hover:shadow-lg transition-all" style="background: linear-gradient(135deg, #0ea5e9, #0284c7);">
                    Hitung Zakat
                </button>
            </form>
        </div>
    </div>

    {{-- Riwayat Zakat Table --}}
    <div class="rounded-2xl overflow-hidden" style="background: var(--card); border: 1px solid var(--border);">
        <div class="px-5 py-4 flex items-center justify-between" style="border-bottom: 1px solid var(--border);">
            <h3 class="font-semibold" style="color: var(--text);">Riwayat Zakat</h3>
            <span class="text-xs text-slate-500">Pembayaran Tahun</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead style="background: var(--bg);">
                    <tr class="text-left text-sm text-slate-500">
                        <th class="px-5 py-4 font-medium">Periode</th>
                        <th class="px-5 py-4 font-medium text-right">Laba</th>
                        <th class="px-5 py-4 font-medium text-right">Zakat</th>
                        <th class="px-5 py-4 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="border-color: var(--border);">
                    @forelse($zakatHistory as $zakat)
                    <tr class="table-row">
                        <td class="px-5 py-4">
                            <span class="font-medium" style="color: var(--text);">{{ $zakat->year }}</span>
                            @if($zakat->expense)
                            <p class="text-xs text-green-500 mt-1">💰 Tercatat di Pengeluaran: {{ $zakat->expense->reference_number }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <span class="font-semibold text-sky-500">{{ $zakat->formatted_penghasilan_bersih }}</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <span class="font-bold text-teal-600 dark:text-teal-400">{{ $zakat->formatted_amount }}</span>
                        </td>
                        <td class="px-5 py-4">
                            @if($zakat->status === 'dibayar')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Dibayar
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-xs font-medium">
                                Belum Dibayar
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-12 text-center">
                            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <p class="text-slate-500">Belum ada riwayat pembayaran zakat</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Payment Modal --}}
<div id="payment-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closePaymentModal()"></div>

        <div class="relative rounded-2xl p-6 max-w-md w-full" style="background: var(--card); border: 1px solid var(--border);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold" style="color: var(--text);">Bayar Zakat</h3>
                <button onclick="closePaymentModal()" class="p-1 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('zakat.pay') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="year" id="payment-year" value="{{ $year }}">
                <input type="hidden" name="penghasilan_bersih" id="payment-penghasilan-bersih" value="{{ $netIncome }}">
                <input type="hidden" name="amount" id="payment-amount" value="{{ $zakatAmount }}">

                <div class="p-4 rounded-lg" style="background: var(--bg);">
                    <p class="text-sm text-slate-500 mb-1">Total Zakat yang Akan Dibayar</p>
                    <p id="modal-zakat-amount" class="text-2xl font-bold text-teal-600 dark:text-teal-400">Rp {{ number_format($zakatAmount, 0, ',', '.') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Metode Pembayaran</label>
                    <select name="payment_method" id="payment-method-select" required class="w-full px-4 py-2.5 rounded-lg text-sm" style="background: var(--bg); color: var(--text); border: 1px solid var(--border);" onchange="togglePaymentMethodFields()">
                        <option value="">Pilih Metode</option>
                        <option value="tunai">Tunai</option>
                        <option value="bank">Bank</option>
                        <option value="gateway">Payment Gateway</option>
                    </select>
                </div>

                <div id="bank-field" class="hidden">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pilih Bank</label>
                    <select name="bank_id" class="w-full px-4 py-2.5 rounded-lg text-sm" style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="">Pilih Bank</option>
                        @foreach($banks as $bank)
                        <option value="{{ $bank->id }}">{{ $bank->name }} - {{ $bank->account_number }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="gateway-field" class="hidden">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pilih Payment Gateway</label>
                    <select name="payment_gateway_id" class="w-full px-4 py-2.5 rounded-lg text-sm" style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="">Pilih Gateway</option>
                        @foreach($paymentGateways as $gateway)
                        <option value="{{ $gateway->id }}">{{ $gateway->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Catatan (Opsional)</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-2.5 rounded-lg text-sm" style="background: var(--bg); color: var(--text); border: 1px solid var(--border);" placeholder="Tambahkan catatan jika diperlukan"></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closePaymentModal()" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80" style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2.5 rounded-lg text-white font-medium" style="background: linear-gradient(135deg, #14b8a6, #0d9488);">
                        Bayar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentZakatData = {
    year: {{ $year }},
    income: {{ $totalIncome }},
    expense: {{ $totalExpense }},
    net: {{ $netIncome }},
    zakat: {{ $zakatAmount }}
};

document.getElementById('calculate-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const laba = parseFloat(document.getElementById('manual-laba').value) || 0;
    const zakat = laba * 0.025; // 2.5%

    // Update tampilan
    document.getElementById('gradient-laba').textContent = 'Rp ' + laba.toLocaleString('id-ID');
    document.getElementById('gradient-zakat').textContent = 'Rp ' + zakat.toLocaleString('id-ID');
    document.getElementById('display-laba').textContent = 'Rp ' + laba.toLocaleString('id-ID');
    document.getElementById('detail-penghasilan').textContent = 'Rp ' + laba.toLocaleString('id-ID');

    // Update current data
    currentZakatData = {
        year: {{ $year }},
        income: 0,
        expense: 0,
        net: laba,
        zakat: zakat
    };
});

function openPaymentModal() {
    document.getElementById('payment-year').value = currentZakatData.year;
    document.getElementById('payment-penghasilan-bersih').value = currentZakatData.net;
    document.getElementById('payment-amount').value = currentZakatData.zakat;
    document.getElementById('modal-zakat-amount').textContent = 'Rp ' + currentZakatData.zakat.toLocaleString('id-ID');
    document.getElementById('payment-modal').classList.remove('hidden');
}

function closePaymentModal() {
    document.getElementById('payment-modal').classList.add('hidden');
}

function togglePaymentMethodFields() {
    const method = document.getElementById('payment-method-select').value;
    const bankField = document.getElementById('bank-field');
    const gatewayField = document.getElementById('gateway-field');

    bankField.classList.add('hidden');
    gatewayField.classList.add('hidden');

    if (method === 'bank') {
        bankField.classList.remove('hidden');
        bankField.querySelector('select').required = true;
        gatewayField.querySelector('select').required = false;
    } else if (method === 'gateway') {
        gatewayField.classList.remove('hidden');
        gatewayField.querySelector('select').required = true;
        bankField.querySelector('select').required = false;
    } else {
        bankField.querySelector('select').required = false;
        gatewayField.querySelector('select').required = false;
    }
}
</script>
@endpush
@endsection
