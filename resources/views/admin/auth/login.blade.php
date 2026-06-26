<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root{
            --ink:#0B1220;
            --panel:#121B2E;
            --panel-light:#16213A;
            --line:#23304A;
            --accent:#14B8A6;
            --accent-dim:rgba(20,184,166,.18);
            --amber:#F59E0B;
            --text:#E7ECF3;
            --muted:#8B96A8;
        }

        *{ box-sizing:border-box; }

        body{
            font-family:'Inter',sans-serif;
            background:var(--text);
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
        }

        .brand{
            position:relative;
            z-index:1;
            display:flex;
            align-items:center;
            gap:14px;
        }

        .brand-mark{
            width:42px;
            height:42px;
            border-radius:10px;
            background:var(--accent);
            color:var(--ink);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:20px;
            flex-shrink:0;
        }

        .brand-name{
            font-family:'Space Grotesk',sans-serif;
            font-weight:600;
            font-size:18px;
            letter-spacing:.01em;
        }

        .brand-sub{
            font-family:'JetBrains Mono',monospace;
            font-size:11px;
            color:var(--muted);
            letter-spacing:.08em;
            text-transform:uppercase;
        }

        .rail-headline{
            position:relative;
            z-index:1;
            margin-top:auto;
            padding-top:80px;
        }

        .rail-headline h1{
            font-family:'Space Grotesk',sans-serif;
            font-weight:600;
            font-size:clamp(28px,3.2vw,40px);
            line-height:1.15;
            margin-bottom:18px;
        }

        .rail-headline p{
            color:var(--muted);
            font-size:15px;
            max-width:380px;
            line-height:1.6;
        }

        /* status strip */
        .status-strip{
            position:relative;
            z-index:1;
            display:flex;
            gap:22px;
            margin-top:40px;
            padding-top:20px;
            border-top:1px solid var(--line);
        }

        .status-item{
            font-size:12px;
            color:var(--muted);
        }

        .status-item b{
            display:block;
            color:var(--text);
            font-family:'JetBrains Mono',monospace;
            font-size:13px;
            margin-bottom:2px;
        }

        .dot{
            display:inline-block;
            width:7px;
            height:7px;
            border-radius:50%;
            background:var(--accent);
            margin-right:6px;
            box-shadow:0 0 0 0 rgba(20,184,166,.6);
            animation:pulse 2.2s infinite;
        }

        @keyframes pulse{
            0%{ box-shadow:0 0 0 0 rgba(20,184,166,.5); }
            70%{ box-shadow:0 0 0 6px rgba(20,184,166,0); }
            100%{ box-shadow:0 0 0 0 rgba(20,184,166,0); }
        }
        .form-side{
            flex:1;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px 24px;
            background:var(--ink);
        }

        .login-card{
            width:100%;
            max-width:400px;
        }

        .back-link{
            display:inline-flex;
            align-items:center;
            gap:8px;
            font-size:13px;
            font-weight:500;
            color:var(--muted);
            text-decoration:none;
            margin-bottom:28px;
            transition:.2s ease;
        }

        .back-link i{
            font-size:14px;
        }

        .back-link:hover{
            color:var(--accent);
            gap:10px;
        }

        .eyebrow{
            font-family:'JetBrains Mono',monospace;
            font-size:11px;
            letter-spacing:.12em;
            text-transform:uppercase;
            color:var(--accent);
            margin-bottom:10px;
        }

        .login-card h2{
            font-family:'Space Grotesk',sans-serif;
            font-weight:600;
            font-size:26px;
            margin-bottom:6px;
        }

        .login-card .lede{
            color:var(--muted);
            font-size:14px;
            margin-bottom:30px;
        }

        .form-label{
            font-size:13px;
            font-weight:500;
            color:var(--muted);
            margin-bottom:6px;
        }

        .input-group-text{
            background:var(--panel-light);
            border:1px solid var(--line);
            border-right:none;
            border-radius:10px 0 0 10px;
            color:var(--muted);
        }

        .form-control{
            height:50px;
            background:var(--panel-light);
            border:1px solid var(--line);
            border-left:none;
            border-radius:0 10px 10px 0;
            color:var(--text);
        }

        .form-control::placeholder{
            color:#5C6783;
        }

        .form-control:focus{
            background:var(--panel-light);
            color:var(--text);
            border-color:var(--accent);
            box-shadow:0 0 0 3px var(--accent-dim);
        }

        .form-check-input{
            background-color:var(--panel-light);
            border:1px solid var(--line);
        }

        .form-check-input:checked{
            background-color:var(--accent);
            border-color:var(--accent);
        }

        .form-check-label, .forgot-link{
            font-size:13px;
            color:var(--muted);
        }

        .forgot-link{
            text-decoration:none;
            color:var(--accent);
        }

        .forgot-link:hover{
            color:#5EEAD4;
        }

        .btn-login{
            background:var(--accent);
            color:var(--ink);
            height:50px;
            border-radius:10px;
            font-weight:600;
            border:none;
            transition:.2s ease;
            font-family:'Space Grotesk',sans-serif;
            letter-spacing:.01em;
        }

        .btn-login:hover{
            background:#0FA396;
            color:var(--ink);
            transform:translateY(-1px);
        }

        .alert-danger{
            background:rgba(245,158,11,.1);
            border:1px solid rgba(245,158,11,.35);
            color:#FCD34D;
            font-size:13px;
            border-radius:10px;
        }

        hr{
            border-color:var(--line);
            opacity:1;
            margin:30px 0 18px;
        }

        .footer{
            font-size:12px;
            color:var(--muted);
            text-align:center;
        }

        @media (max-width: 991px){
            .rail{ display:none; }
        }
    </style>

</head>

<body>

<div class="shell">


    <div class="form-side">

        <div class="login-card">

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

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
