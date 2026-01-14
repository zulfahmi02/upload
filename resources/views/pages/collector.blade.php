@extends('layouts.app')

@section('title', 'Collector')
@section('page-title', 'Collector')
@section('page-subtitle', 'Kelola data collector dan piutang')

@section('content')
    <div class="space-y-6">
        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="info-card rounded-xl p-4" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Total Collector</p>
                        <p class="text-xl font-bold" style="color: var(--text);">{{ $stats['total'] }}</p>
                    </div>
                </div>
            </div>
            <div class="info-card rounded-xl p-4" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Total Piutang</p>
                        <p class="text-xl font-bold text-amber-500">Rp
                            {{ number_format($stats['total_receivable'], 0, ',', '.') }}</p>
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
                        <p class="text-xs text-slate-500">Terbayar</p>
                        <p class="text-xl font-bold text-emerald-500">Rp
                            {{ number_format($stats['total_paid'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            <div class="info-card rounded-xl p-4" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Sisa Piutang</p>
                        <p class="text-xl font-bold text-rose-500">Rp {{ number_format($stats['remaining'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Toolbar --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-between">
            <div class="flex gap-2 flex-1">
                <input id="collector-search" type="text" placeholder="Cari collector..." value="{{ $search ?? '' }}"
                    class="flex-1 max-w-xs px-4 py-2 rounded-lg text-sm"
                    style="background: var(--card); color: var(--text); border: 1px solid var(--border);">
                <div id="collector-loader" class="w-6 h-6 hidden"><svg class="w-6 h-6 animate-spin text-slate-400"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg></div>
            </div>
            <button onclick="openModal('modal-add-collector')"
                class="btn-primary px-4 py-2 rounded-lg text-white font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Collector
            </button>
        </div>

        {{-- Table --}}
        <div class="rounded-2xl overflow-hidden" style="background: var(--card); border: 1px solid var(--border);">
            <div id="collector-table">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead style="background: var(--bg);">
                            <tr class="text-left text-xs text-slate-500">
                                <th class="px-4 py-3 font-medium">Nama Collector</th>
                                <th class="px-4 py-3 font-medium text-right">Total Piutang</th>
                                <th class="px-4 py-3 font-medium text-right">Terbayar</th>
                                <th class="px-4 py-3 font-medium text-right">Sisa</th>
                                <th class="px-4 py-3 font-medium text-center">Status</th>
                                <th class="px-4 py-3 font-medium text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color: var(--border);">
                            @forelse($collectors as $collector)
                                <tr class="table-row">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-400 to-violet-600 flex items-center justify-center text-white font-bold text-xs">
                                                {{ $collector->initial }}
                                            </div>
                                            <div>
                                                <p class="font-medium text-sm" style="color: var(--text);">
                                                    {{ $collector->name }}</p>
                                                <p class="text-[10px] text-slate-500">{{ $collector->phone }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="font-semibold text-sm"
                                            style="color: var(--text);">{{ $collector->formatted_total_receivable }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span
                                            class="font-semibold text-sm text-emerald-500">{{ $collector->formatted_total_paid }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span
                                            class="font-semibold text-sm text-rose-500">{{ $collector->formatted_remaining }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium"
                                            style="background-color: #d1fae5; color: #064e3b; border: 1px solid #a7f3d0;">
                                            Aktif
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-center gap-1">
                                            <form action="{{ route('collector.destroy', $collector) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Yakin hapus collector ini?')"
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
                                    <td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada data collector</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($collectors->hasPages())
                    <div class="px-5 py-4" style="border-top: 1px solid var(--border);">
                        {{ $collectors->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Add Collector --}}
    <div id="modal-add-collector" class="fixed inset-0 z-50 hidden modal-backdrop flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl p-6" style="background: var(--card);">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: var(--text);">Tambah Collector</h3>
                <button onclick="closeModal('modal-add-collector')"
                    class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="{{ route('collector.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Nama Collector *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">No. Telepon *</label>
                    <input type="text" name="phone" required class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2" style="color: var(--text);">Total Piutang Awal</label>
                    <input type="number" name="total_receivable" value="0" class="w-full px-4 py-2.5 rounded-lg text-sm"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border);">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('modal-add-collector')" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-all hover:opacity-80"
                        style="border: 1px solid var(--border); color: var(--text);">Batal</button>
                    <button type="submit" class="flex-1 btn-primary px-4 py-2.5 rounded-lg text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @push('scripts')
        <script>
            (function () {
                const input = document.getElementById('collector-search');
                const loader = document.getElementById('collector-loader');
                const status = document.getElementById('collector-status');
                let timeout = null;

                async function load() {
                    const container = document.getElementById('collector-table');
                    try {
                        loader.classList.remove('hidden');
                        const url = new URL(window.location.href);
                        const q = (input && input.value) ? input.value.trim() : '';
                        if (q) url.searchParams.set('search', q); else url.searchParams.delete('search');
                        if (status && status.value) url.searchParams.set('status', status.value); else url.searchParams.delete('status');
                        const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        const text = await res.text();
                        const doc = new DOMParser().parseFromString(text, 'text/html');
                        const replacement = doc.getElementById('collector-table');
                        if (replacement) container.innerHTML = replacement.innerHTML;
                    } catch (err) { console.error(err); }
                    finally { loader.classList.add('hidden'); }
                }

                if (input) input.addEventListener('input', () => { clearTimeout(timeout); timeout = setTimeout(load, 300); });
                if (status) status.addEventListener('change', () => load());
            })();
        </script>
    @endpush

@endsection