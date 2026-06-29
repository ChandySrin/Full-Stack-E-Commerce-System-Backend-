@csrf

<div class="form-group">
    <label>Name</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" placeholder="Full name" required>
</div>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" placeholder="name@example.com" required>
</div>

<div class="form-group">
    <label>Role</label>
    <select name="role" required>
        <option value="customer" @selected(old('role', $user->role ?? 'customer') === 'customer')>Customer</option>
        <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin</option>
    </select>
</div>

<div class="form-row">
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="{{ isset($user) ? 'Leave blank to keep current' : '' }}" @if (! isset($user)) required @endif>
    </div>
    <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" @if (! isset($user)) required @endif>
    </div>
</div>

<div class="form-actions">
    <button class="btn primary" type="submit">
        <i class="bi bi-check-lg"></i>
        Save User
    </button>
    <a class="btn secondary" href="{{ route('admin.users.index') }}">Cancel</a>
</div>
