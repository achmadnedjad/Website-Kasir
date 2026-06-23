<table>
    <thead>
    <tr>
        <th colspan="4">Laporan Penjualan</th>
    </tr>
    <tr>
        <th>Periode</th>
        <th>{{ $summary['start_date'] }} s/d {{ $summary['end_date'] }}</th>
        <th>Total Transaksi</th>
        <th>{{ $summary['total_transactions'] }}</th>
    </tr>
    <tr>
        <th>Nomor</th>
        <th>Tanggal</th>
        <th>Kasir</th>
        <th>Total</th>
    </tr>
    </thead>
    <tbody>
    @foreach($transactions as $transaction)
        <tr>
            <td>{{ $transaction->invoice_number }}</td>
            <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
            <td>{{ $transaction->cashier->name }}</td>
            <td>{{ $transaction->total }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
