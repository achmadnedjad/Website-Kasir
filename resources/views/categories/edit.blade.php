@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('categories.update', $category) }}">
        @include('categories._form', ['category' => $category])
    </form>
</div></div>
@endsection
