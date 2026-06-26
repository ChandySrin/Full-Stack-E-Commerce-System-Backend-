@extends('admin.layouts.app')

@section('title', 'Users')

@section('content')

    
    <section class="panel">
        <div class="topbar" style="margin-bottom: 12px;">
            <div>
                <h2 style="margin: 0;">Users</h2>
                <p class="muted" style="margin: 4px 0 0;">Manage accounts and roles.</p>
            </div>
            <a class="btn primary" href="{{ route('admin.users.create') }}" style="display:inline-flex; align-items:center; gap:8px;">
                <i class="bi bi-person-plus"></i>
                New User
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <div class="user-name-cell">
                                @if ($user->avatar ?? false)
                                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="user-avatar">
                                @else
                                    <span class="user-avatar-placeholder">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </span>
                                @endif
                                <span class="user-name">{{ $user->name }}</span>
                            </div>
                        </td>

                        <td class="user-email">
                            <i class="bi bi-envelope" style="margin-right:4px; color:#9CA3AF;"></i>
                            {{ $user->email }}
                        </td>

                        <td>
                            <span class="role-badge {{ $user->isAdmin() ? 'role-admin' : 'role-user' }}">
                                <i class="bi {{ $user->isAdmin() ? 'bi-shield-check' : 'bi-person' }}"></i>
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="date-cell">
                            <i class="bi bi-calendar3" style="margin-right:4px; color:#9CA3AF;"></i>
                            {{ $user->created_at?->format('M d, Y') }}
                        </td>

                        <td>
                            <div class="row-actions">
                                <a class="icon-btn edit" href="{{ route('admin.users.edit', $user) }}">
                                    <i class="bi bi-pencil"></i>
                                    Edit
                                </a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                    onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="icon-btn delete" type="submit">
                                        <i class="bi bi-trash3"></i>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 48px 10px;">
                            <div style="color: #9CA3AF; font-size: 32px; margin-bottom: 8px;">
                                <i class="bi bi-people"></i>
                            </div>
                            <p class="muted" style="margin: 0 0 8px;">No users yet.</p>
                            <a href="{{ route('admin.users.create') }}" class="btn primary" style="font-size:13px; display:inline-flex; align-items:center; gap:6px;">
                                <i class="bi bi-person-plus"></i> Add first user
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="custom-pagination">
            @if ($users->onFirstPage())
                <span class="pg-disabled">
                    <i class="bi bi-chevron-left" style="font-size:11px;"></i>
                </span>
            @else
                <a class="pg-nav" href="{{ $users->previousPageUrl() }}">
                    <i class="bi bi-chevron-left" style="font-size:11px;"></i>
                </a>
            @endif

            @php
                $start = max(1, $users->currentPage() - 2);
                $end   = min($users->lastPage(), $users->currentPage() + 2);
            @endphp

            @if ($start > 1)
                <a class="pg-num" href="{{ $users->url(1) }}">1</a>
                @if ($start > 2)
                    <span class="pg-disabled" style="border:none; background:none; color:#9CA3AF;">…</span>
                @endif
            @endif

            @foreach ($users->getUrlRange($start, $end) as $page => $url)
                @if ($page == $users->currentPage())
                    <span class="pg-current">{{ $page }}</span>
                @else
                    <a class="pg-num" href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($end < $users->lastPage())
                @if ($end < $users->lastPage() - 1)
                    <span class="pg-disabled" style="border:none; background:none; color:#9CA3AF;">…</span>
                @endif
                <a class="pg-num" href="{{ $users->url($users->lastPage()) }}">{{ $users->lastPage() }}</a>
            @endif

            @if ($users->hasMorePages())
                <a class="pg-nav" href="{{ $users->nextPageUrl() }}">
                    <i class="bi bi-chevron-right" style="font-size:11px;"></i>
                </a>
            @else
                <span class="pg-disabled">
                    <i class="bi bi-chevron-right" style="font-size:11px;"></i>
                </span>
            @endif
        </div>

        <div class="pagination-info">
            Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} users
        </div>
    </section>

@endsection
