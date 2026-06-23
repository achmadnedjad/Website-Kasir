@extends('layouts.app')

@section('title', 'Struk Transaksi')

@section('content')
<div class="card border-0 shadow-sm mx-auto" style="max-width: 420px;">
    <div class="card-body">
        <div class="text-center border-bottom pb-3 mb-3">
            <h5 class="mb-0">Sistem Informasi Kasir</h5>
            <small>{{ $transaction->invoice_number }}</small><br>
            <small>{{ $transaction->transaction_date->format('d/m/Y H:i') }} · {{ $transaction->cashier->name }}</small>
        </div>
        @foreach($transaction->details as $detail)
            <div class="d-flex justify-content-between">
                <span>{{ $detail->product_name }} x{{ $detail->quantity }}</span>
                <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach
        <hr>
        <div class="d-flex justify-content-between fw-bold"><span>Total</span><span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span></div>
        <div class="d-flex justify-content-between"><span>Dibayar</span><span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span></div>
        <div class="d-flex justify-content-between"><span>Kembalian</span><span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span></div>
        <div class="text-center mt-4">Terima kasih</div>
        <button onclick="window.print()" class="btn btn-primary w-100 mt-4 no-print">Cetak</button>
    </div>
</div>
@endsection
