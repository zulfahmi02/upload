@extends('layouts.app')

@section('title', 'Data Bank')
@section('page-title', 'Data Bank')
@section('page-subtitle', 'Kelola rekening bank perusahaan')

@section('content')
    <div class="space-y-6">
        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="info-card rounded-xl p-4" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Total Bank</p>
                        <p class="text-xl font-bold" style="color: var(--text);">{{ $stats['total_banks'] }}</p>
                    </div>
                </div>
            </div>
            <div class="info-card rounded-xl p-4" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Bank Aktif</p>
                        <p class="text-xl font-bold text-emerald-500">{{ $stats['active_banks'] }}</p>
                    </div>
                </div>
            </div>
            <div class="info-card rounded-xl p-4" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Total Saldo Awal</p>
                        <p class="text-xl font-bold text-slate-500">Rp
                            {{ number_format($stats['total_initial'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="info-card rounded-xl p-4" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-sky-100 dark:bg-sky-900/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Total Saldo Saat Ini</p>
                        <p class="text-xl font-bold text-sky-500">Rp
                            {{ number_format($stats['total_current'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Toolbar --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-between">
            <div class="flex gap-2">
                <input type="text" placeholder="Cari bank..." class="px-4 py-2 rounded-lg text-sm"
                    style="background: var(--card); color: var(--text); border: 1px solid var(--border);">
                <select class="px-3 py-2 rounded-lg text-sm"
                    style="background: var(--card); color: var(--text); border: 1px solid var(--border);">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Tidak Aktif</option>
                </select>
            </div>
            <button onclick="openModal('modal-add-bank')"
                class="btn-primary px-4 py-2 rounded-lg text-white font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Bank
            </button>
        </div>

        {{-- Table --}}
        <div class="rounded-2xl overflow-hidden" style="background: var(--card); border: 1px solid var(--border);">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead style="background: var(--bg);">
                        <tr class="text-left text-xs text-slate-500">
                            <th class="px-4 py-3 font-medium">Bank</th>
                            <th class="px-4 py-3 font-medium">No. Rekening</th>
                            <th class="px-4 py-3 font-medium">Atas Nama</th>
                            <th class="px-4 py-3 font-medium text-right">Saldo Saat Ini</th>
                            <th class="px-4 py-3 font-medium text-center">Status</th>
                            <th class="px-4 py-3 font-medium text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color: var(--border);">
                        @forelse($banks as $bank)
                            <tr class="table-row">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-{{ $bank->color ?? 'blue' }}-500 flex items-center justify-center">
                                            <span class="text-white font-bold text-[10px]">{{ $bank->short_name }}</span>
                                        </div>
                                        <div>
                                            <p class="font-medium text-sm" style="color: var(--text);">{{ $bank->name }}</p>
                                            <p class="text-[10px] text-slate-500">{{ $bank->branch }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-mono text-xs"
                                        style="color: var(--text);">{{ $bank->account_number }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-sm" style="color: var(--text);">{{ $bank->account_name }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span
                                        class="font-semibold text-sm text-emerald-500">{{ $bank->formatted_current_balance }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($bank->status === 'aktif')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium"
                                            style="background-color: #d1fae5; color: #064e3b; border: 1px solid #a7f3d0;">
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-400">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <button onclick="openEditBank({{ $bank->id }})" title="Edit"
                                            class="px-3 py-2 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 text-blue-600 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button onclick="openMutation({{ $bank->id }}, '{{ $bank->name }}')" title="Mutasi"
                                            class="px-3 py-2 rounded-lg hover:bg-green-50 dark:hover:bg-green-900/20 text-green-600 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('bank.destroy', $bank) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin hapus bank ini?')"
                                                title="Hapus"
                                                class="px-3 py-2 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-900/20 text-rose-600 transition-colors">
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
                                <td colspan="7" class="px-5 py-12 text-center text-slate-500">Belum ada data bank</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Add Bank --}}
    <div id="modal-add-bank" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl p-6" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Tambah Bank</h3>
                <button onclick="closeModal('modal-add-bank')"
                    class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">✕</button>
            </div>
            <form action="{{ route('bank.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Bank *</label>
                        <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Kode Bank *</label>
                        <input type="text" name="short_name" required maxlength="10"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">No. Rekening *</label>
                        <input type="text" name="account_number" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <p class="text-xs text-slate-500 mt-1">Masukkan angka rekening tanpa spasi atau tanda.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Atas Nama *</label>
                        <input type="text" name="account_name" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Cabang</label>
                        <input type="text" name="branch" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Saldo Awal *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">Rp</span>
                            <input type="number" name="initial_balance" required value="0"
                                class="w-full pl-12 px-4 py-2.5 rounded-lg text-sm"
                                style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Status *</label>
                        <select name="status" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Tidak Aktif</option>
                        </select>
                    </div>

                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-add-bank')" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Bank --}}
    <div id="modal-edit-bank" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl p-6" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Edit Bank</h3>
                <button onclick="closeModal('modal-edit-bank')"
                    class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">✕</button>
            </div>
            <form id="edit-bank-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Bank *</label>
                        <input type="text" id="edit-name" name="name" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Kode Bank *</label>
                        <input type="text" id="edit-short-name" name="short_name" required maxlength="10"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">No. Rekening *</label>
                        <input type="text" id="edit-account-number" name="account_number" required
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Atas Nama *</label>
                        <input type="text" id="edit-account-name" name="account_name" required
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Cabang</label>
                        <input type="text" id="edit-branch" name="branch" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Status *</label>
                        <select id="edit-status" name="status" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-edit-bank')" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white">Update</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Mutation --}}
    <div id="modal-mutation" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-4xl rounded-2xl p-6" style="background: var(--card); max-height: 90vh; overflow-y: auto;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-xl font-bold" style="color: var(--text);">Mutasi Bank</h3>
                    <p id="mutation-bank-name" class="text-sm text-slate-500 mt-1"></p>
                </div>
                <button onclick="closeModal('modal-mutation')"
                    class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">✕</button>
            </div>

            <div class="mb-4 grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Dari Tanggal</label>
                    <input type="date" id="mutation-start-date" class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Sampai Tanggal</label>
                    <input type="date" id="mutation-end-date" class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
            </div>

            <button onclick="loadMutations()" class="mb-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                Tampilkan Mutasi
            </button>

            <div id="mutation-content" class="mt-4">
                <p class="text-center text-slate-500 py-8">Pilih tanggal dan klik "Tampilkan Mutasi"</p>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let currentBankId = null;

            function openEditBank(bankId) {
                fetch('/bank/' + bankId)
                    .then(response => response.json())
                    .then(bank => {
                        document.getElementById('edit-bank-form').action = '/bank/' + bankId;
                        document.getElementById('edit-name').value = bank.name;
                        document.getElementById('edit-short-name').value = bank.short_name;
                        document.getElementById('edit-account-number').value = bank.account_number;
                        document.getElementById('edit-account-name').value = bank.account_name;
                        document.getElementById('edit-branch').value = bank.branch || '';
                        document.getElementById('edit-status').value = bank.status;
                        openModal('modal-edit-bank');
                    });
            }

            function openMutation(bankId, bankName) {
                currentBankId = bankId;
                document.getElementById('mutation-bank-name').textContent = bankName;

                // Set default dates (current month)
                const now = new Date();
                const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
                const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);

                document.getElementById('mutation-start-date').value = firstDay.toISOString().split('T')[0];
                document.getElementById('mutation-end-date').value = lastDay.toISOString().split('T')[0];

                document.getElementById('mutation-content').innerHTML = '<p class="text-center text-slate-500 py-8">Pilih tanggal dan klik "Tampilkan Mutasi"</p>';
                openModal('modal-mutation');
            }

            async function loadMutations() {
                const startDate = document.getElementById('mutation-start-date').value;
                const endDate = document.getElementById('mutation-end-date').value;

                if (!startDate || !endDate) {
                    alert('Mohon pilih tanggal mulai dan tanggal akhir');
                    return;
                }

                const container = document.getElementById('mutation-content');
                container.innerHTML = '<p class="text-center text-slate-500 py-8">Memuat data...</p>';

                try {
                    const response = await fetch(`/bank/${currentBankId}/mutation?start_date=${startDate}&end_date=${endDate}`);
                    const data = await response.json();

                    if (data.mutations.length === 0) {
                        container.innerHTML = '<p class="text-center text-slate-500 py-8">Tidak ada transaksi pada periode ini</p>';
                        return;
                    }

                    // compute totals
                    let totalCredit = 0, totalDebit = 0;
                    data.mutations.forEach(m => {
                        if (m.type === 'Kredit') totalCredit += Number(m.amount || 0);
                        else totalDebit += Number(m.amount || 0);
                    });

                    // summary (starting/ending balance if provided)
                    const starting = (data.starting_balance !== undefined) ? new Intl.NumberFormat('id-ID').format(Number(data.starting_balance)) : '-';
                    const endingComputed = (data.ending_balance !== undefined) ? new Intl.NumberFormat('id-ID').format(Number(data.ending_balance)) : new Intl.NumberFormat('id-ID').format(Number((data.starting_balance||0) + totalCredit - totalDebit));

                    let html = '';
                    html += `<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                                <div class="p-3 rounded-lg" style="background: var(--bg); border:1px solid var(--border);">
                                    <div class="text-xs text-slate-500">Saldo Awal</div>
                                    <div class="font-semibold">Rp ${starting}</div>
                                </div>
                                <div class="p-3 rounded-lg" style="background: var(--bg); border:1px solid var(--border);">
                                    <div class="text-xs text-slate-500">Total Kredit</div>
                                    <div class="font-semibold text-emerald-500">Rp ${new Intl.NumberFormat('id-ID').format(totalCredit)}</div>
                                </div>
                                <div class="p-3 rounded-lg" style="background: var(--bg); border:1px solid var(--border);">
                                    <div class="text-xs text-slate-500">Total Debet</div>
                                    <div class="font-semibold text-rose-500">Rp ${new Intl.NumberFormat('id-ID').format(totalDebit)}</div>
                                </div>
                             </div>`;

                    html += '<div class="overflow-x-auto"><table class="w-full"><thead style="background: var(--bg);"><tr class="text-left text-sm text-slate-500">';
                    html += '<th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Tipe</th><th class="px-4 py-3">Deskripsi</th><th class="px-4 py-3 text-right">Kredit</th><th class="px-4 py-3 text-right">Debet</th></tr></thead><tbody class="divide-y" style="border-color: var(--border);">';

                    data.mutations.forEach(mutation => {
                        const isCredit = mutation.type === 'Kredit';
                        const creditAmt = isCredit ? Number(mutation.amount || 0) : 0;
                        const debitAmt = isCredit ? 0 : Number(mutation.amount || 0);
                        const creditClass = 'text-emerald-500';
                        const debitClass = 'text-rose-500';
                        const typeClass = isCredit ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400' : 'bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400';
                        const desc = mutation.description || '';
                        const shortDesc = desc.length > 100 ? desc.substring(0, 100) + '…' : desc;

                        html += `<tr class="table-row hover:bg-slate-50 dark:hover:bg-slate-800/20">
                                            <td class="px-4 py-3" style="color: var(--text);">${mutation.date}</td>
                                            <td class="px-4 py-3 text-sm text-slate-500">${mutation.time}</td>
                                            <td class="px-4 py-3">
                                                <span class="px-2 py-1 rounded-full text-xs font-medium ${typeClass}">${mutation.type}</span>
                                            </td>
                                            <td class="px-4 py-3 text-sm" title="${desc}" style="color: var(--text);">${shortDesc || '-'}</td>
                                            <td class="px-4 py-3 text-right font-semibold ${creditClass}">Rp ${new Intl.NumberFormat('id-ID').format(creditAmt)}</td>
                                            <td class="px-4 py-3 text-right font-semibold ${debitClass}">Rp ${new Intl.NumberFormat('id-ID').format(debitAmt)}</td>
                                        </tr>`;
                    });

                    // totals footer
                    html += `</tbody><tfoot style="background: var(--bg);"><tr>
                                <td class="px-4 py-3 font-medium" colspan="4">Total</td>
                                <td class="px-4 py-3 text-right font-semibold text-emerald-500">Rp ${new Intl.NumberFormat('id-ID').format(totalCredit)}</td>
                                <td class="px-4 py-3 text-right font-semibold text-rose-500">Rp ${new Intl.NumberFormat('id-ID').format(totalDebit)}</td>
                              </tr></tfoot></table></div>`;

                    // ending balance
                    html += `<div class="mt-4 p-3 rounded-lg" style="background: var(--bg); border:1px solid var(--border);">
                                <div class="text-xs text-slate-500">Saldo Akhir</div>
                                <div class="font-semibold">Rp ${endingComputed}</div>
                             </div>`;

                    container.innerHTML = html;
                } catch (error) {
                    container.innerHTML = '<p class="text-center text-rose-500 py-8">Error memuat data: ' + error.message + '</p>';
                }
            }
        </script>
    @endpush
@endsection