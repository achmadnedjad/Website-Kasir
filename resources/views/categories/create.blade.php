@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('categories.store') }}">
        @include('categories._form')
    </form>
</div></div>
@endsection
