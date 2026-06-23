@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between gap-3 mb-3">
            <form class="d-flex gap-2" method="GET">
                <input name="search" class="form-control" placeholder="Cari produk" value="{{ request('search') }}">
                <button class="btn btn-outline-primary">Cari</button>
            </form>
            <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach($products as $product)
                    <tr>
                        <td><img class="product-thumb" src="{{ $product->imageUrl() ?: 'https://placehold.co/80x80?text=Produk' }}" alt="{{ $product->name }}"></td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <a class="btn btn-sm btn-warning" href="{{ route('products.edit', $product) }}">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </div>
</div>
@endsection
