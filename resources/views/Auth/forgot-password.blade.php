<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full light flex items-center justify-center" style="background: var(--bg);">
    <div class="w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-sky-400 to-violet-500 flex items-center justify-center mb-4">
                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold" style="color: var(--text);">Lupa Password?</h2>
            <p class="text-slate-500 mt-2">Masukkan email Anda untuk reset password</p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-100 text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text);">Email</label>
                <input type="email" name="email" required placeholder="nama@email.com" class="w-full px-4 py-3 rounded-xl text-sm" style="background: var(--card); color: var(--text); border: 1px solid var(--border);">
            </div>
            <button type="submit" class="w-full btn-primary py-3 rounded-xl text-white font-semibold">
                Kirim Link Reset
            </button>
        </form>

        <p class="text-center mt-6 text-sm text-slate-500">
            <a href="{{ route('login') }}" class="text-sky-500 font-medium">← Kembali ke Login</a>
        </p>
    </div>
</body>
</html>
