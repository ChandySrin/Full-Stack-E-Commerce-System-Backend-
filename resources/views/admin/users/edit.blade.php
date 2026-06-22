@extends('admin.layouts.app')

@section('title', 'Edit User')

@section('content')
    <section class="panel">
        <form class="form" action="{{ route('admin.users.update', $user) }}" method="POST">
            @method('PUT')
            @include('admin.users._form')
        </form>
        <p class="muted">Leave password blank to keep the current password.</p>
    </section>
@endsection
