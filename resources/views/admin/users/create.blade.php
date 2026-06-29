@extends('admin.layouts.app')

@section('title', 'Create User')

@section('content')
    <section class="panel">
        <div class="form-header">
            <a class="back-circle" href="{{ route('admin.users.index') }}">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2>New User</h2>
                <p class="muted">Create an admin or customer account.</p>
            </div>
        </div>
        <form class="form" action="{{ route('admin.users.store') }}" method="POST">
            @include('admin.users._form')
        </form>
    </section>
@endsection
