@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
@php
    $metrics = [
        ['label' => 'Total Produk', 'value' => $totalProducts],
        ['label' => 'Total Kategori', 'value' => $totalCategories],
        ['label' => 'Total Transaksi', 'value' => $totalTransactions],
        ['label' => 'Total User', 'value' => $totalUsers],
        ['label' => 'Pendapatan Hari Ini', 'value' => 'Rp '.number_format($todayRevenue, 0, ',', '.')],
        ['label' => 'Pendapatan Bulan Ini', 'value' => 'Rp '.number_format($monthRevenue, 0, ',', '.')],
    ];
@endphp
<div class="row g-3 mb-4">
    @foreach($metrics as $metric)
        <div class="col-md-4 col-xl-2">
            <div class="card metric-card h-100">
                <div class="card-body">
                    <div class="small text-muted">{{ $metric['label'] }}</div>
                    <div class="h4 mb-0">{{ $metric['value'] }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Grafik Penjualan 14 Hari</h5>
                <canvas id="salesChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Stok Menipis</h5>
                <div class="list-group list-group-flush">
                    @forelse($lowStockProducts as $product)
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span>{{ $product->name }}</span><span class="badge text-bg-warning">{{ $product->stock }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Tidak ada produk stok menipis.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
        <h5 class="card-title">Transaksi Terbaru</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>No</th><th>Tanggal</th><th>Kasir</th><th>Total</th></tr></thead>
                <tbody>
                @foreach($recentTransactions as $transaction)
                    <tr>
                        <td>{{ $transaction->invoice_number }}</td>
                        <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $transaction->cashier->name }}</td>
                        <td>Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{ label: 'Penjualan', data: @json($chartData), borderColor: '#2563eb', backgroundColor: 'rgba(37, 99, 235, .12)', tension: .35, fill: true }]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });
</script>
@endpush
