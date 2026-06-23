@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('users.update', $user) }}">
        @include('users._form', ['user' => $user])
    </form>
</div></div>
@endsection
