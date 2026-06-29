@extends('admin.layouts.app')

@section('title', 'Edit User')

@section('content')
    <section class="panel">
        <div class="form-header">
            <a class="back-circle" href="{{ route('admin.users.index') }}">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2>Edit User</h2>
                <p class="muted">Leave password blank to keep the current password.</p>
            </div>
        </div>
        <form class="form" action="{{ route('admin.users.update', $user) }}" method="POST">
            @method('PUT')
            @include('admin.users._form')
        </form>
    </section>
@endsection
