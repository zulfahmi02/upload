@extends('layouts.app')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')
@section('page-subtitle', 'Kelola profil dan pengaturan akun')

@section('content')
    <div class="max-w-4xl space-y-6">
        {{-- Profile Section --}}
        <div class="rounded-2xl p-6" style="background: var(--card); border: 1px solid var(--border);">
            <h3 class="text-lg font-bold mb-6" style="color: var(--text);">Profil Pengguna</h3>

            <form action="{{ route('settings.profile') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="flex items-center gap-6 mb-6">
                    <div
                        class="w-20 h-20 rounded-full bg-gradient-to-br from-sky-400 to-violet-500 flex items-center justify-center text-white text-2xl font-bold">
                        {{ $user->initial }}
                    </div>
                    <div>
                        <h4 class="font-semibold text-lg" style="color: var(--text);">{{ $user->name }}</h4>
                        <p class="text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        @error('name')
                            <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        @error('email')
                            <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        @error('phone')
                            <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="btn-primary px-6 py-2.5 rounded-lg text-white font-medium">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Company Section --}}
        <div class="rounded-2xl p-6" style="background: var(--card); border: 1px solid var(--border);">
            <h3 class="text-lg font-bold mb-6" style="color: var(--text);">Data Perusahaan</h3>

            <form action="{{ route('settings.company') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Perusahaan</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        @error('company_name')
                            <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Lokasi</label>
                        <input type="text" name="company_location"
                            value="{{ old('company_location', $user->company_location) }}"
                            class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        @error('company_location')
                            <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="btn-primary px-6 py-2.5 rounded-lg text-white font-medium">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Password Section --}}
        <div class="rounded-2xl p-6" style="background: var(--card); border: 1px solid var(--border);">
            <h3 class="text-lg font-bold mb-6" style="color: var(--text);">Ubah Password</h3>

            <form id="passwordForm" action="{{ route('settings.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-4 max-w-md">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Password Saat Ini</label>
                        <input type="password" name="current_password" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        @error('current_password')
                            <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Password Baru</label>
                        <input type="password" name="password" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        @error('password')
                            <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text);">Konfirmasi Password
                            Baru</label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 rounded-lg text-sm"
                            style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                        @error('password_confirmation')
                            <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="button" onclick="confirmPasswordChange()"
                        class="px-6 py-2.5 rounded-lg text-white font-medium"
                        style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        Ubah Password
                    </button>
                </div>
            </form>
        </div>

        {{-- Confirmation Modal --}}
        <div id="passwordConfirmModal"
            class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center modal-backdrop">
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 max-w-sm w-full mx-4" style="background: var(--card);">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-full bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4v2m0 0H9m3 0h3M7 20h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v11a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold" style="color: var(--text);">Konfirmasi Ubah Password</h3>
                </div>

                <p class="text-sm mb-6" style="color: var(--text);">
                    Password Anda akan diubah. Pastikan password baru sudah benar dan jangan lupa catat passwordnya untuk
                    keamanan akun.
                </p>

                <div class="flex gap-3">
                    <button type="button" onclick="closePasswordModal()"
                        class="flex-1 px-4 py-2.5 rounded-lg text-sm font-medium"
                        style="background: var(--border); color: var(--text);">
                        Batal
                    </button>
                    <button type="button" onclick="submitPasswordForm()"
                        class="flex-1 px-4 py-2.5 rounded-lg text-sm font-medium text-white"
                        style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        Ya, Ubah Password
                    </button>
                </div>
            </div>
        </div>

        {{-- Theme Section --}}
        <div class="rounded-2xl p-6" style="background: var(--card); border: 1px solid var(--border);">
            <h3 class="text-lg font-bold mb-6" style="color: var(--text);">Tampilan</h3>

            <div class="flex items-center justify-between">
                <div>
                    <p class="font-medium" style="color: var(--text);">Mode Gelap</p>
                    <p class="text-sm text-slate-500">Aktifkan tema gelap untuk kenyamanan mata</p>
                </div>
                <button onclick="toggleDarkMode()" class="relative w-14 h-7 rounded-full transition-colors duration-300"
                    style="background: var(--border);">
                    <span
                        class="absolute left-1 top-1 w-5 h-5 bg-white rounded-full shadow transition-transform duration-300 dark:translate-x-7"></span>
                </button>
            </div>
        </div>
    </div>

    <script>
        function confirmPasswordChange() {
            const form = document.getElementById('passwordForm');

            // Validasi input tidak boleh kosong
            const currentPassword = form.querySelector('input[name="current_password"]').value;
            const newPassword = form.querySelector('input[name="password"]').value;
            const confirmPassword = form.querySelector('input[name="password_confirmation"]').value;

            if (!currentPassword || !newPassword || !confirmPassword) {
                showToast('Semua field password wajib diisi!', 'warning');
                return;
            }

            if (newPassword !== confirmPassword) {
                showToast('Password baru dan konfirmasi tidak sesuai!', 'warning');
                return;
            }

            // Tampilkan modal konfirmasi
            document.getElementById('passwordConfirmModal').classList.remove('hidden');
        }

        function closePasswordModal() {
            document.getElementById('passwordConfirmModal').classList.add('hidden');
        }

        function submitPasswordForm() {
            closePasswordModal();
            document.getElementById('passwordForm').submit();
        }

        // Close modal saat klik backdrop
        document.getElementById('passwordConfirmModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closePasswordModal();
            }
        });

        function showToast(message, type = 'success') {
            const toastContainer = document.getElementById('toast-container');

            let bgColor, icon;
            if (type === 'success') {
                bgColor = 'bg-emerald-100 dark:bg-emerald-900/30';
                borderColor = 'border-emerald-200 dark:border-emerald-700';
                textColor = 'text-emerald-950 dark:text-emerald-400';
                icon = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>`;
            } else if (type === 'warning') {
                bgColor = 'bg-amber-100 dark:bg-amber-900/30';
                borderColor = 'border-amber-200 dark:border-amber-700';
                textColor = 'text-amber-950 dark:text-amber-400';
                icon = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0H9m3 0h3"/>
                            </svg>`;
            } else {
                bgColor = 'bg-rose-100 dark:bg-rose-900/30';
                borderColor = 'border-rose-200 dark:border-rose-700';
                textColor = 'text-rose-950 dark:text-rose-400';
                icon = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>`;
            }

            const toast = document.createElement('div');
            toast.className = `${bgColor} ${borderColor} ${textColor} p-4 rounded-xl mb-3 animate-fade-in-up flex items-center gap-3 border animate-slide-in-left`;
            toast.innerHTML = `
                            ${icon}
                            <span>${message}</span>
                        `;

            toastContainer.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 4000);
        }

        // Tampilkan toast jika ada success message
        @if(session('success'))
            document.addEventListener('DOMContentLoaded', function () {
                showToast("{{ session('success') }}", 'success');
            });
        @endif

        @if(session('warning'))
            document.addEventListener('DOMContentLoaded', function () {
                showToast("{{ session('warning') }}", 'warning');
            });
        @endif
    </script>
@endsection