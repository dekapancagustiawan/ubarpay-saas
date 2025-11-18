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
                --accent:#2dd4bf; /* teal */
                --accent-2:#06b6d4; /* cyan */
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
                /* margin-bottom:24px; */
            }

            .logo-wrap img {
                width:150px;
                /* margin-bottom:10px; */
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
                padding:12px 14px;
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

            <label>Email / Username</label>
            <input type="text" name="email" placeholder="admin@apotek.com" required autofocus>

            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <button class="btn">Masuk</button>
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
grecaptcha.ready(function() {
    grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'register'}).then(function(token) {
        document.getElementById('g-recaptcha-response').value = token;
    });
});
</script>
