@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @include('products._form')
    </form>
</div></div>
@endsection
