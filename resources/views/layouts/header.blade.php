<header class="sticky top-0 z-10 px-4 md:px-6 py-4 flex items-center justify-between gap-4" style="background: var(--card); border-bottom: 1px solid var(--border);">
    {{-- Mobile Menu Button --}}
    <button onclick="toggleSidebar()" class="md:hidden p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700" style="color: var(--text);">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    {{-- Page Title --}}
    <div class="flex-1">
        <h2 class="text-xl font-bold" style="color: var(--text);">@yield('page-title', 'Dashboard')</h2>
        <p class="text-sm text-slate-500">@yield('page-subtitle', 'Selamat datang kembali!')</p>
    </div>

    {{-- Right Side Actions --}}
    <div class="flex items-center gap-3">
        {{-- Period Filter (Only on Dashboard) --}}
        @if(request()->routeIs('dashboard'))
        <div class="relative">
            <button onclick="togglePeriodDropdown()" class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors" style="background: var(--card); color: var(--text); border: 1px solid var(--border);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span id="current-period">{{ $period === 'daily' ? 'Harian' : ($period === 'yearly' ? 'Tahunan' : 'Bulanan') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div id="period-dropdown" class="hidden absolute right-0 mt-2 w-40 rounded-lg shadow-lg z-50" style="background: var(--card); border: 1px solid var(--border);">
                <div class="py-1">
                    <button onclick="changePeriod('daily', 'Harian')" class="w-full text-left px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" style="color: var(--text);">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Harian
                        </div>
                    </button>
                    <button onclick="changePeriod('monthly', 'Bulanan')" class="w-full text-left px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" style="color: var(--text);">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Bulanan
                        </div>
                    </button>
                    <button onclick="changePeriod('yearly', 'Tahunan')" class="w-full text-left px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" style="color: var(--text);">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Tahunan
                        </div>
                    </button>
                </div>
            </div>
        </div>
        @endif
        {{-- Theme Toggle --}}
        <button onclick="toggleDarkMode()" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" style="color: var(--text);" title="Toggle Theme">
            <svg id="sun-icon" class="w-5 h-5 {{ auth()->user()->theme === 'dark' ? '' : 'hidden' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <svg id="moon-icon" class="w-5 h-5 {{ auth()->user()->theme === 'light' ? '' : 'hidden' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
        </button>

        {{-- Notifications --}}
        <button class="relative p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" style="color: var(--text);">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <span class="absolute top-1 right-1 w-2 h-2 bg-rose-500 rounded-full"></span>
        </button>

        {{-- User Avatar (Desktop) --}}
        <div class="hidden md:flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-sky-400 to-violet-500 flex items-center justify-center text-white text-sm font-semibold">
                {{ auth()->user()->initial ?? 'A' }}
            </div>
        </div>
    </div>
</header>
