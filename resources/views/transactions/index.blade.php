@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form class="d-flex gap-2 mb-3" method="GET">
            <input name="search" class="form-control" placeholder="Cari nomor transaksi" value="{{ request('search') }}">
            <button class="btn btn-outline-primary">Cari</button>
        </form>
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>Nomor Transaksi</th><th>Tanggal</th><th>Kasir</th><th>Total</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->invoice_number }}</td>
                        <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $transaction->cashier->name }}</td>
                        <td>Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-sm btn-primary">Detail</a>
                            <a href="{{ route('transactions.receipt', $transaction) }}" class="btn btn-sm btn-outline-secondary">Struk</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $transactions->links() }}
    </div>
</div>
@endsection
