<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Email - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full light">
    <div class="min-h-full flex items-center justify-center p-8" style="background: var(--bg);">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-sky-400 to-violet-500 flex items-center justify-center">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <h2 class="text-3xl font-bold" style="color: var(--text);">Verifikasi Email Anda</h2>
                <p class="text-slate-500 mt-2">Silakan cek email Anda untuk mengaktifkan akun</p>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-100 text-emerald-700 flex items-start gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-100 text-rose-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-lg p-8 mb-6" style="background: var(--card); border: 1px solid var(--border);">
                <div class="space-y-4 mb-6">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-sky-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-sky-600 font-semibold text-sm">1</span>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1" style="color: var(--text);">Cek Inbox Email Anda</h3>
                            <p class="text-sm text-slate-500">Kami telah mengirim email verifikasi ke <strong>{{ session('email') ?? 'email Anda' }}</strong></p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-sky-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-sky-600 font-semibold text-sm">2</span>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1" style="color: var(--text);">Klik Link Verifikasi</h3>
                            <p class="text-sm text-slate-500">Buka email dan klik tombol "Verify Email" untuk mengaktifkan akun Anda</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-sky-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-sky-600 font-semibold text-sm">3</span>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1" style="color: var(--text);">Login ke Akun Anda</h3>
                            <p class="text-sm text-slate-500">Setelah verifikasi berhasil, Anda dapat login menggunakan email dan password Anda</p>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <p class="text-sm text-amber-800">
                            <strong>Tidak menerima email?</strong><br>
                            Cek folder spam atau junk email Anda. Email verifikasi mungkin masuk ke sana.
                        </p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('verification.resend') }}" class="mb-6">
                @csrf
                <input type="hidden" name="email" value="{{ session('email') ?? '' }}">
                <button type="submit" class="w-full py-3 rounded-xl text-white font-semibold text-sm btn-primary">
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

            <div class="text-center">
                <a href="{{ route('login') }}" class="text-sm text-sky-500 hover:text-sky-600 font-medium">
                    ← Kembali ke halaman login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
