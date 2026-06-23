@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('users.store') }}">
        @include('users._form')
    </form>
</div></div>
@endsection
