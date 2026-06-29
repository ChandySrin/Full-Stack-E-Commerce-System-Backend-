<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root{
            --bg:#F4F6FB;          /* page background, matches dashboard */
            --card:#FFFFFF;        /* white cards */
            --line:#E7EAF3;        /* subtle border */
            --primary:#3B5BFF;     /* sidebar active blue */
            --primary-dim:rgba(59,91,255,.10);
            --primary-hover:#2F49D6;
            --ink:#15192B;         /* main heading/text color */
            --muted:#6B7280;       /* secondary text */
            --amber:#F59E0B;
        }

        *{ box-sizing:border-box; }

        body{
            font-family:'Inter',sans-serif;
            background:var(--bg);
            color:var(--ink);
            min-height:100vh;
        }

        .mono{
            font-family:'JetBrains Mono',monospace;
            letter-spacing:.02em;
        }

        .shell{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px 24px;
        }

        .login-card{
            width:100%;
            max-width:420px;
            background:var(--card);
            border:1px solid var(--line);
            border-radius:18px;
            padding:40px 36px;
            box-shadow:0 4px 24px rgba(21,25,43,.05);
        }

        .brand{
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:30px;
        }

        .brand-mark{
            width:42px;
            height:42px;
            border-radius:10px;
            background:var(--primary);
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:20px;
            flex-shrink:0;
        }

        .brand-name{
            font-weight:700;
            font-size:18px;
            color:var(--ink);
        }

        .brand-sub{
            font-family:'JetBrains Mono',monospace;
            font-size:11px;
            color:var(--muted);
            letter-spacing:.06em;
            text-transform:uppercase;
        }

        .eyebrow{
            font-family:'JetBrains Mono',monospace;
            font-size:11px;
            letter-spacing:.1em;
            text-transform:uppercase;
            color:var(--primary);
            margin-bottom:8px;
        }

        .login-card h2{
            font-weight:700;
            font-size:26px;
            margin-bottom:6px;
            color:var(--ink);
        }

        .login-card .lede{
            color:var(--muted);
            font-size:14px;
            margin-bottom:28px;
        }

        .form-label{
            font-size:13px;
            font-weight:600;
            color:var(--ink);
            margin-bottom:6px;
        }

        .input-group-text{
            background:var(--bg);
            border:1px solid var(--line);
            border-right:none;
            border-radius:10px 0 0 10px;
            color:var(--muted);
        }

        .form-control{
            height:50px;
            background:var(--bg);
            border:1px solid var(--line);
            border-left:none;
            border-radius:0 10px 10px 0;
            color:var(--ink);
        }

        .form-control::placeholder{
            color:#A3A9B8;
        }

        .form-control:focus{
            background:#fff;
            color:var(--ink);
            border-color:var(--primary);
            box-shadow:0 0 0 3px var(--primary-dim);
        }

        .form-check-input{
            background-color:var(--bg);
            border:1px solid var(--line);
        }

        .form-check-input:checked{
            background-color:var(--primary);
            border-color:var(--primary);
        }

        .form-check-label, .forgot-link{
            font-size:13px;
            color:var(--muted);
        }

        .forgot-link{
            text-decoration:none;
            color:var(--primary);
            font-weight:500;
        }

        .forgot-link:hover{
            color:var(--primary-hover);
        }

        .btn-login{
            background:var(--primary);
            color:#fff;
            height:50px;
            border-radius:10px;
            font-weight:600;
            border:none;
            transition:.2s ease;
            letter-spacing:.01em;
        }

        .btn-login:hover{
            background:var(--primary-hover);
            color:#fff;
            transform:translateY(-1px);
        }

        .alert-danger{
            background:rgba(245,158,11,.08);
            border:1px solid rgba(245,158,11,.3);
            color:#B45309;
            font-size:13px;
            border-radius:10px;
        }

        hr{
            border-color:var(--line);
            opacity:1;
            margin:28px 0 16px;
        }

        .footer{
            font-size:12px;
            color:var(--muted);
            text-align:center;
        }
    </style>

</head>

<body>

<div class="shell">

    <div class="login-card">

        <div class="brand">
            <div class="brand-mark">
                <i class="bi bi-grid-fill"></i>
            </div>
            <div>
                <div class="brand-name">Admin Panel</div>
                <div class="brand-sub">Administrator</div>
            </div>
        </div>

        <div class="eyebrow">Admin area</div>
        <h2>Welcome back</h2>
        <p class="lede">Enter your details to get to your dashboard.</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.store') }}" method="POST" autocomplete="off">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Email address
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="you@company.com"
                        value=""
                        required
                        autofocus
                        autocomplete="off">

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                        autocomplete="new-password">

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 mt-3">

                <div class="form-check">

                    <input class="form-check-input" type="checkbox" name="remember" id="remember">

                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>

                </div>

                <a href="#" class="forgot-link">
                    Forgot password?
                </a>

            </div>

            <button class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Sign in
            </button>

        </form>

        <hr>

        <div class="footer">
            © {{ date('Y') }} Admin Dashboard
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
