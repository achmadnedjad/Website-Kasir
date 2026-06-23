@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between gap-3 mb-3">
            <form class="d-flex gap-2" method="GET">
                <input name="search" class="form-control" placeholder="Cari user" value="{{ request('search') }}">
                <button class="btn btn-outline-primary">Cari</button>
            </form>
            <a href="{{ route('users.create') }}" class="btn btn-primary">Tambah User</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge text-bg-{{ $user->role === 'admin' ? 'primary' : 'secondary' }}">{{ ucfirst($user->role) }}</span></td>
                        <td>
                            <a class="btn btn-sm btn-warning" href="{{ route('users.edit', $user) }}">Edit</a>
                            <form method="POST" action="{{ route('users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</div>
@endsection
