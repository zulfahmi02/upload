@extends('layouts.app')

@section('title', 'Settlement')
@section('page-title', 'Settlement')
@section('page-subtitle', 'Transfer dana antar kas')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <button onclick="openSettlement('tunai-to-bank')"
                class="info-card p-5 rounded-xl text-left hover:shadow-lg transition-all"
                style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <h4 class="font-semibold mb-1" style="color: var(--text);">Tunai ke Bank</h4>
                <p class="text-xs text-slate-500">Setorkan kas tunai ke rekening</p>
            </button>

            <button onclick="openSettlement('bank-to-tunai')"
                class="info-card p-5 rounded-xl text-left hover:shadow-lg transition-all"
                style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-start justify-between mb-3">
                    <div
                        class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                        </svg>
                    </div>
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <h4 class="font-semibold mb-1" style="color: var(--text);">Bank ke Tunai</h4>
                <p class="text-xs text-slate-500">Tarik dana ke kas tunai</p>
            </button>

            <div class="info-card p-5 rounded-xl" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-lg bg-sky-100 dark:bg-sky-900/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-slate-500 mb-1">Kas Tunai</p>
                <p class="text-lg font-bold text-sky-500">Rp {{ number_format($cashBalance, 0, ',', '.') }}</p>
            </div>

            <div class="info-card p-5 rounded-xl" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-slate-500 mb-1">Total Saldo Bank</p>
                <p class="text-lg font-bold text-violet-500">Rp {{ number_format($bankBalance, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="rounded-2xl overflow-hidden" style="background: var(--card); border: 1px solid var(--border);">
            <div class="p-4" style="border-bottom: 1px solid var(--border);">
                <h3 class="font-semibold" style="color: var(--text);">Riwayat Settlement</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead style="background: var(--bg);">
                        <tr class="text-left text-sm text-slate-500">
                            <th class="px-5 py-4 font-medium">Tanggal</th>
                            <th class="px-5 py-4 font-medium">No. Transaksi</th>
                            <th class="px-5 py-4 font-medium">Tipe</th>
                            <th class="px-5 py-4 font-medium">Dari</th>
                            <th class="px-5 py-4 font-medium">Ke</th>
                            <th class="px-5 py-4 font-medium text-right">Nominal</th>
                            <th class="px-5 py-4 font-medium text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color: var(--border);">
                        @forelse($settlements as $settlement)
                            <tr class="table-row">
                                <td class="px-5 py-4" style="color: var(--text);">
                                    {{ $settlement->transaction_date->format('d M Y') }}
                                </td>
                                <td class="px-5 py-4 font-mono text-sm" style="color: var(--text);">
                                    {{ $settlement->transaction_number }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium"
                                        style="{{ $settlement->type === 'tunai-to-bank' ? 'background-color: #e0f2fe; color: #0c4a6e; border: 1px solid #bae6fd;' : 'background-color: #d1fae5; color: #064e3b; border: 1px solid #a7f3d0;' }}">
                                        {{ $settlement->type_label }}
                                    </span>
                                </td>
                                <td class="px-5 py-4" style="color: var(--text);">{{ $settlement->from_source }}</td>
                                <td class="px-5 py-4" style="color: var(--text);">{{ $settlement->to_destination }}</td>
                                <td class="px-5 py-4 text-right font-semibold" style="color: var(--text);">
                                    {{ $settlement->formatted_amount }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if($settlement->status === 'completed')
                                        <span class="px-2 py-1 rounded-full text-xs font-medium"
                                            style="background-color: #d1fae5; color: #064e3b; border: 1px solid #a7f3d0;">Selesai</span>
                                    @elseif($settlement->status === 'pending')
                                        <span class="px-2 py-1 rounded-full text-xs font-medium"
                                            style="background-color: #fef3c7; color: #78350f; border: 1px solid #fde68a;">Pending</span>
                                    @elseif($settlement->status === 'cancelled')
                                        <span class="px-2 py-1 rounded-full text-xs font-medium"
                                            style="background-color: #ffe4e6; color: #881337; border: 1px solid #fecdd3;">Dibatalkan</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs font-medium"
                                            style="background-color: #f1f5f9; color: #0f172a; border: 1px solid #e2e8f0;">{{ ucfirst($settlement->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-slate-500">Belum ada riwayat settlement</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="modal-settlement" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl p-6" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Buat Settlement</h3>
                <button onclick="closeModal('modal-settlement')">✕</button>
            </div>
            <form action="{{ route('settlement.store') }}" method="POST" class="space-y-4">
                @csrf
                <!-- Hidden input untuk tipe transfer, akan diisi otomatis dari tombol yang diklik -->
                <input type="hidden" name="type" id="settlement-type" required>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Bank *</label>
                    <select name="bank_id" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}">{{ $bank->name }} - {{ $bank->account_number }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nominal *</label>
                    <input type="number" name="amount" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Tanggal *</label>
                    <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required
                        class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-settlement')" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white">Proses</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openSettlement(type) {
            // Set hidden input value
            const typeInput = document.getElementById('settlement-type');
            if (typeInput) {
                typeInput.value = type;
            }

            // Update modal title
            const typeLabel = type === 'tunai-to-bank' ? 'Tunai → Bank' : 'Bank → Tunai';
            const modalTitle = document.querySelector('#modal-settlement h3');
            if (modalTitle) {
                modalTitle.textContent = 'Buat Settlement: ' + typeLabel;
            }

            // Open modal
            openModal('modal-settlement');
        }
    </script>
@endpush