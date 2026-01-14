<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #0ea5e9;
        }
        .header h1 {
            font-size: 24px;
            color: #0ea5e9;
            margin-bottom: 5px;
        }
        .header .period {
            font-size: 14px;
            color: #64748b;
        }
        .summary {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #cbd5e1;
        }
        .summary-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 14px;
            padding-top: 12px;
            border-top: 2px solid #94a3b8;
        }
        .summary-label {
            color: #475569;
        }
        .summary-value {
            font-weight: 600;
        }
        .profit-positive {
            color: #10b981;
        }
        .profit-negative {
            color: #ef4444;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e2e8f0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table th {
            background: #0ea5e9;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
        }
        table td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
        }
        table tr:last-child td {
            border-bottom: none;
        }
        table tr:nth-child(even) {
            background: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .bank-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .bank-card {
            flex: 1;
            min-width: 45%;
            background: #f8fafc;
            padding: 12px;
            border-radius: 6px;
            border-left: 4px solid #0ea5e9;
        }
        .bank-name {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .bank-account {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 6px;
        }
        .bank-balance {
            font-size: 14px;
            font-weight: bold;
            color: #0ea5e9;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN KEUANGAN</h1>
        <p class="period">Periode: {{ $startDate->translatedFormat('d F Y') }} - {{ $endDate->translatedFormat('d F Y') }}</p>
    </div>

    <div class="summary">
        <div class="summary-row">
            <span class="summary-label">Total Pemasukan</span>
            <span class="summary-value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Total Pengeluaran</span>
            <span class="summary-value">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Laba/Rugi</span>
            <span class="summary-value {{ $profit >= 0 ? 'profit-positive' : 'profit-negative' }}">
                Rp {{ number_format($profit, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">Detail Pemasukan</h2>
        @if($incomes->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th style="width: 12%">Tanggal</th>
                        <th style="width: 20%">Nama Pelanggan</th>
                        <th style="width: 15%" class="text-right">Jumlah</th>
                        <th style="width: 15%">Kategori</th>
                        <th style="width: 13%">Metode</th>
                        <th style="width: 25%">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($incomes as $income)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($income->transaction_date)->format('d/m/Y') }}</td>
                            <td>{{ $income->customer_name }}</td>
                            <td class="text-right">Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                            <td>{{ $income->category }}</td>
                            <td>
                                {{ ucfirst($income->payment_method) }}
                                @if($income->payment_method === 'bank' && $income->bank)
                                    <br><small>({{ $income->bank->name }})</small>
                                @elseif($income->payment_method === 'gateway' && $income->paymentGateway)
                                    <br><small>({{ $income->paymentGateway->provider }})</small>
                                @elseif($income->collector)
                                    <br><small>({{ $income->collector->name }})</small>
                                @endif
                            </td>
                            <td>{{ $income->description ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="no-data">Tidak ada data pemasukan untuk periode ini</p>
        @endif
    </div>

    <div class="section">
        <h2 class="section-title">Detail Pengeluaran</h2>
        @if($expenses->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th style="width: 12%">Tanggal</th>
                        <th style="width: 20%">Kategori</th>
                        <th style="width: 18%" class="text-right">Jumlah</th>
                        <th style="width: 15%">Metode</th>
                        <th style="width: 35%">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $expense)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($expense->transaction_date)->format('d/m/Y') }}</td>
                            <td>{{ $expense->category }}</td>
                            <td class="text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                            <td>
                                {{ ucfirst($expense->payment_method) }}
                                @if($expense->payment_method === 'bank' && $expense->bank)
                                    <br><small>({{ $expense->bank->name }})</small>
                                @elseif($expense->payment_method === 'gateway' && $expense->paymentGateway)
                                    <br><small>({{ $expense->paymentGateway->provider }})</small>
                                @endif
                            </td>
                            <td>{{ $expense->description ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="no-data">Tidak ada data pengeluaran untuk periode ini</p>
        @endif
    </div>

    <div class="section">
        <h2 class="section-title">Saldo Bank</h2>
        @if(count($bankBalances) > 0)
            <table>
                <thead>
                    <tr>
                        <th style="width: 35%">Bank</th>
                        <th style="width: 30%">Nomor Rekening</th>
                        <th style="width: 35%" class="text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bankBalances as $bank)
                        <tr>
                            <td>{{ $bank->name }}</td>
                            <td>{{ $bank->account_number }}</td>
                            <td class="text-right">Rp {{ number_format($bank->current_balance, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="no-data">Tidak ada data bank aktif</p>
        @endif
    </div>

    <div class="footer">
        <p>Laporan ini digenerate secara otomatis pada {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>
</body>
</html>
