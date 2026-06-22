<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body { align-items: center; background: #f5f7fb; color: #172033; display: flex; font-family: Arial, Helvetica, sans-serif; justify-content: center; margin: 0; min-height: 100vh; padding: 20px; }
        .login { background: #ffffff; border: 1px solid #d8dee8; border-radius: 8px; max-width: 420px; padding: 28px; width: 100%; }
        h1 { margin: 0 0 18px; }
        form { display: grid; gap: 15px; }
        label { display: grid; gap: 7px; font-weight: 700; }
        input { border: 1px solid #d8dee8; border-radius: 8px; font: inherit; min-height: 42px; padding: 10px 12px; width: 100%; }
        .check { align-items: center; display: flex; gap: 9px; font-weight: 700; }
        .check input { min-height: auto; width: auto; }
        button { background: #0f766e; border: 0; border-radius: 8px; color: #ffffff; cursor: pointer; font: inherit; font-weight: 700; min-height: 42px; padding: 10px 14px; }
        .error { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; color: #991b1b; margin-bottom: 16px; padding: 12px; }
    </style>
</head>
<body>
    <section class="login">
        <h1>Admin Login</h1>
        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email', 'admin@gmail.com') }}" required autofocus>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <label class="check">
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>
            <button type="submit">Login</button>
        </form>
    </section>
</body>
</html>
