@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan')
@section('page-subtitle', 'Laporan keuangan perusahaan')

@section('content')
<div class="space-y-6">
    {{-- Toolbar --}}
    <div class="flex flex-col sm:flex-row gap-4 justify-between">
        <div class="flex gap-2 flex-wrap">
            <select id="month-select" class="px-4 py-2 rounded-lg text-sm" style="background: var(--card); color: var(--text); border: 1px solid var(--border);" onchange="updatePeriod()">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <select id="year-select" class="px-4 py-2 rounded-lg text-sm" style="background: var(--card); color: var(--text); border: 1px solid var(--border);" onchange="updatePeriod()">
                @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('laporan.export', ['type' => 'pdf', 'year' => $year, 'month' => $month]) }}" class="px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" style="background: var(--card); color: var(--text); border: 1px solid var(--border);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export PDF
            </a>
            <a href="{{ route('laporan.export', ['type' => 'excel', 'year' => $year, 'month' => $month]) }}" class="px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" style="background: var(--card); color: var(--text); border: 1px solid var(--border);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </a>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Laporan Keuangan --}}
        <div class="rounded-2xl p-5" style="background: var(--card); border: 1px solid var(--border);">
            <h3 class="font-semibold mb-4" style="color: var(--text);">Laporan Keuangan</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center py-3" style="border-bottom: 1px solid var(--border);">
                    <span class="text-slate-500">Total Pemasukan</span>
                    <span class="font-semibold text-emerald-500">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center py-3" style="border-bottom: 1px solid var(--border);">
                    <span class="text-slate-500">Total Pengeluaran</span>
                    <span class="font-semibold text-rose-500">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center py-3">
                    <span class="font-semibold" style="color: var(--text);">Laba Bersih</span>
                    <span class="font-bold text-xl text-sky-500">Rp {{ number_format($profit, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Laporan Laba / Rugi Chart --}}
        <div class="rounded-2xl p-5" style="background: var(--card); border: 1px solid var(--border);">
            <h3 class="font-semibold mb-4" style="color: var(--text);">Laporan Laba / Rugi</h3>
            <div class="chart-container">
                <canvas id="profitLossChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Trend Chart --}}
    <div class="rounded-2xl p-5" style="background: var(--card); border: 1px solid var(--border);">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold" style="color: var(--text);">Tren Keuangan</h3>
            <div class="flex gap-2">
                <button class="tab-btn active px-3 py-1 rounded-lg text-xs font-medium" onclick="switchReportChart(this, 'line')">Line</button>
                <button class="tab-btn px-3 py-1 rounded-lg text-xs font-medium text-slate-500" onclick="switchReportChart(this, 'bar')">Bar</button>
            </div>
        </div>
        <div class="chart-container" style="height: 350px;">
            <canvas id="reportChart"></canvas>
        </div>
    </div>

    {{-- Saldo Bank --}}
    <div class="rounded-2xl p-5" style="background: var(--card); border: 1px solid var(--border);">
        <h3 class="font-semibold mb-4" style="color: var(--text);">Saldo Bank</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($bankBalances as $bank)
            <div class="flex items-center justify-between p-4 rounded-xl" style="background: var(--bg); border: 1px solid var(--border);">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold" style="color: var(--text);">{{ $bank->name }}</p>
                        <p class="text-xs text-slate-500">{{ $bank->account_number }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-500 mb-1">Saldo</p>
                    <p class="font-bold text-emerald-500">{{ $bank->formatted_computed_balance ?? $bank->formatted_current_balance }}</p>
                </div>
            </div>
            @empty
            <div class="col-span-2 py-8 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <p class="text-slate-500">Belum ada data bank</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
function updatePeriod() {
    const year = document.getElementById('year-select').value;
    const month = document.getElementById('month-select').value;
    window.location.href = `{{ route('laporan.index') }}?year=${year}&month=${month}`;
}

window.addEventListener('load', function() {
    const monthlyTrend = @json($monthlyTrend);

    // Init Profit Loss Chart
    const profitLossCtx = document.getElementById('profitLossChart').getContext('2d');
    const profitLossChart = new Chart(profitLossCtx, {
        type: 'bar',
        data: {
            labels: monthlyTrend.map(d => d.month),
            datasets: [{
                label: 'Laba/Rugi',
                data: monthlyTrend.map(d => d.income - d.expense),
                backgroundColor: monthlyTrend.map(d => (d.income - d.expense) >= 0 ? '#10b981' : '#ef4444'),
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    // Init Report Chart
    let reportChart;
    const reportCtx = document.getElementById('reportChart').getContext('2d');
    reportChart = new Chart(reportCtx, {
        type: 'line',
        data: {
            labels: monthlyTrend.map(d => d.month),
            datasets: [{
                label: 'Pemasukan',
                data: monthlyTrend.map(d => d.income),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Pengeluaran',
                data: monthlyTrend.map(d => d.expense),
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    // Switch chart type
    window.switchReportChart = function(button, type) {
        button.parentElement.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
            btn.classList.add('text-slate-500');
        });
        button.classList.add('active');
        button.classList.remove('text-slate-500');

        reportChart.config.type = type;
        reportChart.update();
    }
});
</script>
@endpush
@endsection
