@extends('layouts.app')

@section('title', 'Pemasukan')
@section('page-title', 'Pemasukan')
@section('page-subtitle', 'Kelola semua transaksi pemasukan')

@section('content')
    <div class="space-y-6">
        {{-- Toolbar --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-between">
            <div class="flex gap-2 flex-wrap">
                <input id="income-search" type="text" placeholder="Cari transaksi..." value="{{ request('search') }}"
                    class="px-4 py-2 rounded-lg text-sm"
                    style="background: var(--card); color: var(--text); border: 1px solid var(--border);">
                <select id="income-category" class="px-3 py-2 rounded-lg text-sm"
                    style="background: var(--card); color: var(--text); border: 1px solid var(--border);">
                    <option value="">Semua Kategori</option>
                    <option value="pasang-baru" {{ request('category') === 'pasang-baru' ? 'selected' : '' }}>Pasang Baru
                    </option>
                    <option value="bayar-piutang" {{ request('category') === 'bayar-piutang' ? 'selected' : '' }}>Bayar
                        Piutang</option>
                    <option value="bayar-tagihan" {{ request('category') === 'bayar-tagihan' ? 'selected' : '' }}>Bayar
                        Tagihan</option>
                    <option value="penjualan-perangkat" {{ request('category') === 'penjualan-perangkat' ? 'selected' : '' }}>
                        Penjualan Perangkat</option>
                    <option value="lainnya" {{ request('category') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <button onclick="openModal('modal-add-income')"
                class="btn-primary px-4 py-2 rounded-lg text-white font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Pemasukan
            </button>
        </div>

        {{-- Table --}}
        <div class="rounded-2xl overflow-hidden" style="background: var(--card); border: 1px solid var(--border);">
            <div id="income-table">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead style="background: var(--bg);">
                            <tr class="text-left text-xs text-slate-500">
                                <th class="px-4 py-3 font-medium">Tanggal</th>
                                <th class="px-4 py-3 font-medium">Pelanggan</th>
                                <th class="px-4 py-3 font-medium">Kategori</th>
                                <th class="px-4 py-3 font-medium">Metode</th>
                                <th class="px-4 py-3 font-medium text-right">Nominal</th>
                                <th class="px-4 py-3 font-medium text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color: var(--border);">
                            @forelse($incomes as $income)
                                <tr class="table-row">
                                    <td class="px-4 py-3">
                                        <span class="text-xs"
                                            style="color: var(--text);">{{ $income->transaction_date->format('d M Y') }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="text-sm font-medium" style="color: var(--text);">{{ $income->customer_name }}
                                        </p>
                                        <p class="text-[10px] text-slate-500">{{ $income->reference_number }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-950 border border-emerald-200 dark:border-0 dark:bg-emerald-900/30 dark:text-emerald-400">
                                            {{ $income->category_label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="capitalize text-xs"
                                            style="color: var(--text);">{{ $income->payment_method }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span
                                            class="font-semibold text-sm text-emerald-500">{{ $income->formatted_amount }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-center gap-1">
                                            <form action="{{ route('pemasukan.destroy', $income) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Yakin hapus transaksi ini?')"
                                                    class="p-1.5 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-900/20 text-rose-600">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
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
                                    <td colspan="6" class="px-5 py-12 text-center">
                                        <div
                                            class="w-16 h-16 mx-auto mb-4 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                                            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <p class="text-slate-500">Belum ada data pemasukan</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($incomes->hasPages())
                    <div class="px-5 py-4" style="border-top: 1px solid var(--border);">
                        {{ $incomes->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Add Income --}}
    <div id="modal-add-income" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-2xl rounded-2xl p-6 max-h-[90vh] overflow-y-auto" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Tambah Pemasukan</h3>
                <button onclick="closeModal('modal-add-income')"
                    class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('pemasukan.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Pelanggan <span
                                class="text-rose-500">*</span></label>
                        <input type="text" name="customer_name" required placeholder="Masukkan nama pelanggan"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nominal <span
                                class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">Rp</span>
                            <input type="number" name="amount" required placeholder="0"
                                class="w-full pl-12 pr-4 py-2.5 rounded-lg text-sm"
                                style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Masukkan nominal tanpa tanda pemisah (contoh: 100000)</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Kategori <span
                                class="text-rose-500">*</span></label>
                        <select id="category-income" name="category" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                            onchange="toggleCollectorField(this.value)">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="pasang-baru">Pasang Baru</option>
                            <option value="bayar-piutang">Bayar Piutang</option>
                            <option value="bayar-tagihan">Bayar Tagihan</option>
                            <option value="penjualan-perangkat">Penjualan Perangkat</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    {{-- Field Piutang (hanya muncul untuk kategori bayar-piutang) --}}
                    <div id="field-receivable-income" class="hidden md:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pilih Piutang <span
                                class="text-rose-500">*</span></label>
                        <select name="receivable_id" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            <option value="">Pilih Piutang</option>
                            @foreach($receivables as $receivable)
                                <option value="{{ $receivable->id }}">
                                    {{ $receivable->customer_name }} - Sisa: {{ $receivable->formatted_remaining }}
                                    @if($receivable->collector) • Collector: {{ $receivable->collector->name }} @endif
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-500 mt-1">Collector akan diambil otomatis dari data piutang</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Metode Pembayaran <span
                                class="text-rose-500">*</span></label>
                        <select id="payment-method-income" name="payment_method" required
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                            onchange="togglePaymentFieldsIncome(this.value)">
                            <option value="">-- Pilih Metode --</option>
                            <option value="tunai">Tunai</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="gateway">Payment Gateway</option>
                            <option value="tempo">Tempo</option>
                        </select>
                    </div>

                    {{-- Field Bank --}}
                    <div id="field-bank-income" class="hidden md:col-span-2">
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
                    <div id="field-gateway-income" class="hidden md:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pilih Payment Gateway
                            <span class="text-rose-500">*</span></label>
                        <select name="payment_gateway_id" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            <option value="">-- Pilih Gateway --</option>
                            @foreach($paymentGateways as $gateway)
                                <option value="{{ $gateway->id }}">{{ $gateway->provider }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Field Tempo --}}
                    <div id="field-tempo-income" class="hidden md:col-span-2">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: var(--text);">No.
                                    Telepon</label>
                                <input type="text" name="phone" placeholder="Nomor telepon pelanggan"
                                    class="w-full px-4 py-2.5 rounded-lg text-sm"
                                    style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: var(--text);">Collector</label>
                                <select id="tempo-collector-id" name="collector_id"
                                    class="w-full px-4 py-2.5 rounded-lg text-sm"
                                    style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                                    <option value="">Pilih Collector</option>
                                    @foreach($collectors as $collector)
                                        <option value="{{ $collector->id }}">{{ $collector->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-2" style="color: var(--text);">Tanggal Jatuh
                                    Tempo</label>
                                <input type="date" name="due_date" min="{{ now()->format('Y-m-d') }}"
                                    class="w-full px-4 py-2.5 rounded-lg text-sm"
                                    style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                                <p class="text-xs text-slate-500 mt-1">Transaksi ini akan menjadi piutang dan income akan
                                    tercatat saat dibayar</p>
                            </div>
                        </div>
                    </div>

                    {{-- Field Tunai --}}
                    <div id="field-tunai-income" class="hidden md:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Keterangan Tunai</label>
                        <textarea name="cash_notes" rows="2" placeholder="Keterangan pembayaran tunai..."
                            class="w-full px-4 py-2.5 rounded-lg text-sm resize-none"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Tanggal Transaksi <span
                                class="text-rose-500">*</span></label>
                        <input type="date" name="transaction_date" required value="{{ date('Y-m-d') }}"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Keterangan</label>
                        <textarea name="description" rows="2" placeholder="Keterangan tambahan..."
                            class="w-full px-4 py-2.5 rounded-lg text-sm resize-none"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"></textarea>
                    </div>

                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-add-income')"
                        class="flex-1 px-4 py-2.5 rounded-lg text-sm font-medium transition-all hover:opacity-80"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white font-medium">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function toggleCollectorField(category) {
                const receivableField = document.getElementById('field-receivable-income');
                const paymentMethodSelect = document.getElementById('payment-method-income');
                const tempoOption = paymentMethodSelect.querySelector('option[value="tempo"]');

                if (category === 'bayar-piutang') {
                    // Show receivable field (collector auto from receivable)
                    receivableField.classList.remove('hidden');
                    receivableField.querySelector('select').setAttribute('required', 'required');

                    // Hide tempo option (can't use tempo for bayar-piutang)
                    if (tempoOption) tempoOption.style.display = 'none';

                    // Reset payment method if tempo was selected
                    if (paymentMethodSelect.value === 'tempo') {
                        paymentMethodSelect.value = '';
                        togglePaymentFieldsIncome('');
                    }
                } else {
                    // Hide receivable field
                    receivableField.classList.add('hidden');
                    receivableField.querySelector('select').removeAttribute('required');
                    receivableField.querySelector('select').value = '';

                    // Show tempo option for other categories
                    if (tempoOption) tempoOption.style.display = '';
                }
            }

            function togglePaymentFieldsIncome(method) {
                // Hide all fields first
                document.getElementById('field-bank-income').classList.add('hidden');
                document.getElementById('field-gateway-income').classList.add('hidden');
                document.getElementById('field-tempo-income').classList.add('hidden');
                document.getElementById('field-tunai-income').classList.add('hidden');

                // Show relevant field based on method
                if (method === 'bank') {
                    document.getElementById('field-bank-income').classList.remove('hidden');
                } else if (method === 'gateway') {
                    document.getElementById('field-gateway-income').classList.remove('hidden');
                } else if (method === 'tempo') {
                    document.getElementById('field-tempo-income').classList.remove('hidden');
                } else if (method === 'tunai') {
                    document.getElementById('field-tunai-income').classList.remove('hidden');
                }
            }
        </script>
        <script>
            (function () {
                const input = document.getElementById('income-search');
                const categorySelect = document.getElementById('income-category');
                let timeout = null;

                async function load() {
                    const container = document.getElementById('income-table');
                    try {
                        const url = new URL(window.location.href);

                        // Search parameter
                        const q = (input && input.value) ? input.value.trim() : '';
                        if (q) url.searchParams.set('search', q); else url.searchParams.delete('search');

                        // Category parameter
                        const category = (categorySelect && categorySelect.value) ? categorySelect.value : '';
                        if (category) url.searchParams.set('category', category); else url.searchParams.delete('category');

                        const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        const text = await res.text();
                        const doc = new DOMParser().parseFromString(text, 'text/html');
                        const replacement = doc.getElementById('income-table');
                        if (replacement) container.innerHTML = replacement.innerHTML;

                        // Update URL without reload
                        window.history.pushState({}, '', url.toString());
                    } catch (err) { console.error(err); }
                }

                if (input) input.addEventListener('input', () => { clearTimeout(timeout); timeout = setTimeout(load, 300); });
                if (categorySelect) categorySelect.addEventListener('change', () => { clearTimeout(timeout); timeout = setTimeout(load, 100); });
            })();
        </script>
    @endpush
@endsection