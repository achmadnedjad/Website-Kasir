<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f1f5f9; }
    </style>
</head>
<body>
    <h2>Laporan Penjualan</h2>
    <p>Periode: {{ $summary['start_date'] }} s/d {{ $summary['end_date'] }}</p>
    <p>Total Transaksi: {{ $summary['total_transactions'] }} | Pendapatan: Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
    <table>
        <thead><tr><th>Nomor</th><th>Tanggal</th><th>Kasir</th><th>Total</th></tr></thead>
        <tbody>
        @foreach($transactions as $transaction)
            <tr>
                <td>{{ $transaction->invoice_number }}</td>
                <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                <td>{{ $transaction->cashier->name }}</td>
                <td>Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
