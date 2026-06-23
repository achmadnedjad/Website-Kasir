@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between gap-3 mb-3">
            <form class="d-flex gap-2" method="GET">
                <input name="search" class="form-control" placeholder="Cari kategori" value="{{ request('search') }}">
                <button class="btn btn-outline-primary">Cari</button>
            </form>
            <a href="{{ route('categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>Nama</th><th>Deskripsi</th><th>Produk</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td>
                            <a class="btn btn-sm btn-warning" href="{{ route('categories.edit', $category) }}">Edit</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </div>
</div>
@endsection
