@extends('layouts.app')

@section('title', 'Payment Gateway')
@section('page-title', 'Payment Gateway')
@section('page-subtitle', 'Kelola integrasi payment gateway')

@section('content')
    <div class="space-y-6">
        {{-- Toolbar --}}
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold" style="color: var(--text);">Payment Gateway Aktif</h3>
            <button onclick="openModal('modal-add-gateway')"
                class="btn-primary px-4 py-2 rounded-lg text-white font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Gateway
            </button>
        </div>

        {{-- Gateway Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($gateways as $gateway)
                <div class="info-card rounded-xl p-4" style="background: var(--card); border: 1px solid var(--border);">
                    {{-- Header --}}
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 rounded-lg {{ $gateway->provider === 'midtrans' ? 'bg-blue-100 dark:bg-blue-900/30' : ($gateway->provider === 'xendit' ? 'bg-indigo-100 dark:bg-indigo-900/30' : 'bg-violet-100 dark:bg-violet-900/30') }} flex items-center justify-center">
                                <span
                                    class="{{ $gateway->provider === 'midtrans' ? 'text-blue-600' : ($gateway->provider === 'xendit' ? 'text-indigo-600' : 'text-violet-600') }} font-bold text-xs">{{ strtoupper(substr($gateway->provider, 0, 3)) }}</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-sm" style="color: var(--text);">{{ $gateway->name }}</h4>
                                <div class="flex items-center gap-1.5 mt-1">
                                    @if($gateway->status === 'aktif')
                                        <span <span class="px-1.5 py-0.5 rounded text-[10px] font-medium"
                                            style="background-color: #d1fae5; color: #064e3b; border: 1px solid #a7f3d0;">Aktif</span>
                                    @else
                                        <span <span class="px-1.5 py-0.5 rounded text-[10px] font-medium"
                                            style="background-color: #f1f5f9; color: #0f172a; border: 1px solid #e2e8f0;">Nonaktif</span>
                                    @endif
                                    @if($gateway->is_sandbox)
                                        <span <span class="px-1.5 py-0.5 rounded text-[10px] font-medium"
                                            style="background-color: #fef3c7; color: #78350f; border: 1px solid #fde68a;">Sandbox</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-0.5">
                            <button
                                onclick="openEditModal({{ $gateway->id }}, '{{ $gateway->name }}', '{{ $gateway->provider }}', '{{ $gateway->status }}', {{ $gateway->is_sandbox ? 'true' : 'false' }})"
                                class="p-1.5 rounded-lg hover:bg-amber-50 dark:hover:bg-amber-900/20 text-amber-600">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                            <form action="{{ route('payment-gateway.destroy', $gateway) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus gateway ini?')"
                                    class="p-1.5 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-900/20 text-rose-600">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Saldo Info --}}
                    <div class="space-y-2 mb-3 p-3 rounded-lg" style="background: var(--bg);">
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500">Saldo Tersedia</span>
                            <span class="font-semibold text-sm"
                                style="color: var(--text);">{{ $gateway->formatted_available_balance }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500">Pending</span>
                            <span class="font-medium text-xs text-amber-500">{{ $gateway->formatted_pending_balance }}</span>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2">
                        @if($gateway->available_balance > 0)
                            <button
                                onclick="openWithdrawModal({{ $gateway->id }}, '{{ $gateway->name }}', {{ $gateway->available_balance }})"
                                class="flex-1 px-3 py-2 rounded-lg text-xs font-medium text-white bg-sky-500 hover:bg-sky-600 transition-colors flex items-center justify-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Tarik
                            </button>
                        @endif
                        <button
                            onclick="openUpdateBalanceModal({{ $gateway->id }}, '{{ $gateway->name }}', {{ $gateway->available_balance }}, {{ $gateway->pending_balance }})"
                            class="flex-1 px-3 py-2 rounded-lg text-xs font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center justify-center gap-1.5"
                            style="color: var(--text); border: 1px solid var(--border);">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Update
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <div
                        class="w-16 h-16 mx-auto mb-4 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <p class="text-slate-500 text-sm">Belum ada payment gateway</p>
                    <button onclick="openModal('modal-add-gateway')"
                        class="mt-4 px-4 py-2 rounded-lg text-sm font-medium text-white bg-violet-500 hover:bg-violet-600">
                        Tambah Gateway
                    </button>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Modal Add Gateway --}}
    <div id="modal-add-gateway" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl p-6 max-h-[90vh] overflow-y-auto" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Tambah Payment Gateway</h3>
                <button onclick="closeModal('modal-add-gateway')"
                    class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('payment-gateway.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Gateway <span
                            class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: Midtrans Production"
                        class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Provider <span
                            class="text-rose-500">*</span></label>
                    <select name="provider" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="">-- Pilih Provider --</option>
                        <option value="midtrans">Midtrans</option>
                        <option value="xendit">Xendit</option>
                        <option value="doku">Doku</option>
                        <option value="ipaymu">iPaymu</option>
                        <option value="paypal">PayPal</option>
                        <option value="stripe">Stripe</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">API Key (Opsional)</label>
                    <input type="text" name="api_key" placeholder="Masukkan API Key"
                        class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Secret Key (Opsional)</label>
                    <input type="password" name="secret_key" placeholder="Masukkan Secret Key"
                        class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Status <span
                            class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_sandbox" id="is_sandbox" value="1"
                        class="w-4 h-4 rounded text-sky-500 focus:ring-sky-500">
                    <label for="is_sandbox" class="text-sm" style="color: var(--text);">Mode Sandbox (Testing)</label>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-add-gateway')"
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

    {{-- Modal Edit Gateway --}}
    <div id="modal-edit-gateway" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl p-6 max-h-[90vh] overflow-y-auto" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Edit Payment Gateway</h3>
                <button onclick="closeModal('modal-edit-gateway')"
                    class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-gateway-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Gateway <span
                            class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="edit-name" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Provider <span
                            class="text-rose-500">*</span></label>
                    <select name="provider" id="edit-provider" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="midtrans">Midtrans</option>
                        <option value="xendit">Xendit</option>
                        <option value="doku">Doku</option>
                        <option value="ipaymu">iPaymu</option>
                        <option value="paypal">PayPal</option>
                        <option value="stripe">Stripe</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Status <span
                            class="text-rose-500">*</span></label>
                    <select name="status" id="edit-status" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_sandbox" id="edit-is-sandbox" value="1"
                        class="w-4 h-4 rounded text-sky-500 focus:ring-sky-500">
                    <label for="edit-is-sandbox" class="text-sm" style="color: var(--text);">Mode Sandbox (Testing)</label>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-edit-gateway')"
                        class="flex-1 px-4 py-2.5 rounded-lg text-sm font-medium transition-all hover:opacity-80"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white font-medium">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Update Balance --}}
    <div id="modal-update-balance" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-2xl p-6" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Update Saldo</h3>
                <button onclick="closeModal('modal-update-balance')"
                    class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="update-balance-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="p-4 rounded-lg" style="background: var(--bg);">
                    <p class="text-sm text-slate-500 mb-1">Gateway</p>
                    <p class="font-semibold" style="color: var(--text);" id="balance-gateway-name"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Saldo Tersedia <span
                            class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">Rp</span>
                        <input type="number" name="available_balance" id="balance-available" required placeholder="0"
                            class="w-full pl-12 pr-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Pending Settlement <span
                            class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">Rp</span>
                        <input type="number" name="pending_balance" id="balance-pending" required placeholder="0"
                            class="w-full pl-12 pr-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-update-balance')"
                        class="flex-1 px-4 py-2.5 rounded-lg text-sm font-medium transition-all hover:opacity-80"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white font-medium">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Withdraw --}}
    <div id="modal-withdraw" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-2xl p-6" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Tarik Dana</h3>
                <button onclick="closeModal('modal-withdraw')"
                    class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="withdraw-form" method="POST" class="space-y-4">
                @csrf
                <div class="p-4 rounded-lg" style="background: var(--bg);">
                    <p class="text-sm text-slate-500 mb-1">Gateway</p>
                    <p class="font-semibold" style="color: var(--text);" id="withdraw-gateway-name"></p>
                    <p class="text-sm text-slate-500 mt-2">Saldo Tersedia</p>
                    <p class="text-lg font-bold text-emerald-500" id="withdraw-available-balance"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Jumlah Penarikan <span
                            class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">Rp</span>
                        <input type="number" name="amount" id="withdraw-amount" required min="10000" placeholder="10000"
                            class="w-full pl-12 pr-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Minimal penarikan Rp 10.000</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Transfer ke Bank <span
                            class="text-rose-500">*</span></label>
                    <select name="bank_id" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        <option value="">-- Pilih Bank --</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}">{{ $bank->name }} - {{ $bank->account_number }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-withdraw')"
                        class="flex-1 px-4 py-2.5 rounded-lg text-sm font-medium transition-all hover:opacity-80"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white font-medium">
                        Tarik Dana
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function openEditModal(id, name, provider, status, isSandbox) {
                document.getElementById('edit-gateway-form').action = `/payment-gateway/${id}`;
                document.getElementById('edit-name').value = name;
                document.getElementById('edit-provider').value = provider;
                document.getElementById('edit-status').value = status;
                document.getElementById('edit-is-sandbox').checked = isSandbox;
                openModal('modal-edit-gateway');
            }

            function openUpdateBalanceModal(id, name, availableBalance, pendingBalance) {
                document.getElementById('update-balance-form').action = `/payment-gateway/${id}/balance`;
                document.getElementById('balance-gateway-name').textContent = name;
                document.getElementById('balance-available').value = availableBalance;
                document.getElementById('balance-pending').value = pendingBalance;
                openModal('modal-update-balance');
            }

            function openWithdrawModal(id, name, availableBalance) {
                document.getElementById('withdraw-form').action = `/payment-gateway/${id}/withdraw`;
                document.getElementById('withdraw-gateway-name').textContent = name;
                document.getElementById('withdraw-available-balance').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(availableBalance);
                document.getElementById('withdraw-amount').max = availableBalance;
                openModal('modal-withdraw');
            }
        </script>
    @endpush
@endsection