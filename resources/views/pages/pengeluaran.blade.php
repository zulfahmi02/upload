@extends('layouts.app')

@section('title', 'Pengeluaran')
@section('page-title', 'Pengeluaran')
@section('page-subtitle', 'Kelola semua transaksi pengeluaran')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row gap-4 justify-between">
            <input id="expense-search" type="text" placeholder="Cari pengeluaran..." value="{{ $search ?? '' }}"
                class="px-4 py-2 rounded-lg text-sm"
                style="background: var(--card); color: var(--text); border: 1px solid var(--border);">
            <button onclick="openModal('modal-add-expense')"
                class="btn-primary px-4 py-2 rounded-lg text-white font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Pengeluaran
            </button>
        </div>

        <div class="rounded-2xl overflow-hidden" style="background: var(--card); border: 1px solid var(--border);">
            <div id="expense-table">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead style="background: var(--bg);">
                            <tr class="text-left text-xs text-slate-500">
                                <th class="px-4 py-3 font-medium">Tanggal</th>
                                <th class="px-4 py-3 font-medium">Deskripsi</th>
                                <th class="px-4 py-3 font-medium">Kategori</th>
                                <th class="px-4 py-3 font-medium">Metode</th>
                                <th class="px-4 py-3 font-medium text-right">Nominal</th>
                                <th class="px-4 py-3 font-medium text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color: var(--border);">
                            @forelse($expenses as $expense)
                                <tr class="table-row">
                                    <td class="px-4 py-3">
                                        <span class="text-xs"
                                            style="color: var(--text);">{{ $expense->transaction_date->format('d M Y') }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="text-sm font-medium" style="color: var(--text);">{{ $expense->description }}
                                        </p>
                                        <p class="text-[10px] text-slate-500">{{ $expense->reference_number }}</p>
                                        @if($expense->debt)
                                            <p class="text-[10px] text-orange-500 mt-0.5">Dari Pengeluaran Tempo → Hutang</p>
                                        @endif
                                        @if($expense->tax)
                                            <p class="text-[10px] text-purple-500 mt-0.5">Pembayaran Pajak:
                                                {{ $expense->tax->tax_type }}</p>
                                        @endif
                                        @if($expense->zakatPayment)
                                            <p class="text-[10px] text-green-500 mt-0.5">Pembayaran Zakat Tahun
                                                {{ $expense->zakatPayment->year }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-950 border border-rose-200 dark:border-0 dark:bg-rose-900/30 dark:text-rose-400">
                                            {{ $expense->category_label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="capitalize text-xs"
                                            style="color: var(--text);">{{ $expense->payment_method }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span
                                            class="font-semibold text-sm text-rose-500">{{ $expense->formatted_amount }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-center gap-1">
                                            <form action="{{ route('pengeluaran.destroy', $expense) }}" method="POST"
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
                                    <td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada data pengeluaran
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($expenses->hasPages())
                    <div class="px-4 py-3" style="border-top: 1px solid var(--border);">
                        {{ $expenses->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div id="modal-add-expense" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-2xl rounded-2xl p-6" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Tambah Pengeluaran</h3>
                <button onclick="closeModal('modal-add-expense')">✕</button>
            </div>
            <form action="{{ route('pengeluaran.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Deskripsi *</label>
                        <input type="text" name="description" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nominal *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">Rp</span>
                            <input type="number" name="amount" required class="w-full pl-12 px-4 py-2.5 rounded-lg text-sm"
                                style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Masukkan nominal tanpa pemisah (contoh: 100000)</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Kategori *</label>
                        <select id="category-expense" name="category" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                            onchange="toggleDebtField(this.value)">
                            <option value="">-- Pilih --</option>
                            <option value="gaji">Gaji Karyawan</option>
                            <option value="operasional">Operasional</option>
                            <option value="listrik">Listrik</option>
                            <option value="internet">Internet/Bandwidth</option>
                            <option value="peralatan">Peralatan</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="transport">Transport</option>
                            <option value="bayar-hutang">Bayar Hutang</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    {{-- Field Debt (hanya muncul untuk kategori bayar-hutang) --}}
                    <div id="field-debt-expense" class="hidden">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pilih Hutang <span
                                class="text-rose-500">*</span></label>
                        <select name="debt_id" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            <option value="">-- Pilih Hutang --</option>
                            @foreach($debts as $debt)
                                <option value="{{ $debt->id }}">{{ $debt->creditor_name }} - Sisa:
                                    {{ $debt->formatted_remaining }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Metode Pembayaran
                            *</label>
                        <select id="payment-method-expense" name="payment_method" required
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"
                            onchange="togglePaymentFieldsExpense(this.value)">
                            <option value="">-- Pilih Metode --</option>
                            <option value="tunai">Tunai</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="paylater">Paylater</option>
                        </select>
                    </div>

                    {{-- Field Bank --}}
                    <div id="field-bank-expense" class="hidden md:col-span-2">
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

                    {{-- Field Paylater --}}
                    <div id="field-paylater-expense" class="hidden md:col-span-2">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jumlah Cicilan <span class="text-rose-500">*</span></label>
                                <input type="number" name="installments" min="1" class="w-full px-4 py-2.5 rounded-lg text-sm"
                                    style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: var(--text);">Tanggal Jatuh Tempo <span class="text-rose-500">*</span></label>
                                <input type="date" name="paylater_due_date" class="w-full px-4 py-2.5 rounded-lg text-sm"
                                    style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            </div>
                        </div>
                    </div>

                    {{-- Field Tunai --}}
                    <div id="field-tunai-expense" class="hidden md:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Keterangan Tunai</label>
                        <textarea name="cash_notes" rows="2" placeholder="Keterangan pembayaran tunai..."
                            class="w-full px-4 py-2.5 rounded-lg text-sm resize-none"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);"></textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Tanggal *</label>
                        <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-add-expense')" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function toggleDebtField(category) {
                const debtField = document.getElementById('field-debt-expense');

                if (category === 'bayar-hutang') {
                    debtField.classList.remove('hidden');
                    // Make debt field required when visible
                    debtField.querySelector('select').setAttribute('required', 'required');
                } else {
                    debtField.classList.add('hidden');
                    // Remove required when hidden
                    debtField.querySelector('select').removeAttribute('required');
                    debtField.querySelector('select').value = '';
                }
            }

            function togglePaymentFieldsExpense(method) {
                // Hide all fields first
                document.getElementById('field-bank-expense').classList.add('hidden');
                document.getElementById('field-paylater-expense').classList.add('hidden');
                document.getElementById('field-tunai-expense').classList.add('hidden');

                // Show relevant field based on method
                if (method === 'bank') {
                    document.getElementById('field-bank-expense').classList.remove('hidden');
                } else if (method === 'paylater') {
                    document.getElementById('field-paylater-expense').classList.remove('hidden');
                } else if (method === 'tunai') {
                    document.getElementById('field-tunai-expense').classList.remove('hidden');
                }
            }
        </script>
        <script>
            (function () {
                const input = document.getElementById('expense-search');
                let timeout = null;

                async function load() {
                    const container = document.getElementById('expense-table');
                    try {
                        const url = new URL(window.location.href);
                        const q = (input && input.value) ? input.value.trim() : '';
                        if (q) url.searchParams.set('search', q); else url.searchParams.delete('search');
                        const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        const text = await res.text();
                        const doc = new DOMParser().parseFromString(text, 'text/html');
                        const replacement = doc.getElementById('expense-table');
                        if (replacement) container.innerHTML = replacement.innerHTML;
                    } catch (err) { console.error(err); }
                }

                if (input) input.addEventListener('input', () => { clearTimeout(timeout); timeout = setTimeout(load, 300); });
            })();
        </script>
    @endpush
@endsection