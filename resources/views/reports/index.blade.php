@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form class="row g-3 align-items-end" method="GET">
            <div class="col-md-3">
                <label class="form-label">Filter</label>
                <select name="type" id="reportType" class="form-select">
                    <option value="daily" @selected(request('type', 'daily') === 'daily')>Harian</option>
                    <option value="monthly" @selected(request('type') === 'monthly')>Bulanan</option>
                    <option value="range" @selected(request('type') === 'range')>Rentang Tanggal</option>
                </select>
            </div>
            <div class="col-md-3 report-field daily-field">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{ request('date', now()->toDateString()) }}">
            </div>
            <div class="col-md-3 report-field monthly-field">
                <label class="form-label">Bulan</label>
                <input type="month" name="month" class="form-control" value="{{ request('month', now()->format('Y-m')) }}">
            </div>
            <div class="col-md-3 report-field range-field">
                <label class="form-label">Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date', now()->toDateString()) }}">
            </div>
            <div class="col-md-3 report-field range-field">
                <label class="form-label">Selesai</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date', now()->toDateString()) }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary">Tampilkan</button>
                <a class="btn btn-outline-danger" href="{{ route('reports.pdf', request()->query()) }}">PDF</a>
                <a class="btn btn-outline-success" href="{{ route('reports.excel', request()->query()) }}">Excel</a>
            </div>
        </form>
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card metric-card"><div class="card-body"><div class="text-muted small">Periode</div><strong>{{ $summary['start_date'] }} s/d {{ $summary['end_date'] }}</strong></div></div></div>
    <div class="col-md-4"><div class="card metric-card"><div class="card-body"><div class="text-muted small">Total Transaksi</div><strong>{{ $summary['total_transactions'] }}</strong></div></div></div>
    <div class="col-md-4"><div class="card metric-card"><div class="card-body"><div class="text-muted small">Pendapatan</div><strong>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</strong></div></div></div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover datatable">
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
        {{ method_exists($transactions, 'links') ? $transactions->links() : '' }}
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleReportFields() {
        const type = document.getElementById('reportType').value;
        document.querySelectorAll('.report-field').forEach((field) => field.classList.add('d-none'));
        document.querySelectorAll(`.${type}-field`).forEach((field) => field.classList.remove('d-none'));
    }
    document.getElementById('reportType').addEventListener('change', toggleReportFields);
    toggleReportFields();
</script>
@endpush
