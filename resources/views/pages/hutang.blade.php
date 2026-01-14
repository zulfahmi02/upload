@extends('layouts.app')

@section('title', 'Hutang')
@section('page-title', 'Hutang')
@section('page-subtitle', 'Kelola data hutang perusahaan')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="info-card rounded-xl p-5" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-lg bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center">
                        <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Total Hutang</p>
                        <p class="text-2xl font-bold text-rose-500">Rp
                            {{ number_format($stats['total_debt'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="info-card rounded-xl p-5" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div
                        class="w-12 h-12 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Sudah Dibayar</p>
                        <p class="text-2xl font-bold text-emerald-500">Rp
                            {{ number_format($stats['total_paid'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="info-card rounded-xl p-5" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Sisa Hutang</p>
                        <p class="text-2xl font-bold text-amber-500">Rp
                            {{ number_format($stats['remaining'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-between">
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <input id="hutangSearch" type="text" value="{{ request('search') }}" placeholder="Cari nama kreditur..."
                        class="w-full px-4 py-2 pl-10 rounded-lg text-sm"
                        style="background: var(--card); color: var(--text); border: 1px solid var(--border);"
                        onkeyup="debounceHutang()">
                    <svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            <button onclick="openModal('modal-add-hutang')"
                class="btn-primary px-4 py-2 rounded-lg text-white font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Hutang
            </button>
        </div>

        <div class="rounded-2xl overflow-hidden" style="background: var(--card); border: 1px solid var(--border);">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead style="background: var(--bg);">
                        <tr class="text-left text-sm text-slate-500">
                            <th class="px-4 py-3 font-medium">Kreditur</th>
                            <th class="px-4 py-3 font-medium">Kategori</th>
                            <th class="px-4 py-3 font-medium">Keterangan</th>
                            <th class="px-4 py-3 font-medium text-right">Total Hutang</th>
                            <th class="px-4 py-3 font-medium text-right">Terbayar</th>
                            <th class="px-4 py-3 font-medium text-right">Sisa Hutang</th>
                            <th class="px-4 py-3 font-medium hidden sm:table-cell">Jatuh Tempo</th>
                            <th class="px-4 py-3 font-medium text-center hidden sm:table-cell">Status</th>
                            <th class="px-4 py-3 font-medium text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color: var(--border);">
                        @forelse($debts as $debt)
                            <tr class="table-row hover:bg-slate-50 dark:hover:bg-slate-800/20">
                                <td class="px-4 py-3" style="color: var(--text);">
                                    <p class="font-medium text-sm" title="{{ $debt->creditor_name }}">{{ $debt->creditor_name }}</p>
                                    @if($debt->payment_method)
                                        <p class="text-xs text-blue-600 mt-0.5">
                                            @if($debt->payment_method === 'tunai')
                                                Tunai
                                            @elseif($debt->payment_method === 'bank' && $debt->bank)
                                                {{ $debt->bank->name }}
                                            @elseif($debt->payment_method === 'gateway' && $debt->paymentGateway)
                                                {{ $debt->paymentGateway->provider }}
                                            @endif
                                        </p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                        {{ $debt->category }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm" style="color: var(--text);" title="{{ $debt->description }}">
                                    {{ $debt->description ? \Illuminate\Support\Str::limit($debt->description, 80) : '-' }}
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-sm text-rose-500">
                                    {{ $debt->formatted_total_amount }}
                                </td>
                                <td class="px-4 py-3 text-right font-medium text-sm text-emerald-600">
                                    {{ $debt->formatted_paid_amount }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span
                                        class="font-bold text-sm {{ $debt->remaining > 0 ? 'text-rose-500' : 'text-emerald-500' }}">
                                        {{ $debt->formatted_remaining }}
                                    </span>
                                    @if($debt->remaining > 0 && $debt->paid_amount > 0)
                                        <p class="text-xs text-slate-500 mt-0.5">
                                            {{ number_format(($debt->paid_amount / $debt->total_amount) * 100, 1) }}%
                                        </p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm hidden sm:table-cell {{ $debt->isOverdue() ? 'text-rose-500 font-medium' : '' }}"
                                    style="color: var(--text);">
                                    {{ $debt->due_date->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3 text-center hidden sm:table-cell">
                                    @if($debt->status === 'lunas')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium"
                                            style="background-color: #d1fae5; color: #064e3b; border: 1px solid #a7f3d0;">Lunas</span>
                                    @elseif($debt->isOverdue())
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium"
                                            style="background-color: #ffe4e6; color: #881337; border: 1px solid #fecdd3;">Jatuh
                                            Tempo</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium"
                                            style="background-color: #fef3c7; color: #78350f; border: 1px solid #fde68a;">Aktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-1">
                                        @if($debt->status !== 'lunas')
                                            <button
                                                onclick="openPaymentModal({{ $debt->id }}, '{{ $debt->creditor_name }}', {{ $debt->remaining }})"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium text-white bg-emerald-500 hover:bg-emerald-600 transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                                </svg>
                                                Bayar
                                            </button>
                                        @endif
                                        <button onclick="openEditModal({{ $debt->id }})"
                                            class="p-1.5 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 text-blue-600"
                                            title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('hutang.destroy', $debt) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin hapus hutang ini?')"
                                                class="p-1.5 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-900/20 text-rose-600"
                                                title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-12 text-center text-slate-500">Belum ada data hutang</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t" style="border-color: var(--border);">
                <div class="hutang-pagination">
                    {{ $debts->links() }}
                </div>
            </div>
        </div>
    </div>

    <div id="modal-add-hutang" class="fixed inset-0 z-50 hidden modal-backdrop flex items-start sm:items-center justify-center p-4 overflow-y-auto">
        <div class="w-full max-w-lg rounded-2xl p-6 my-8 max-h-[90vh] overflow-y-auto" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Tambah Hutang</h3>
                <button onclick="closeModal('modal-add-hutang')">✕</button>
            </div>
            <form action="{{ route('hutang.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Kreditur *</label>
                    <input type="text" name="creditor_name" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Kategori *</label>
                    <select id="category-debt" name="category" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                        onchange="toggleCustomCategory()">
                        <option value="operasional">Operasional</option>
                        <option value="cicilan-bank">Cicilan Bank</option>
                        <option value="perawatan">Perawatan</option>
                        <option value="pembelian-perangkat">Pembelian Perangkat</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div id="custom-category-field" class="hidden">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Kategori Kustom *</label>
                    <input type="text" id="custom-category-input" class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                        placeholder="Masukkan kategori...">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Total Hutang *</label>
                    <input type="number" name="total_amount" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Metode Penerimaan Dana
                        *</label>
                    <select id="payment-method-debt" name="payment_method" required
                        class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                        onchange="togglePaymentFieldsDebt(this.value)">
                        <option value="">-- Pilih Metode --</option>
                        <option value="tunai">Tunai</option>
                        <option value="bank">Bank Transfer</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Keterangan</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-2.5 rounded-lg text-sm resize-none"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                        placeholder="Keterangan hutang..."></textarea>
                </div>

                {{-- Field Bank --}}
                <div id="field-bank-debt" class="hidden">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pilih Bank <span
                            class="text-rose-500">*</span></label>
                    <select name="bank_id" class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="">-- Pilih Bank --</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}">{{ $bank->name }} - {{ $bank->account_number }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jatuh Tempo *</label>
                    <input type="date" name="due_date" required min="{{ now()->format('Y-m-d') }}"
                        class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-add-hutang')" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        let hutangTimeout;
        function debounceHutang() {
            clearTimeout(hutangTimeout);
            hutangTimeout = setTimeout(loadHutangTable, 400);
        }

        async function loadHutangTable() {
            const search = document.getElementById('hutangSearch').value;
            try {
                const url = new URL('/hutang', window.location.origin);
                if (search) url.searchParams.append('search', search);
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (res.ok) {
                    const html = await res.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newTbody = doc.querySelector('table tbody');
                    const oldTbody = document.querySelector('table tbody');
                    if (newTbody && oldTbody) oldTbody.innerHTML = newTbody.innerHTML;
                    // replace pagination links too
                    const newPager = doc.querySelector('.hutang-pagination');
                    const oldPager = document.querySelector('.hutang-pagination');
                    if (newPager && oldPager) oldPager.innerHTML = newPager.innerHTML;
                    window.history.replaceState({}, '', url.toString());
                }
            } catch (e) { console.error(e); }
        }
        // React to period changes from dashboard topbar
        window.addEventListener('periodChanged', function (e) {
            // just reload current table with current search
            loadHutangTable();
        });
    </script>

    {{-- Modal Bayar Hutang --}}
    <div id="modal-payment-hutang" class="fixed inset-0 z-50 hidden modal-backdrop flex items-start sm:items-center justify-center p-4 overflow-y-auto">
        <div class="w-full max-w-lg rounded-2xl p-6 my-8 max-h-[90vh] overflow-y-auto" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Bayar Hutang</h3>
                <button onclick="closeModal('modal-payment-hutang')">✕</button>
            </div>
            <form id="payment-form" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Kreditur</label>
                    <input type="text" id="creditor-name" readonly
                        class="w-full px-4 py-2.5 rounded-lg text-sm bg-slate-100 dark:bg-slate-800"
                        style="color: var(--text); border: 1px solid var(--border);">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Sisa Hutang</label>
                    <input type="text" id="remaining-debt" readonly
                        class="w-full px-4 py-2.5 rounded-lg text-sm bg-slate-100 dark:bg-slate-800"
                        style="color: var(--text); border: 1px solid var(--border);">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jumlah Bayar *</label>
                    <input type="number" name="amount" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Metode Pembayaran *</label>
                    <select name="payment_method" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                        onchange="togglePaymentFieldsPayment(this.value)">
                        <option value="">-- Pilih Metode --</option>
                        <option value="tunai">Tunai</option>
                        <option value="bank">Bank Transfer</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Keterangan</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-2.5 rounded-lg text-sm resize-none"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                        placeholder="Keterangan hutang..."></textarea>
                </div>

                {{-- Field Bank --}}
                <div id="field-bank-payment" class="hidden sm:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pilih Bank <span
                            class="text-rose-500">*</span></label>
                    <select name="bank_id" class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="">-- Pilih Bank --</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}">{{ $bank->name }} - {{ $bank->account_number }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Field Payment Gateway --}}
                <div id="field-gateway-payment" class="hidden sm:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pilih Payment Gateway <span
                            class="text-rose-500">*</span></label>
                    <select name="payment_gateway_id" class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="">-- Pilih Gateway --</option>
                        @foreach($paymentGateways as $gateway)
                            <option value="{{ $gateway->id }}">{{ $gateway->provider }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Catatan</label>
                    <textarea name="notes" rows="2" class="w-full px-4 py-2.5 rounded-lg text-sm resize-none"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"></textarea>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-payment-hutang')" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white">Bayar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Hutang --}}
    <div id="modal-edit-hutang" class="fixed inset-0 z-50 hidden modal-backdrop flex items-start sm:items-center justify-center p-4 overflow-y-auto">
        <div class="w-full max-w-lg rounded-2xl p-6 my-8 max-h-[90vh] overflow-y-auto" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Edit Hutang</h3>
                <button onclick="closeModal('modal-edit-hutang')">✕</button>
            </div>
            <form id="edit-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Kreditur *</label>
                    <input type="text" id="edit-creditor-name" name="creditor_name" required
                        class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Kategori *</label>
                    <select id="edit-category" name="category" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="pinjaman">Pinjaman</option>
                        <option value="supplier">Supplier</option>
                        <option value="operasional">Operasional</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jatuh Tempo *</label>
                    <input type="date" id="edit-due-date" name="due_date" required min="{{ now()->format('Y-m-d') }}"
                        class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Catatan</label>
                    <textarea id="edit-notes" name="notes" rows="2"
                        class="w-full px-4 py-2.5 rounded-lg text-sm resize-none"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"></textarea>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-edit-hutang')" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white">Update</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function openEditModal(debtId) {
                fetch('/hutang/' + debtId)
                    .then(response => response.json())
                    .then(debt => {
                        document.getElementById('edit-form').action = '/hutang/' + debtId;
                        document.getElementById('edit-creditor-name').value = debt.creditor_name;
                        document.getElementById('edit-category').value = debt.category;
                        document.getElementById('edit-due-date').value = debt.due_date;
                        document.getElementById('edit-notes').value = debt.notes || '';
                        openModal('modal-edit-hutang');
                    });
            }

            function openPaymentModal(debtId, creditorName, remaining) {
                document.getElementById('payment-form').action = '/hutang/' + debtId + '/payment';
                document.getElementById('creditor-name').value = creditorName;
                document.getElementById('remaining-debt').value = 'Rp ' + remaining.toLocaleString('id-ID');
                openModal('modal-payment-hutang');
            }

            function togglePaymentFieldsPayment(method) {
                // Hide all fields first
                document.getElementById('field-bank-payment').classList.add('hidden');

                // Show relevant field based on method
                if (method === 'bank') {
                    document.getElementById('field-bank-payment').classList.remove('hidden');
                }
            }

            function togglePaymentFieldsDebt(method) {
                // Hide all fields first
                document.getElementById('field-bank-debt').classList.add('hidden');

                // Show relevant field based on method
                if (method === 'bank') {
                    document.getElementById('field-bank-debt').classList.remove('hidden');
                }
            }

            function toggleCustomCategory() {
                const categorySelect = document.getElementById('category-debt');
                const customField = document.getElementById('custom-category-field');
                const customInput = document.getElementById('custom-category-input');

                if (categorySelect.value === 'lainnya') {
                    customField.classList.remove('hidden');
                    customInput.required = true;
                } else {
                    customField.classList.add('hidden');
                    customInput.required = false;
                    customInput.value = '';
                }
            }
        </script>
    @endpush
@endsection