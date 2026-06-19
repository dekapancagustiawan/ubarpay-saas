<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login • UbarPay</title>

    <style>
        :root {
            --bg:#0f1724;
            --card:#0b1220;
            --muted:#9aa4b2;
            --accent:#2dd4bf;
            --accent-2:#06b6d4;
            --glass: rgba(255,255,255,0.04);
            --radius:16px;
            font-family: 'Inter', sans-serif;
        }

        body {
            margin:0;
            height:100vh;
            background: linear-gradient(180deg,#041026 0%, #071226 40%, #071827 100%);
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
            color:#e6eef6;
        }

        .login-card {
            width:100%;
            max-width:420px;
            background:linear-gradient(180deg,rgba(255,255,255,0.03),rgba(255,255,255,0.02));
            padding:32px;
            border-radius:var(--radius);
            box-shadow:0 8px 30px rgba(2,6,23,0.6);
            animation:fadeIn 0.8s ease forwards;
            opacity:0;
            transform: translateY(14px);
        }

        @keyframes fadeIn {
            to {opacity:1; transform:none;}
        }

        .logo-wrap {
            text-align:center;
        }

        .logo-wrap img {
            width:150px;
        }

        h2 {
            margin:0 0 4px;
            text-align:center;
            font-size:26px;
            font-weight:700;
        }

        .subtitle {
            text-align:center;
            color:var(--muted);
            margin-bottom:28px;
        }

        label {
            display:block;
            margin-bottom:6px;
            font-weight:600;
            font-size:14px;
        }

        input {
            width:100%;
            padding-top: 12px;
            padding-bottom: 12px;
            border-radius:10px;
            border:1px solid rgba(255,255,255,0.06);
            background:#0a111e;
            color:#e6eef6;
            font-size:15px;
            margin-bottom:18px;
        }

        input:focus {
            outline:none;
            border-color:var(--accent);
            box-shadow:0 0 0 2px rgba(45,212,191,0.2);
        }

        .btn {
            width:100%;
            padding:12px;
            background:linear-gradient(90deg,var(--accent),var(--accent-2));
            border:none;
            color:#042027;
            font-size:16px;
            font-weight:700;
            border-radius:10px;
            cursor:pointer;
            margin-top:6px;
        }

        .btn:hover {
            opacity:0.95;
        }

        .extra {
            margin-top:20px;
            text-align:center;
            font-size:14px;
            color:var(--muted);
        }

        .extra a {
            color:var(--accent);
            text-decoration:none;
        }

        .bottom-note {
            text-align:center;
            margin-top:26px;
            color:var(--muted);
            font-size:12px;
        }
        /* Scope to the login card to avoid affecting other inputs */
        .login-card input,
        .login-card .form-control {
            width: 100%;
            box-sizing: border-box; /* include padding in width calc */
            padding: 12px 48px 12px 14px; /* top right bottom left */
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.06);
            background: #0a111e;
            color: #e6eef6;
            font-size: 15px;
            margin-bottom: 18px;
        }

        /* Better placeholder styling (modern & cross-browser) */
        .login-card input::placeholder { color: var(--muted); opacity: 0.95; }    /* modern browsers */
        .login-card input::-webkit-input-placeholder { color: var(--muted); }     /* Chrome/Safari/Edge */
        .login-card input:-ms-input-placeholder { color: var(--muted); }         /* IE 10+ */

        .login-card .toggle-eye {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9aa4b2;
            border: none;
            background: transparent;
        }

    </style>
</head>

<body>

<div class="login-card">
    <div class="logo-wrap">
        <img src="/assets/img/brand/apotek-favicon.png" alt="UbarPay Logo">
    </div>

    <h2>Masuk ke UbarPay</h2>
    <div class="subtitle">Kelola apotek Anda dengan lebih mudah</div>

    @if ($errors->any())
      <div class="alert alert-danger">
          {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">

        <div>
            <label>Email</label>
            <input type="text" name="email" class="form-control" placeholder="admin@apotek.com" required autofocus>
        </div>

        <div style="position: relative;">
            <label>Password</label>
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="••••••••" required>

            <!-- ICON MATA -->
            <button type="button" class="toggle-eye" aria-label="Toggle password visibility" onclick="togglePassword()">
  <!-- svg icons here -->
   <!-- Eye Open -->
                <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>

                <!-- Eye Closed -->
                <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round" style="display:none;">
                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.06-5.94"/>
                    <path d="M1 1l22 22"/>
                </svg>

            </button>
        </div>

        <button class="btn">Masuk</button>
        
        <div style="text-align: center; margin: 16px 0; color: var(--muted); font-size: 14px;">
            Atau
        </div>
        
        <a href="{{ route('google.login') }}" class="btn" style="background: #fff; color: #000; text-align: center; display: block; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <img src="https://www.google.com/favicon.ico" alt="Google" style="width: 16px;">
            Continue with Google
        </a>
    </form>

    <div class="extra">
        Lupa password? <a href="#">Reset di sini</a>
    </div>

    <div class="bottom-note">
        © 2025 UbarPay • Aplikasi Apotek
    </div>
</div>

</body>
</html>

<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const pass = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    window.togglePassword = function () {
        if (pass.type === "password") {
            pass.type = "text";
            eyeOpen.style.display = "none";
            eyeClosed.style.display = "block";
        } else {
            pass.type = "password";
            eyeOpen.style.display = "block";
            eyeClosed.style.display = "none";
        }
    };

    // Recaptcha
    grecaptcha.ready(function() {
        grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'register'})
            .then(function(token) {
                document.getElementById('g-recaptcha-response').value = token;
            });
    });

});
</script>
