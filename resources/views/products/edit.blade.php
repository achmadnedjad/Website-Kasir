@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @include('products._form', ['product' => $product])
    </form>
</div></div>
@endsection
