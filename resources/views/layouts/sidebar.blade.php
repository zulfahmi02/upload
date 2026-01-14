<aside id="sidebar" class="w-64 h-full flex-shrink-0 transition-all duration-300 z-30 fixed md:relative -translate-x-full md:translate-x-0" style="background: var(--card); border-right: 1px solid var(--border);">
    <div class="h-full flex flex-col">
        {{-- Logo --}}
        <div class="p-5 border-b" style="border-color: var(--border);">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-400 to-sky-600 flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-lg" style="color: var(--text);">{{ auth()->user()->company_name ?? 'Finance App' }}</h1>
                    <p class="text-xs text-slate-500">{{ auth()->user()->company_location ?? 'Indonesia' }}</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 p-4 overflow-y-auto scrollbar-thin">
            <div class="space-y-1">
                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                    <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>

                {{-- Transaksi Section --}}
                <div class="pt-4">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Transaksi</p>
                    
                    <a href="{{ route('pemasukan.index') }}" class="sidebar-item {{ request()->routeIs('pemasukan.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Pemasukan</span>
                    </a>
                    
                    <a href="{{ route('pengeluaran.index') }}" class="sidebar-item {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                        </svg>
                        <span>Pengeluaran</span>
                    </a>
                </div>

                {{-- Data Master Section --}}
                <div class="pt-4">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Data Master</p>
                    
                    <a href="{{ route('collector.index') }}" class="sidebar-item {{ request()->routeIs('collector.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Collector</span>
                    </a>
                    
                    <a href="{{ route('bank.index') }}" class="sidebar-item {{ request()->routeIs('bank.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        <span>Data Bank</span>
                    </a>
                    
                    <a href="{{ route('payment-gateway.index') }}" class="sidebar-item {{ request()->routeIs('payment-gateway.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                        </svg>
                        <span>Payment Gateway</span>
                    </a>
                    
                    <a href="{{ route('settlement.index') }}" class="sidebar-item {{ request()->routeIs('settlement.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span>Settlement</span>
                    </a>
                    
                    <a href="{{ route('hutang.index') }}" class="sidebar-item {{ request()->routeIs('hutang.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                        <span>Hutang</span>
                    </a>
                    
                    <a href="{{ route('piutang.index') }}" class="sidebar-item {{ request()->routeIs('piutang.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                        </svg>
                        <span>Piutang</span>
                    </a>
                </div>

                {{-- Lainnya Section --}}
                <div class="pt-4">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Lainnya</p>
                    
                    <a href="{{ route('pajak.index') }}" class="sidebar-item {{ request()->routeIs('pajak.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                        </svg>
                        <span>Pajak</span>
                    </a>
                    
                    <a href="{{ route('laporan.index') }}" class="sidebar-item {{ request()->routeIs('laporan.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Laporan</span>
                    </a>
                    
                    <a href="{{ route('zakat.index') }}" class="sidebar-item {{ request()->routeIs('zakat.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span>Zakat Penghasilan</span>
                    </a>

                    <a href="{{ route('settings.index') }}" class="sidebar-item {{ request()->routeIs('settings.*') ? 'active' : '' }} w-full flex items-center gap-3 px-4 py-3 rounded-lg" style="color: var(--text);">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Pengaturan</span>
                    </a>
                </div>
            </div>
        </nav>

        {{-- User Profile --}}
        <div class="p-4 border-t" style="border-color: var(--border);">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-sky-400 to-violet-500 flex items-center justify-center text-white font-semibold">
                    {{ auth()->user()->initial ?? 'A' }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium truncate" style="color: var(--text);">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" style="color: var(--text);" title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
