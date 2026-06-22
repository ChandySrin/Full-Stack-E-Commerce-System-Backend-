@extends('admin.layouts.app')

@section('title', 'Users')

@section('content')
    <section class="panel">
        <div class="topbar" style="margin-bottom: 12px;">
            <h2 style="margin: 0;">User Management</h2>
            <a class="btn primary" href="{{ route('admin.users.create') }}">New User</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge {{ $user->isAdmin() ? 'on' : 'off' }}">{{ ucfirst($user->role) }}</span></td>
                        <td>{{ $user->created_at?->format('M d, Y') }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">No users yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $users->links() }}</div>
    </section>
@endsection
