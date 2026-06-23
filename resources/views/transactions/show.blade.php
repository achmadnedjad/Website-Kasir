@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-4">
            <div>
                <h5>{{ $transaction->invoice_number }}</h5>
                <div class="text-muted">{{ $transaction->transaction_date->format('d/m/Y H:i') }} · {{ $transaction->cashier->name }}</div>
            </div>
            <a href="{{ route('transactions.receipt', $transaction) }}" class="btn btn-outline-secondary">Cetak Struk</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                <tbody>
                @foreach($transaction->details as $detail)
                    <tr>
                        <td>{{ $detail->product_name }}</td>
                        <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="row justify-content-end">
            <div class="col-md-4">
                <div class="d-flex justify-content-between"><span>Total</span><strong>Rp {{ number_format($transaction->total, 0, ',', '.') }}</strong></div>
                <div class="d-flex justify-content-between"><span>Dibayar</span><span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span></div>
                <div class="d-flex justify-content-between"><span>Kembalian</span><span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
