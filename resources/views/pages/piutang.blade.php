@extends('layouts.app')

@section('title', 'Piutang')
@section('page-title', 'Piutang')
@section('page-subtitle', 'Kelola data piutang pelanggan')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="info-card rounded-xl p-5" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div
                        class="w-12 h-12 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 10l7-7m0 0l7 7m-7-7v18" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Total Piutang</p>
                        <p class="text-2xl font-bold text-emerald-500">Rp
                            {{ number_format($stats['total_receivable'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="info-card rounded-xl p-5" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Sudah Terbayar</p>
                        <p class="text-2xl font-bold text-blue-500">Rp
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
                        <p class="text-xs text-slate-500 mb-1">Belum Dibayar</p>
                        <p class="text-2xl font-bold text-amber-500">Rp
                            {{ number_format($stats['remaining'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-between">
            <form method="GET" action="{{ route('piutang.index') }}" class="flex-1 max-w-md">
                <div class="relative">
                    <input id="piutangSearch" type="text" value="{{ request('search') }}"
                        placeholder="Cari nama pelanggan..." class="w-full px-4 py-2 pl-10 rounded-lg text-sm"
                        style="background: var(--card); color: var(--text); border: 1px solid var(--border);"
                        onkeyup="debouncePiutang()">
                    <svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </form>
            <button onclick="openModal('modal-add-piutang')"
                class="btn-primary px-4 py-2 rounded-lg text-white font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Piutang
            </button>
        </div>

        <div class="rounded-2xl overflow-hidden" style="background: var(--card); border: 1px solid var(--border);">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead style="background: var(--bg);">
                        <tr class="text-left text-sm text-slate-500">
                            <th class="px-5 py-4 font-medium">Pelanggan</th>
                            <th class="px-5 py-4 font-medium">Kategori</th>
                            <th class="px-5 py-4 font-medium">Catatan</th>
                            <th class="px-5 py-4 font-medium text-right">Total Piutang</th>
                            <th class="px-5 py-4 font-medium text-right">Sisa Piutang</th>
                            <th class="px-5 py-4 font-medium">Jatuh Tempo</th>
                            <th class="px-5 py-4 font-medium text-center">Status</th>
                            <th class="px-5 py-4 font-medium text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color: var(--border);">
                        @forelse($receivables as $receivable)
                            <tr class="table-row">
                                <td class="px-5 py-4" style="color: var(--text);">
                                    <p class="font-medium" title="{{ $receivable->customer_name }}">{{ $receivable->customer_name }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $receivable->phone ?: 'No telepon tidak tersedia' }}
                                        @if($receivable->collector)
                                            • <span class="text-purple-600 dark:text-purple-400">Collector:
                                                {{ $receivable->collector->name }}</span>
                                        @endif
                                    </p>
                                </td>
                                <td class="px-5 py-4" style="color: var(--text);">{{ $receivable->category }}</td>
                                <td class="px-5 py-4 text-sm" title="{{ $receivable->notes }}" style="color: var(--text);">
                                    {{ $receivable->notes ? \Illuminate\Support\Str::limit($receivable->notes, 80) : '-' }}
                                </td>
                                <td class="px-5 py-4 text-right font-semibold text-emerald-500">
                                    {{ $receivable->formatted_total_amount }}
                                </td>
                                <td class="px-5 py-4 text-right font-semibold" style="color: #047857;">
                                    {{ $receivable->formatted_remaining }}
                                </td>
                                <td class="px-5 py-4" style="color: var(--text);">
                                    @if($receivable->due_date)
                                        <span
                                            class="text-sm">{{ \Carbon\Carbon::parse($receivable->due_date)->format('d/m/Y') }}</span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if($receivable->status === 'lunas')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-950 border border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400 dark:border-0">Lunas</span>
                                    @elseif($receivable->isOverdue())
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-950 border border-rose-200 dark:bg-rose-900/30 dark:text-rose-400 dark:border-0">Jatuh Tempo</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-950 border border-sky-200 dark:bg-sky-900/30 dark:text-sky-400 dark:border-0">Aktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        @if($receivable->status !== 'lunas')
                                            <button
                                                onclick="openPaymentModalPiutang({{ $receivable->id }}, '{{ $receivable->customer_name }}', {{ $receivable->remaining }})"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium text-white bg-blue-500 hover:bg-blue-600 transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                                </svg>
                                                Dibayar
                                            </button>
                                        @endif
                                        <button onclick="openEditModalPiutang({{ $receivable->id }})"
                                            class="p-2 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 text-blue-600"
                                            title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('piutang.destroy', $receivable) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin hapus piutang ini?')"
                                                class="p-2 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-900/20 text-rose-600"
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
                                <td colspan="8" class="px-5 py-12 text-center text-slate-500">Belum ada data piutang</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t" style="border-color: var(--border);">
                <div class="piutang-pagination">
                    {{ $receivables->links() }}
                </div>
            </div>
        </div>
    </div>

    <div id="modal-add-piutang" class="fixed inset-0 z-50 hidden modal-backdrop flex items-start sm:items-center justify-center p-4 overflow-y-auto">
        <div class="w-full max-w-lg rounded-2xl p-6 my-8 max-h-[90vh] overflow-y-auto" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Tambah Piutang</h3>
                <button onclick="closeModal('modal-add-piutang')">✕</button>
            </div>
            <form action="{{ route('piutang.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Pelanggan <span
                                class="text-rose-500">*</span></label>
                        <input type="text" name="customer_name" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">No. Telepon</label>
                        <input type="text" name="phone" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Collector</label>
                        <select name="collector_id" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            <option value="">Pilih Collector</option>
                            @foreach($collectors ?? [] as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Kategori <span
                                class="text-rose-500">*</span></label>
                        <select name="category" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            <option value="tagihan">Tagihan Bulanan</option>
                            <option value="pasang-baru">Pasang Baru</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Total Piutang <span
                                class="text-rose-500">*</span></label>
                        <input type="number" name="total_amount" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jatuh Tempo</label>
                        <input type="date" name="due_date" min="{{ now()->format('Y-m-d') }}"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Catatan</label>
                        <textarea name="notes" rows="2" class="w-full px-4 py-2.5 rounded-lg text-sm resize-none"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"></textarea>
                    </div>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-add-piutang')" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        let piutangTimeout;
        function debouncePiutang() {
            clearTimeout(piutangTimeout);
            piutangTimeout = setTimeout(loadPiutangTable, 400);
        }

        async function loadPiutangTable() {
            const search = document.getElementById('piutangSearch').value;
            try {
                const url = new URL('/piutang', window.location.origin);
                if (search) url.searchParams.append('search', search);
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (res.ok) {
                    const html = await res.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newTbody = doc.querySelector('table tbody');
                    const oldTbody = document.querySelector('table tbody');
                    if (newTbody && oldTbody) oldTbody.innerHTML = newTbody.innerHTML;
                    // update pagination links if present
                    const newPager = doc.querySelector('.piutang-pagination');
                    const oldPager = document.querySelector('.piutang-pagination');
                    if (newPager && oldPager) oldPager.innerHTML = newPager.innerHTML;
                    window.history.replaceState({}, '', url.toString());
                }
            } catch (e) { console.error(e); }
        }
        // React to period changes from dashboard topbar
        window.addEventListener('periodChanged', function (e) {
            loadPiutangTable();
        });
    </script>

    {{-- Modal Terima Bayar Piutang --}}
    <div id="modal-payment-piutang"
        class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4 overflow-y-auto">
        <div class="w-full max-w-lg rounded-2xl p-6 my-8" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Terima Bayar Piutang</h3>
                <button onclick="closeModal('modal-payment-piutang')" class="text-2xl leading-none">✕</button>
            </div>
            <form id="payment-form-piutang" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pelanggan</label>
                        <input type="text" id="customer-name" readonly
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-slate-100 dark:bg-slate-800"
                            style="color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Sisa Piutang</label>
                        <input type="text" id="remaining-receivable" readonly
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-slate-100 dark:bg-slate-800"
                            style="color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jumlah Bayar <span
                                class="text-rose-500">*</span></label>
                        <input type="number" name="amount" required placeholder="0"
                            class="w-full px-4 py-2.5 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Metode Pembayaran <span
                                class="text-rose-500">*</span></label>
                        <select name="payment_method" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                            onchange="togglePaymentFieldsPiutang(this.value)">
                            <option value="">Pilih Metode</option>
                            <option value="tunai">Tunai</option>
                            <option value="bank">Bank Transfer</option>
                        </select>
                    </div>

                    {{-- Field Bank --}}
                    <div id="field-bank-piutang" class="hidden sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pilih Bank <span
                                class="text-rose-500">*</span></label>
                        <select name="bank_id" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            <option value="">Pilih Bank</option>
                            @foreach($banks as $bank)
                                <option value="{{ $bank->id }}">{{ $bank->name }} - {{ $bank->account_number }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Catatan</label>
                        <textarea name="notes" rows="2" class="w-full px-4 py-2.5 rounded-lg text-sm resize-none"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"></textarea>
                    </div>
                </div>

                <div class="flex gap-3 pt-6 border-t" style="border-color: var(--border);">
                    <button type="button" onclick="closeModal('modal-payment-piutang')"
                        class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-colors"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit"
                        class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white font-medium">Terima</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Piutang --}}
    <div id="modal-edit-piutang" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl p-6" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Edit Piutang</h3>
                <button onclick="closeModal('modal-edit-piutang')">✕</button>
            </div>
            <form id="edit-form-piutang" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Pelanggan <span
                                class="text-rose-500">*</span></label>
                        <input type="text" id="edit-customer-name" name="customer_name" required
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">No. Telepon</label>
                        <input type="text" id="edit-phone" name="phone" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Kategori <span
                                class="text-rose-500">*</span></label>
                        <select id="edit-category-piutang" name="category" required
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            <option value="tagihan">Tagihan Bulanan</option>
                            <option value="pasang-baru">Pasang Baru</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jatuh Tempo</label>
                        <input type="date" id="edit-due-date-piutang" name="due_date" min="{{ now()->format('Y-m-d') }}"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Catatan</label>
                        <textarea id="edit-notes-piutang" name="notes" rows="2"
                            class="w-full px-4 py-2.5 rounded-lg text-sm resize-none"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"></textarea>
                    </div>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-edit-piutang')" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white">Update</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function openEditModalPiutang(receivableId) {
                fetch('/piutang/' + receivableId)
                    .then(response => response.json())
                    .then(receivable => {
                        document.getElementById('edit-form-piutang').action = '/piutang/' + receivableId;
                        document.getElementById('edit-customer-name').value = receivable.customer_name;
                        document.getElementById('edit-phone').value = receivable.phone || '';
                        document.getElementById('edit-category-piutang').value = receivable.category;
                        document.getElementById('edit-due-date-piutang').value = receivable.due_date || '';
                        document.getElementById('edit-notes-piutang').value = receivable.notes || '';
                        openModal('modal-edit-piutang');
                    });
            }

            function openPaymentModalPiutang(receivableId, customerName, remaining) {
                document.getElementById('payment-form-piutang').action = '/piutang/' + receivableId + '/payment';
                document.getElementById('customer-name').value = customerName;
                document.getElementById('remaining-receivable').value = 'Rp ' + remaining.toLocaleString('id-ID');
                openModal('modal-payment-piutang');
            }

            function togglePaymentFieldsPiutang(method) {
                // Hide all fields first
                document.getElementById('field-bank-piutang').classList.add('hidden');

                // Show relevant field based on method
                if (method === 'bank') {
                    document.getElementById('field-bank-piutang').classList.remove('hidden');
                }
            }
        </script>
    @endpush
@endsection