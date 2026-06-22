@csrf
<label>Name
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
</label>
<label>Email
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
</label>
<label>Role
    <select name="role" required>
        <option value="customer" @selected(old('role', $user->role ?? 'customer') === 'customer')>Customer</option>
        <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin</option>
    </select>
</label>
<label>Password
    <input type="password" name="password" @if (! isset($user)) required @endif>
</label>
<label>Confirm Password
    <input type="password" name="password_confirmation" @if (! isset($user)) required @endif>
</label>
<div class="actions">
    <button class="btn primary" type="submit">Save User</button>
    <a class="btn secondary" href="{{ route('admin.users.index') }}">Cancel</a>
</div>
