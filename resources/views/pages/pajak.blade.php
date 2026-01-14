@extends('layouts.app')

@section('title', 'Kelola Pajak')
@section('page-title', 'Kelola Pajak')
@section('page-subtitle', 'Kelola pajak perusahaan')

@section('content')
    <div class="space-y-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="info-card rounded-xl p-5" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Pajak Bulan Ini</p>
                        <p class="text-2xl font-bold text-orange-500">Rp
                            {{ number_format($stats['current_month'], 0, ',', '.') }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-orange-500/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="info-card rounded-xl p-5" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Sudah Dibayar</p>
                        <p class="text-2xl font-bold text-emerald-500">Rp {{ number_format($stats['paid'], 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-emerald-500/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="info-card rounded-xl p-5" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Belum Dibayar</p>
                        <p class="text-2xl font-bold text-rose-500">Rp {{ number_format($stats['unpaid'], 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-rose-500/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Pajak -->
        <div class="rounded-2xl overflow-hidden" style="background: var(--card); border: 1px solid var(--border);">
            <div class="p-4 flex items-center justify-between" style="border-bottom: 1px solid var(--border);">
                <h3 class="font-semibold" style="color: var(--text);">Riwayat Pajak</h3>
                <button onclick="openAddModal()"
                    class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 text-sm font-medium">
                    Tambah Pajak
                </button>
            </div>

            <!-- Search Form -->
            <div class="p-4" style="border-bottom: 1px solid var(--border);">
                <form method="GET" action="{{ route('pajak.index') }}" class="flex gap-2">
                    <div class="flex-1 relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari jenis pajak atau periode..." class="w-full pl-10 pr-4 py-2 rounded-lg text-sm"
                            style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
                    </div>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 text-sm font-medium">
                        Cari
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead style="background: var(--bg);">
                        <tr class="text-left text-sm text-slate-500">
                            <th class="px-5 py-4 font-medium">Periode</th>
                            <th class="px-5 py-4 font-medium">Jenis Pajak</th>
                            <th class="px-5 py-4 font-medium text-right">Jumlah</th>
                            <th class="px-5 py-4 font-medium">Jatuh Tempo</th>
                            <th class="px-5 py-4 font-medium">Status</th>
                            <th class="px-5 py-4 font-medium text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color: var(--border);">
                        @forelse($taxes as $tax)
                            <tr class="table-row">
                                <td class="px-5 py-4" style="color: var(--text);">
                                    <p class="font-medium">
                                        {{ \Carbon\Carbon::parse($tax->period . '-01')->translatedFormat('F Y') }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium" style="color: var(--text);">{{ $tax->tax_type }}</p>
                                    @if($tax->notes)
                                        <p class="text-xs text-slate-500">{{ Str::limit($tax->notes, 30) }}</p>
                                    @endif
                                    @if($tax->expense)
                                        <p class="text-xs text-purple-500 mt-1">💰 Tercatat di Pengeluaran:
                                            {{ $tax->expense->reference_number }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <p class="font-medium text-orange-500">{{ $tax->formatted_amount }}</p>
                                </td>
                                <td class="px-5 py-4" style="color: var(--text);">
                                    {{ $tax->due_date->format('d M Y') }}
                                </td>
                                <td class="px-5 py-4">
                                    @if($tax->status === 'sudah_bayar')
                                        <span
                                            class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-500/10 text-emerald-500">Lunas</span>
                                    @elseif($tax->isOverdue())
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-rose-500/10 text-rose-500">Jatuh
                                            Tempo</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-500/10 text-blue-500">Belum
                                            Bayar</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        @if($tax->status === 'belum_bayar')
                                            <button
                                                onclick="openPaymentModal({{ $tax->id }}, '{{ $tax->tax_type }}', {{ $tax->amount }})"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium text-white bg-blue-500 hover:bg-blue-600 transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                                Bayar
                                            </button>
                                        @endif
                                        <button onclick="openEditModal({{ $tax->id }})"
                                            class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                                            style="color: var(--text);">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('pajak.destroy', $tax->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pajak ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-900/20 text-rose-500 transition-colors">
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
                                <td colspan="6" class="px-5 py-8 text-center text-slate-500">
                                    Belum ada data pajak
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4" style="border-top: 1px solid var(--border);">
                {{ $taxes->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <!-- Add Tax Modal -->
    <div id="addModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="rounded-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto" style="background: var(--card);">
            <div class="p-6" style="border-bottom: 1px solid var(--border);">
                <h3 class="text-lg font-semibold" style="color: var(--text);">Tambah Pajak</h3>
            </div>
            <form action="{{ route('pajak.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Periode (YYYY-MM)</label>
                    <input type="month" name="period" required class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jenis Pajak</label>
                    <select name="tax_type" required class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
                        <option value="">Pilih Jenis Pajak</option>
                        <option value="PPh 21">PPh 21 (Pajak Penghasilan Karyawan)</option>
                        <option value="PPh 23">PPh 23 (Pajak Jasa)</option>
                        <option value="PPh 25">PPh 25 (Pajak Angsuran)</option>
                        <option value="PPN">PPN (Pajak Pertambahan Nilai)</option>
                        <option value="PBB">PBB (Pajak Bumi dan Bangunan)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jumlah</label>
                    <input type="number" name="amount" required min="1" step="0.01"
                        class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jatuh Tempo</label>
                    <input type="date" name="due_date" required min="{{ now()->format('Y-m-d') }}"
                        class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Catatan</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);"></textarea>
                </div>
                <div class="flex gap-2 justify-end pt-4">
                    <button type="button" onclick="closeAddModal()" class="px-4 py-2 rounded-lg text-sm font-medium transition-all hover:opacity-80"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 text-sm font-medium">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Tax Modal -->
    <div id="editModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="rounded-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto" style="background: var(--card);">
            <div class="p-6" style="border-bottom: 1px solid var(--border);">
                <h3 class="text-lg font-semibold" style="color: var(--text);">Edit Pajak</h3>
            </div>
            <form id="editForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Periode (YYYY-MM)</label>
                    <input type="month" id="edit_period" name="period" required class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jenis Pajak</label>
                    <select id="edit_tax_type" name="tax_type" required class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
                        <option value="">Pilih Jenis Pajak</option>
                        <option value="PPh 21">PPh 21 (Pajak Penghasilan Karyawan)</option>
                        <option value="PPh 23">PPh 23 (Pajak Jasa)</option>
                        <option value="PPh 25">PPh 25 (Pajak Angsuran)</option>
                        <option value="PPN">PPN (Pajak Pertambahan Nilai)</option>
                        <option value="PBB">PBB (Pajak Bumi dan Bangunan)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jumlah</label>
                    <input type="number" id="edit_amount" name="amount" required min="1" step="0.01"
                        class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jatuh Tempo</label>
                    <input type="date" id="edit_due_date" name="due_date" required min="{{ now()->format('Y-m-d') }}"
                        class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Catatan</label>
                    <textarea id="edit_notes" name="notes" rows="3" class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);"></textarea>
                </div>
                <div class="flex gap-2 justify-end pt-4">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-lg text-sm font-medium transition-all hover:opacity-80"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 text-sm font-medium">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="rounded-2xl max-w-lg w-full" style="background: var(--card);">
            <div class="p-6" style="border-bottom: 1px solid var(--border);">
                <h3 class="text-lg font-semibold" style="color: var(--text);">Bayar Pajak</h3>
                <p id="payment_info" class="text-sm text-slate-500 mt-1"></p>
            </div>
            <form id="paymentForm" class="p-6 space-y-4" onsubmit="submitPaymentForm(event)">
                @csrf
                <input type="hidden" name="tax_id" id="payment_tax_id" value="">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" required class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);"
                        onchange="togglePaymentFields()">
                        <option value="">Pilih Metode</option>
                        <option value="tunai">Tunai</option>
                        <option value="bank">Transfer Bank</option>
                    </select>
                </div>
                <div id="bank_field" class="hidden">
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Bank</label>
                    <select name="bank_id" class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
                        <option value="">Pilih Bank</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}" data-balance="{{ $bank->current_balance }}">{{ $bank->name }} -
                                {{ $bank->account_number }} (Rp {{ number_format($bank->current_balance, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Catatan</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-2 rounded-lg text-sm"
                        style="background: var(--bg); border: 1px solid var(--border); color: var(--text);"></textarea>
                </div>
                <div class="flex gap-2 justify-end pt-4">
                    <button type="button" onclick="closePaymentModal()" class="px-4 py-2 rounded-lg text-sm font-medium transition-all hover:opacity-80"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        Batal
                    </button>
                    <button type="submit" id="submitPaymentBtn"
                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 text-sm font-medium">
                        Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
            document.getElementById('addModal').classList.add('flex');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
            document.getElementById('addModal').classList.remove('flex');
        }

        function openEditModal(taxId) {
            fetch(`/pajak/${taxId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('editForm').action = `/pajak/${taxId}`;
                    document.getElementById('edit_period').value = data.period;
                    document.getElementById('edit_tax_type').value = data.tax_type;
                    document.getElementById('edit_amount').value = data.amount;
                    document.getElementById('edit_due_date').value = data.due_date;
                    document.getElementById('edit_notes').value = data.notes || '';

                    document.getElementById('editModal').classList.remove('hidden');
                    document.getElementById('editModal').classList.add('flex');
                });
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
        }

        function openPaymentModal(taxId, taxType, amount) {
            document.getElementById('payment_tax_id').value = taxId;
            document.getElementById('payment_info').textContent = `${taxType} - Rp ${new Intl.NumberFormat('id-ID').format(amount)}`;
            document.getElementById('paymentModal').classList.remove('hidden');
            document.getElementById('paymentModal').classList.add('flex');
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
            document.getElementById('paymentModal').classList.remove('flex');
            document.getElementById('paymentForm').reset();
        }

        function togglePaymentFields() {
            const method = document.getElementById('payment_method').value;
            const bankField = document.getElementById('bank_field');

            bankField.classList.add('hidden');

            if (method === 'bank') {
                bankField.classList.remove('hidden');
                bankField.querySelector('select').required = true;

                // Add change listener to check balance
                const bankSelect = bankField.querySelector('select');
                bankSelect.addEventListener('change', checkBankBalance);
            } else {
                bankField.querySelector('select').required = false;
            }
        }

        function checkBankBalance() {
            const bankSelect = document.querySelector('#bank_field select');
            const selectedOption = bankSelect.options[bankSelect.selectedIndex];

            if (!selectedOption.value) return;

            // Parse balance from data attribute (we'll need to add this)
            const bankId = selectedOption.value;
            const bankInfo = bankSelect.options[bankSelect.selectedIndex].dataset;

            if (bankInfo && parseFloat(bankInfo.balance) <= 0) {
                showNotification('⚠️ Saldo bank ' + selectedOption.text + ' adalah Rp 0', 'warning');
            }
        }

        function checkGatewayBalance() {
            const gatewaySelect = document.querySelector('#gateway_field select');
            const selectedOption = gatewaySelect.options[gatewaySelect.selectedIndex];

            if (!selectedOption.value) return;

            const gatewayInfo = selectedOption.dataset;

            if (gatewayInfo && parseFloat(gatewayInfo.balance) <= 0) {
                showNotification('⚠️ Saldo ' + selectedOption.text + ' adalah Rp 0', 'warning');
            }
        }

        // AJAX Payment Submit
        async function submitPaymentForm(event) {
            event.preventDefault();

            // Validate payment method selection
            const method = document.getElementById('payment_method').value;
            if (!method) {
                showNotification('Pilih metode pembayaran', 'error');
                return;
            }

            // Validate bank/gateway selection and check balance
            if (method === 'bank') {
                const bankSelect = document.querySelector('#bank_field select');
                if (!bankSelect.value) {
                    showNotification('Pilih bank terlebih dahulu', 'error');
                    return;
                }
                const selectedBank = bankSelect.options[bankSelect.selectedIndex];
                if (parseFloat(selectedBank.dataset.balance) <= 0) {
                    showNotification('❌ Tidak dapat melanjutkan: Saldo bank ' + selectedBank.text + ' adalah Rp 0', 'error');
                    return;
                }
            } else if (method === 'gateway') {
                const gatewaySelect = document.querySelector('#gateway_field select');
                if (!gatewaySelect.value) {
                    showNotification('Pilih gateway terlebih dahulu', 'error');
                    return;
                }
                const selectedGateway = gatewaySelect.options[gatewaySelect.selectedIndex];
                if (parseFloat(selectedGateway.dataset.balance) <= 0) {
                    showNotification('❌ Tidak dapat melanjutkan: Saldo ' + selectedGateway.text + ' adalah Rp 0', 'error');
                    return;
                }
            }

            const submitBtn = document.getElementById('submitPaymentBtn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Memproses...';

            const taxId = document.getElementById('payment_tax_id').value;
            const formData = new FormData(document.getElementById('paymentForm'));

            try {
                const response = await fetch(`/pajak/${taxId}/payment`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    showNotification('✓ Pembayaran berhasil dicatat!', 'success');
                    closePaymentModal();
                    // Reload table data
                    setTimeout(() => reloadTaxTable(), 500);
                } else {
                    showNotification(data.message || 'Terjadi kesalahan', 'error');
                }
            } catch (error) {
                showNotification('Error: ' + error.message, 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Bayar';
            }
        }

        // Search dengan debounce
        let searchTimeout;
        function debounceSearch() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 500);
        }

        function performSearch() {
            const search = document.getElementById('searchInput').value;
            const range = new URLSearchParams(window.location.search).get('range') || 'bulanan';
            loadTaxTable(search, range);
        }

        // Filter by date range
        function filterByRange(range) {
            const search = document.getElementById('searchInput').value;
            loadTaxTable(search, range);
        }

        // Load tax table with AJAX
        async function loadTaxTable(search = '', range = 'bulanan') {
            try {
                const url = new URL('/pajak', window.location.origin);
                if (search) url.searchParams.append('search', search);
                url.searchParams.append('range', range);

                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });

                if (response.ok) {
                    const html = await response.text();
                    // Extract table rows only
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    // Update URL without full reload
                    window.history.replaceState({}, '', url.toString());

                    // Update table
                    const newTable = doc.querySelector('table tbody');
                    const oldTable = document.querySelector('table tbody');
                    if (newTable && oldTable) {
                        oldTable.innerHTML = newTable.innerHTML;
                    }

                    // Update stats
                    const statsCards = doc.querySelectorAll('.info-card');
                    const oldStatsCards = document.querySelectorAll('.info-card');
                    statsCards.forEach((card, idx) => {
                        if (oldStatsCards[idx]) {
                            oldStatsCards[idx].innerHTML = card.innerHTML;
                        }
                    });

                    // Update button styles
                    updateFilterButtons(range);
                }
            } catch (error) {
                showNotification('Error loading data: ' + error.message, 'error');
            }
        }

        function reloadTaxTable() {
            const search = document.getElementById('searchInput').value;
            const range = new URLSearchParams(window.location.search).get('range') || 'bulanan';
            loadTaxTable(search, range);
        }

        // React to period changes from dashboard topbar
        window.addEventListener('periodChanged', function (e) {
            const period = e.detail && e.detail.period ? e.detail.period : 'monthly';
            loadTaxTable(document.getElementById('searchInput') ? document.getElementById('searchInput').value : '', period);
        });

        function updateFilterButtons(activeRange) {
            // Re-render would need full page — simpler: just toggle classes
            document.querySelectorAll('[onclick*="filterByRange"]').forEach(btn => {
                btn.style.background = 'var(--bg)';
            });
        }

        // Notification helper
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 px-4 py-3 rounded-lg text-white text-sm z-50 ${type === 'success' ? 'bg-emerald-500' :
                    type === 'error' ? 'bg-rose-500' :
                        type === 'warning' ? 'bg-amber-500' :
                            'bg-blue-500'
                }`;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => notification.remove(), 4000);
        }

        // Close modals on outside click
        document.getElementById('addModal').addEventListener('click', function (e) {
            if (e.target === this) closeAddModal();
        });
        document.getElementById('editModal').addEventListener('click', function (e) {
            if (e.target === this) closeEditModal();
        });
        document.getElementById('paymentModal').addEventListener('click', function (e) {
            if (e.target === this) closePaymentModal();
        });
    </script>
@endsection