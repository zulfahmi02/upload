@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Keuangan')
@section('page-subtitle')
    Ringkasan keuangan {{ strtolower($periodLabel) }}
@endsection

@section('content')
    <div class="space-y-6">
        {{-- Info Cards - Redesigned with better layout --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            {{-- Total Pemasukan --}}
            <div class="info-card rounded-2xl p-5 shadow-sm hover:shadow-lg transition-all duration-300 border-l-4 border-emerald-500"
                style="background: var(--card); border-top: 1px solid var(--border); border-right: 1px solid var(--border); border-bottom: 1px solid var(--border);">
                <div class="flex items-start justify-between mb-3">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Pemasukan</p>
                    <div class="text-2xl font-bold break-words" style="color: var(--text); line-height: 1.2;">
                        <span class="count-up" data-target="{{ $totalIncome ?? 0 }}" data-key="totalIncome">Rp
                            {{ number_format($totalIncome ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">{{ $periodLabel }}</p>
                </div>
            </div>

            {{-- Total Pengeluaran --}}
            <div class="info-card rounded-2xl p-5 shadow-sm hover:shadow-lg transition-all duration-300 border-l-4 border-rose-500"
                style="background: var(--card); border-top: 1px solid var(--border); border-right: 1px solid var(--border); border-bottom: 1px solid var(--border);">
                <div class="flex items-start justify-between mb-3">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-rose-500 to-rose-600 flex items-center justify-center shadow-lg shadow-rose-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Pengeluaran</p>
                    <div class="text-2xl font-bold break-words" style="color: var(--text); line-height: 1.2;">
                        <span class="count-up" data-target="{{ $totalExpense ?? 0 }}" data-key="totalExpense">Rp
                            {{ number_format($totalExpense ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">{{ $periodLabel }}</p>
                </div>
            </div>

            {{-- Kas Tunai --}}
            <div class="info-card rounded-2xl p-5 shadow-sm hover:shadow-lg transition-all duration-300 border-l-4 border-sky-500"
                style="background: var(--card); border-top: 1px solid var(--border); border-right: 1px solid var(--border); border-bottom: 1px solid var(--border);">
                <div class="flex items-start justify-between mb-3">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-sky-500 to-sky-600 flex items-center justify-center shadow-lg shadow-sky-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Kas Tunai</p>
                    <div class="text-2xl font-bold break-words" style="color: var(--text); line-height: 1.2;">
                        <span class="count-up" data-target="{{ $kasTunai ?? 0 }}" data-key="kasTunai">Rp
                            {{ number_format($kasTunai ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Tersedia</p>
                </div>
            </div>

            {{-- Piutang Collector --}}
            <div class="info-card rounded-2xl p-5 shadow-sm hover:shadow-lg transition-all duration-300 border-l-4 border-amber-500"
                style="background: var(--card); border-top: 1px solid var(--border); border-right: 1px solid var(--border); border-bottom: 1px solid var(--border);">
                <div class="flex items-start justify-between mb-3">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Piutang</p>
                    <div class="text-2xl font-bold break-words" style="color: var(--text); line-height: 1.2;">
                        <span class="count-up" data-target="{{ ($totalReceivable ?? $totalPiutangCollector ?? 0) }}"
                            data-key="totalReceivable">
                            Rp {{ number_format(($totalReceivable ?? $totalPiutangCollector ?? 0), 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2 mt-2">
                        <p class="text-xs text-slate-500">Collector aktif</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold" style="background-color: #fef3c7; color: #78350f; border: 1px solid #fde68a;">
                            {{ $jumlahCollector ?? 0 }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Saldo Bank --}}
            <div class="info-card rounded-2xl p-5 shadow-sm hover:shadow-lg transition-all duration-300 border-l-4 border-blue-500"
                style="background: var(--card); border-top: 1px solid var(--border); border-right: 1px solid var(--border); border-bottom: 1px solid var(--border);">
                <div class="flex items-start justify-between mb-3">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Bank</p>
                    <div class="text-2xl font-bold break-words" style="color: var(--text); line-height: 1.2;">
                        <span class="count-up" data-target="{{ $saldoBank ?? 0 }}" data-key="saldoBank">Rp
                            {{ number_format($saldoBank ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center gap-2 mt-2">
                        <p class="text-xs text-slate-500">Rekening aktif</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold" style="background-color: #e0f2fe; color: #0c4a6e; border: 1px solid #bae6fd;">
                            {{ $jumlahBank }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Saldo Payment Gateway --}}
            <div class="info-card rounded-2xl p-5 shadow-sm hover:shadow-lg transition-all duration-300 border-l-4 border-violet-500"
                style="background: var(--card); border-top: 1px solid var(--border); border-right: 1px solid var(--border); border-bottom: 1px solid var(--border);">
                <div class="flex items-start justify-between mb-3">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-violet-500 to-violet-600 flex items-center justify-center shadow-lg shadow-violet-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Gateway</p>
                    <div class="text-2xl font-bold break-words" style="color: var(--text); line-height: 1.2;">
                        <span class="count-up" data-target="{{ $saldoPaymentGateway ?? 0 }}"
                            data-key="saldoPaymentGateway">Rp
                            {{ number_format($saldoPaymentGateway ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center gap-2 mt-2">
                        <p class="text-xs text-slate-500">Payment aktif</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold" style="background-color: #ede9fe; color: #4c1d95; border: 1px solid #ddd6fe;">
                            {{ $jumlahPaymentGateway }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Laba Bersih - Highlighted Card (Span 2 columns on larger screens) --}}
            <div class="info-card rounded-2xl p-6 sm:col-span-2 shadow-lg hover:shadow-xl transition-all duration-300"
                style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); border: none;">
                <div class="flex items-start justify-between mb-4">
                    <div
                        class="w-14 h-14 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-sky-100 mb-2">Laba Bersih</p>
                    <div class="text-3xl font-bold text-white break-words mb-2" style="line-height: 1.2;">
                        <span class="count-up" data-target="{{ $savings }}" data-key="savings">Rp 0</span>
                    </div>
                    <p class="text-sm text-sky-50">{{ $periodLabel }}</p>
                </div>
            </div>
        </div>

        {{-- Charts Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Income Chart --}}
            <div class="rounded-2xl p-5" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold" style="color: var(--text);">Grafik Pemasukan</h3>
                    <div class="flex gap-2">
                        <button class="tab-btn active px-3 py-1 rounded-lg text-xs font-medium"
                            onclick="switchChartTab(this, 'income', 'line')">Line</button>
                        <button class="tab-btn px-3 py-1 rounded-lg text-xs font-medium text-slate-500"
                            onclick="switchChartTab(this, 'income', 'bar')">Bar</button>
                    </div>
                </div>
                <div class="chart-container h-80">
                    <canvas id="incomeChart" loading="lazy"></canvas>
                </div>
            </div>

            {{-- Expense Chart --}}
            <div class="rounded-2xl p-5" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold" style="color: var(--text);">Grafik Pengeluaran</h3>
                    <div class="flex gap-2">
                        <button class="tab-btn active px-3 py-1 rounded-lg text-xs font-medium"
                            onclick="switchChartTab(this, 'expense', 'bar')">Bar</button>
                        <button class="tab-btn px-3 py-1 rounded-lg text-xs font-medium text-slate-500"
                            onclick="switchChartTab(this, 'expense', 'line')">Area</button>
                    </div>
                </div>
                <div class="chart-container h-80">
                    <canvas id="expenseChart" loading="lazy"></canvas>
                </div>
            </div>

            {{-- Collector Receivables Chart --}}
            <div class="rounded-2xl p-5 lg:col-span-2" style="background: var(--card); border: 1px solid var(--border);">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold" style="color: var(--text);">Piutang per Collector</h3>
                    <div class="flex gap-2">
                        <button class="tab-btn active px-3 py-1 rounded-lg text-xs font-medium"
                            onclick="switchChartTab(this, 'collector', 'bar')">Bar</button>
                        <button class="tab-btn px-3 py-1 rounded-lg text-xs font-medium text-slate-500"
                            onclick="switchChartTab(this, 'collector', 'pie')">Pie</button>
                    </div>
                </div>
                <div class="chart-container h-80">
                    <canvas id="collectorChart" loading="lazy"></canvas>
                </div>
            </div>
        </div>

        {{-- Recent Transactions --}}
        <div class="rounded-2xl p-5" style="background: var(--card); border: 1px solid var(--border);">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold" style="color: var(--text);">Transaksi Terbaru</h3>
                <a href="{{ route('pemasukan.index') }}" class="text-sm text-sky-500 hover:text-sky-600 font-medium">Lihat
                    Semua</a>
            </div>
            <div class="overflow-x-auto scrollbar-thin">
                <table class="min-w-full bg-transparent">
                    <thead class="bg-slate-50/50">
                        <tr class="text-left text-sm text-slate-500">
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium">Deskripsi</th>
                            <th class="px-4 py-3 font-medium">Kategori</th>
                            <th class="px-4 py-3 font-medium text-right">Jumlah</th>
                            <th class="px-4 py-3 font-medium text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color: var(--border);">
                        @forelse($recentTransactions as $transaction)
                            <tr class="table-row">
                                <td class="px-4 py-3 text-sm" style="color: var(--text);">
                                    {{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-sm" style="color: var(--text);">{{ $transaction->description }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium"
                                        style="{{ $transaction->type == 'income' ? 'background-color: #d1fae5; color: #064e3b; border: 1px solid #a7f3d0;' : 'background-color: #ffe4e6; color: #881337; border: 1px solid #fecdd3;' }}">
                                        {{ $transaction->category }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 py-3 text-sm text-right font-medium" style="{{ $transaction->type == 'income' ? 'color: #047857;' : 'color: #be123c;' }}">
                                    {{ $transaction->type == 'income' ? '+' : '-' }} Rp
                                    {{ number_format($transaction->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span
                                        class="inline-block w-2.5 h-2.5 rounded-full {{ $transaction->type == 'income' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada transaksi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Wait for window to fully load (including all modules)
            window.addEventListener('load', function () {
                // Count up animation
                function animateCountUp() {
                    document.querySelectorAll('.count-up').forEach(el => {
                        const target = parseFloat(el.dataset.target);
                        const duration = 1500;
                        const step = target / (duration / 16);
                        let current = 0;

                        const timer = setInterval(() => {
                            current += step;
                            if (current >= target) {
                                current = target;
                                clearInterval(timer);
                            }
                            el.textContent = 'Rp ' + Math.floor(current).toLocaleString('id-ID');
                        }, 16);
                    });
                }


                // Chart data from backend
                const monthlyData = @json($monthlyData ?? []);
                const collectorData = @json($collectorData ?? []);

                // Store canvas contexts globally for switching
                let incomeCtx, expenseCtx, collectorCtx;

                // Lazy initialize charts when visible (Intersection Observer)
                const chartObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting && !entry.target.dataset.initialized) {
                            entry.target.dataset.initialized = 'true';
                            const chartId = entry.target.id;

                            if (chartId === 'incomeChart') initIncomeChart();
                            else if (chartId === 'expenseChart') initExpenseChart();
                            else if (chartId === 'collectorChart') initCollectorChart();

                            chartObserver.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '50px' });

                // Observe all charts
                ['incomeChart', 'expenseChart', 'collectorChart'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) chartObserver.observe(el);
                });

                // Income Chart
                let incomeChart;
                function initIncomeChart() {
                    incomeCtx = document.getElementById('incomeChart').getContext('2d');
                    incomeChart = new Chart(incomeCtx, {
                        type: 'line',
                        data: {
                            labels: monthlyData.map(d => d.month),
                            datasets: [{
                                label: 'Pemasukan',
                                data: monthlyData.map(d => d.income),
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                tension: 0.4,
                                fill: true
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
                                        callback: function (value) {
                                            return 'Rp ' + value.toLocaleString('id-ID');
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                // Expense Chart
                let expenseChart;
                function initExpenseChart() {
                    expenseCtx = document.getElementById('expenseChart').getContext('2d');
                    expenseChart = new Chart(expenseCtx, {
                        type: 'bar',
                        data: {
                            labels: monthlyData.map(d => d.month),
                            datasets: [{
                                label: 'Pengeluaran',
                                data: monthlyData.map(d => d.expense),
                                backgroundColor: 'rgba(239, 68, 68, 0.8)',
                                borderColor: '#ef4444',
                                borderWidth: 1,
                                borderRadius: 4,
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
                                x: {
                                    grid: {
                                        display: true,
                                        color: 'rgba(0, 0, 0, 0.05)'
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    suggestedMax: 1,
                                    grid: {
                                        display: true,
                                        color: 'rgba(0, 0, 0, 0.05)'
                                    },
                                    ticks: {
                                        callback: function (value) {
                                            return 'Rp ' + value.toLocaleString('id-ID');
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                // Collector Chart
                let collectorChart;
                function initCollectorChart() {
                    collectorCtx = document.getElementById('collectorChart').getContext('2d');
                    collectorChart = new Chart(collectorCtx, {
                        type: 'bar',
                        data: {
                            labels: collectorData.map(d => d.name),
                            datasets: [{
                                label: 'Piutang',
                                data: collectorData.map(d => d.piutang),
                                backgroundColor: '#f59e0b',
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            indexAxis: 'y',
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function (value) {
                                            return 'Rp ' + value.toLocaleString('id-ID');
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                // Switch chart type - make it global so onclick can access it
                window.switchChartTab = function (button, chartName, type) {
                    // Update button states
                    button.parentElement.querySelectorAll('.tab-btn').forEach(btn => {
                        btn.classList.remove('active');
                        btn.classList.add('text-slate-500');
                    });
                    button.classList.add('active');
                    button.classList.remove('text-slate-500');

                    // Switch chart type
                    if (chartName === 'income') {
                        incomeChart.config.type = type;
                        if (type === 'bar') {
                            incomeChart.data.datasets[0].fill = false;
                        } else {
                            incomeChart.data.datasets[0].fill = true;
                        }
                        incomeChart.update();
                    } else if (chartName === 'expense') {
                        expenseChart.config.type = type;
                        if (type === 'line') {
                            expenseChart.data.datasets[0].fill = true;
                            expenseChart.data.datasets[0].tension = 0.4;
                        }
                        expenseChart.update();
                    } else if (chartName === 'collector') {
                        // Ensure collectorCtx is initialized
                        if (!collectorCtx) {
                            collectorCtx = document.getElementById('collectorChart').getContext('2d');
                        }
                        if (collectorChart) {
                            collectorChart.destroy();
                        }
                        if (type === 'pie') {
                            collectorChart = new Chart(collectorCtx, {
                                type: 'pie',
                                data: {
                                    labels: collectorData.map(d => d.name),
                                    datasets: [{
                                        data: collectorData.map(d => d.piutang),
                                        backgroundColor: ['#f59e0b', '#0ea5e9', '#10b981', '#8b5cf6', '#ef4444'],
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: {
                                            position: 'right'
                                        }
                                    }
                                }
                            });
                        } else {
                            collectorChart = new Chart(collectorCtx, {
                                type: 'bar',
                                data: {
                                    labels: collectorData.map(d => d.name),
                                    datasets: [{
                                        label: 'Piutang',
                                        data: collectorData.map(d => d.piutang),
                                        backgroundColor: '#f59e0b',
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    indexAxis: 'y',
                                    plugins: {
                                        legend: {
                                            display: false
                                        }
                                    },
                                    scales: {
                                        x: {
                                            beginAtZero: true,
                                            ticks: {
                                                callback: function (value) {
                                                    return 'Rp ' + value.toLocaleString('id-ID');
                                                }
                                            }
                                        }
                                    }
                                }
                            });
                        }
                    }
                }

                // Initialize animations
                animateCountUp();
            }); // End of window.addEventListener('load')
        </script>
    @endpush
@endsection