<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    @include('partials.pwa-head')
    <title>تسجيل الدخول — {{ config('app.company_name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --navy: #0c1016;
            --navy-2: #151b24;
            --navy-3: #1c2430;
            --gold: #d4a856;
            --gold-light: #f0d39a;
            --gold-deep: #b88a33;
            --text: #eef0f3;
            --muted: #93a0b0;
            --line: rgba(240, 211, 154, .22);
            --danger: #ff8b82;
            --safe-t: env(safe-area-inset-top, 0px);
            --safe-b: env(safe-area-inset-bottom, 0px);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            min-height: 100%;
            min-height: 100dvh;
            background: var(--navy);
        }

        body {
            font-family: Cairo, Tahoma, sans-serif;
            color: var(--text);
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        .app-login {
            min-height: 100dvh;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(1200px 480px at 100% -10%, rgba(212, 168, 86, .18), transparent 55%),
                radial-gradient(900px 420px at 0% 100%, rgba(59, 90, 140, .22), transparent 50%),
                linear-gradient(180deg, #10151c 0%, #0c1016 45%, #0a0d12 100%);
            padding:
                max(12px, var(--safe-t))
                18px
                max(16px, calc(var(--safe-b) + 12px));
        }

        .app-login::before {
            content: "";
            position: absolute;
            inset: auto -20% -18% auto;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212,168,86,.12), transparent 70%);
            pointer-events: none;
        }

        .mail-sky {
            position: absolute;
            inset: 0;
            z-index: 1;
            overflow: hidden;
            pointer-events: none;
        }

        .mail-item {
            position: absolute;
            display: grid;
            place-items: center;
            color: var(--gold-light);
            opacity: .55;
            filter: drop-shadow(0 8px 16px rgba(0,0,0,.35));
            animation: mailDrift linear infinite;
        }

        .mail-item i { font-size: inherit; }

        .mail-item.letter {
            background: linear-gradient(180deg, #fff8e8, #f0d39a);
            color: #6a4b16;
            border-radius: 4px 10px 4px 4px;
            box-shadow: 0 10px 22px rgba(0,0,0,.28);
            opacity: .72;
        }

        .mail-item.letter::after {
            content: "";
            position: absolute;
            top: 28%;
            right: 18%;
            left: 18%;
            height: 2px;
            background: rgba(106, 75, 22, .28);
            box-shadow: 0 6px 0 rgba(106, 75, 22, .18), 0 12px 0 rgba(106, 75, 22, .12);
        }

        .m1 { top: 12%; right: 8%; font-size: 28px; animation-duration: 18s; animation-delay: -2s; }
        .m2 { top: 22%; left: 6%; font-size: 22px; animation-duration: 22s; animation-delay: -8s; }
        .m3 { top: 58%; right: 4%; width: 34px; height: 44px; animation-duration: 16s; animation-delay: -4s; }
        .m4 { top: 70%; left: 10%; font-size: 26px; animation-duration: 20s; animation-delay: -12s; }
        .m5 { top: 38%; right: 14%; font-size: 18px; animation-duration: 14s; animation-delay: -6s; }
        .m6 { bottom: 12%; right: 18%; width: 28px; height: 36px; animation-duration: 24s; animation-delay: -10s; }
        .m7 { top: 8%; left: 22%; font-size: 20px; animation-duration: 19s; animation-delay: -1s; }
        .m8 { bottom: 18%; left: 6%; font-size: 24px; animation-duration: 21s; animation-delay: -15s; }

        @keyframes mailDrift {
            0%   { transform: translate3d(0, 0, 0) rotate(-8deg); }
            25%  { transform: translate3d(-18px, -28px, 0) rotate(6deg); }
            50%  { transform: translate3d(12px, -52px, 0) rotate(-4deg); }
            75%  { transform: translate3d(-10px, -24px, 0) rotate(10deg); }
            100% { transform: translate3d(0, 0, 0) rotate(-8deg); }
        }

        .login-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 2px 8px;
            position: relative;
            z-index: 2;
        }

        .login-chip {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .14em;
            color: var(--gold-light);
            background: rgba(212, 168, 86, .1);
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 6px 12px;
        }

        .login-stage {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            max-width: 440px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .brand {
            text-align: center;
            margin-bottom: 22px;
        }

        .brand-logo {
            width: 132px;
            height: 132px;
            margin: 0 auto 16px;
            border-radius: 32px;
            overflow: hidden;
            background: transparent;
            box-shadow:
                0 18px 40px rgba(0, 0, 0, .35),
                0 0 0 6px rgba(212, 168, 86, .08);
            display: grid;
            place-items: center;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand h1 {
            font-size: clamp(1.2rem, 5.6vw, 1.7rem);
            font-weight: 900;
            line-height: 1.35;
            background: linear-gradient(180deg, #fff4d6, #d4a856);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;
        }

        .brand p {
            margin-top: 6px;
            color: var(--muted);
            font-size: .95rem;
            font-weight: 700;
        }

        .brand small {
            display: block;
            margin-top: 4px;
            color: #6f7a88;
            font-size: .78rem;
        }

        .login-sheet {
            background: rgba(18, 22, 27, .78);
            border: 1px solid var(--line);
            border-radius: 28px;
            padding: 22px 18px 18px;
            backdrop-filter: blur(18px);
            box-shadow:
                inset 0 1px 0 rgba(255,255,255,.08),
                0 24px 50px rgba(0,0,0,.35);
        }

        .login-alert {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 12px 14px;
            margin-bottom: 16px;
            border-radius: 14px;
            background: rgba(255, 139, 130, .1);
            border: 1px solid rgba(255, 139, 130, .28);
            color: var(--danger);
            font-size: .88rem;
            line-height: 1.55;
        }

        .field { margin-bottom: 14px; }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-size: .86rem;
            font-weight: 700;
            color: #d7dde5;
        }

        .control { position: relative; }

        .control .lead,
        .control .toggle {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            color: var(--gold);
            background: none;
            border: 0;
        }

        .control .lead { right: 2px; pointer-events: none; }
        .control .toggle { left: 2px; color: var(--muted); cursor: pointer; }

        .control input {
            width: 100%;
            height: 54px;
            padding: 0 48px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,.1);
            background: rgba(255,255,255,.05);
            color: var(--text);
            font: inherit;
            font-size: 16px;
            text-align: center;
            appearance: none;
            -webkit-appearance: none;
        }

        .control input[name="login"],
        .control input[name="password"] {
            direction: ltr;
            unicode-bidi: plaintext;
        }

        .control input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(212, 168, 86, .22);
            background: rgba(255,255,255,.08);
        }

        .control input.invalid { border-color: var(--danger); }

        .control input:-webkit-autofill {
            -webkit-text-fill-color: var(--text);
            -webkit-box-shadow: 0 0 0 40px #1b2129 inset;
            caret-color: var(--text);
        }

        .field-error { margin-top: 6px; color: var(--danger); font-size: .78rem; }

        .remember {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            margin: 4px 0 16px;
        }

        .remember input {
            width: 20px;
            height: 20px;
            accent-color: var(--gold);
        }

        .remember label {
            font-size: .92rem;
            font-weight: 700;
            color: #d7dde5;
        }

        .login-btn {
            width: 100%;
            height: 56px;
            border: 0;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font: inherit;
            font-size: 1.05rem;
            font-weight: 800;
            color: #1a1407;
            cursor: pointer;
            background: linear-gradient(180deg, var(--gold-light), var(--gold) 46%, var(--gold-deep));
            box-shadow: 0 14px 28px -12px rgba(212, 168, 86, .7);
        }

        .login-btn:active { transform: translateY(1px); }
        .login-btn[disabled] { opacity: .7; cursor: progress; }

        .spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(26, 20, 7, .28);
            border-top-color: #1a1407;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        .login-btn.loading .spinner { display: inline-block; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .login-foot {
            margin-top: 18px;
            text-align: center;
            color: #6f7a88;
            font-size: 12px;
            line-height: 1.5;
        }

        @media (min-width: 768px) {
            .app-login {
                align-items: center;
                justify-content: center;
                padding: 40px 24px;
            }
            .login-top { display: none; }
            .m3, .m6 { width: 42px; height: 54px; }
            .m1, .m4 { font-size: 34px; }
            .login-stage { flex: none; }
            .login-sheet { padding: 28px 26px 22px; }
            .brand-logo { width: 108px; height: 108px; }
        }

        @media (max-height: 700px) and (max-width: 767.98px) {
            .brand-logo { width: 92px; height: 92px; border-radius: 24px; margin-bottom: 10px; }
            .brand { margin-bottom: 12px; }
            .brand small { display: none; }
            .login-sheet { padding: 16px 14px 14px; }
            .control input, .login-btn { height: 50px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body>
    @include('partials.pwa-splash')

    <div class="app-login">
        <div class="mail-sky" aria-hidden="true">
            <span class="mail-item m1"><i class="fas fa-envelope-open-text"></i></span>
            <span class="mail-item m2"><i class="fas fa-paper-plane"></i></span>
            <span class="mail-item letter m3"></span>
            <span class="mail-item m4"><i class="fas fa-envelope"></i></span>
            <span class="mail-item m5"><i class="fas fa-file-alt"></i></span>
            <span class="mail-item letter m6"></span>
            <span class="mail-item m7"><i class="fas fa-inbox"></i></span>
            <span class="mail-item m8"><i class="fas fa-stamp"></i></span>
        </div>
        <div class="login-top">
            <span class="login-chip">ECS</span>
            <span class="login-chip">دخول آمن</span>
        </div>

        <main class="login-stage">
            <div class="brand">
                <div class="brand-logo">
                        <img src="{{ asset('img/logoo.png') }}?v=hp2" alt="{{ config('app.company_name') }}">
                </div>
                <h1>{{ config('app.company_name') }}</h1>
                <p>منظومة المراسلات الإلكترونية</p>
                @if(config('app.company_name_en'))
                    <small>{{ config('app.company_name_en') }}</small>
                @endif
            </div>

            <div class="login-sheet">
                @if (session('error') || $errors->any())
                    <div class="login-alert" role="alert">
                        <i class="fas fa-circle-exclamation"></i>
                        <div>{{ session('error') ?? $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                    @csrf

                    <div class="field">
                        <label for="login">البريد أو اسم المستخدم</label>
                        <div class="control">
                            <span class="lead"><i class="fas fa-user"></i></span>
                            <input id="login" type="text" name="login" value="{{ old('login') }}"
                                   required autofocus autocomplete="username" inputmode="email" enterkeyhint="next"
                                   class="@error('login') invalid @enderror"
                                   placeholder="name@company.com">
                        </div>
                        @error('login') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="password">كلمة المرور</label>
                        <div class="control">
                            <span class="lead"><i class="fas fa-lock"></i></span>
                            <input id="password" type="password" name="password" required
                                   autocomplete="current-password" enterkeyhint="go"
                                   class="@error('password') invalid @enderror"
                                   placeholder="••••••••">
                            <button type="button" class="toggle" id="passwordToggle" aria-label="إظهار كلمة المرور">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="remember">
                        <input id="remember_me" type="checkbox" name="remember" value="1">
                        <label for="remember_me">تذكرني على هذا الجهاز</label>
                    </div>

                    <button type="submit" class="login-btn" id="submitBtn">
                        <span class="spinner" aria-hidden="true"></span>
                        <span id="btnText">دخول المنظومة</span>
                    </button>
                </form>
            </div>

            <div class="login-foot">
                جميع الحقوق محفوظة &copy; {{ date('Y') }} {{ config('app.company_name') }}
            </div>
        </main>
    </div>

    <script>
        (function () {
            var pwd = document.getElementById('password');
            var toggle = document.getElementById('passwordToggle');
            var form = document.getElementById('loginForm');
            var btn = document.getElementById('submitBtn');
            var btnText = document.getElementById('btnText');

            toggle.addEventListener('click', function () {
                var show = pwd.type === 'password';
                pwd.type = show ? 'text' : 'password';
                toggle.querySelector('i').className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
                toggle.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
            });

            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.classList.add('loading');
                btnText.textContent = 'جارٍ الدخول…';
            });
        })();
    </script>
</body>
</html>
