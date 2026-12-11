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
        html, body { min-height: 100%; min-height: 100dvh; background: #0c1016; }
        body {
            font-family: Cairo, Tahoma, sans-serif;
            color: var(--text);
            -webkit-text-size-adjust: 100%;
        }

        .app-login {
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(1100px 460px at 85% -8%, rgba(212,168,86,.16), transparent 58%),
                radial-gradient(800px 380px at 0% 110%, rgba(59,90,140,.18), transparent 52%),
                linear-gradient(180deg, #10151c 0%, #0c1016 48%, #090c10 100%);
            padding: max(10px, var(--safe-t)) 16px max(14px, calc(var(--safe-b) + 12px));
        }

        .mail-sky {
            position: absolute; inset: 0; z-index: 0;
            overflow: hidden; pointer-events: none;
        }
        .mail-item {
            position: absolute; display: grid; place-items: center;
            color: var(--gold-light); opacity: .38;
            animation: mailDrift linear infinite;
        }
        .mail-item.letter {
            background: linear-gradient(180deg, #fff8e8, #f0d39a);
            border-radius: 3px 8px 3px 3px; opacity: .48;
        }
        .mail-item.letter::after {
            content: ""; position: absolute; top: 30%; right: 18%; left: 18%; height: 2px;
            background: rgba(106,75,22,.25);
            box-shadow: 0 5px 0 rgba(106,75,22,.14);
        }
        .m1 { top: 10%; right: 6%; font-size: 22px; animation-duration: 22s; }
        .m2 { top: 24%; left: 5%; font-size: 16px; animation-duration: 26s; animation-delay: -7s; }
        .m3 { top: 68%; right: 7%; width: 26px; height: 34px; animation-duration: 18s; animation-delay: -4s; }
        .m4 { bottom: 12%; left: 8%; font-size: 20px; animation-duration: 24s; animation-delay: -11s; }
        .m5 { top: 42%; right: 10%; font-size: 15px; animation-duration: 16s; animation-delay: -9s; }
        .m6 { top: 8%; left: 22%; font-size: 14px; animation-duration: 20s; animation-delay: -2s; }
        @keyframes mailDrift {
            0%, 100% { transform: translate3d(0,0,0) rotate(-6deg); }
            50% { transform: translate3d(10px,-36px,0) rotate(7deg); }
        }

        .login-top {
            display: flex; justify-content: space-between; align-items: center;
            position: relative; z-index: 2; padding: 2px 2px 8px;
        }
        .login-chip {
            font-size: 11px; font-weight: 800; letter-spacing: .12em;
            color: var(--gold-light); background: rgba(212,168,86,.1);
            border: 1px solid var(--line); border-radius: 999px; padding: 6px 11px;
        }

        .login-stage {
            flex: 1; display: flex; flex-direction: column; justify-content: center;
            width: 100%; max-width: 420px; margin: 0 auto; position: relative; z-index: 2;
        }

        .brand { text-align: center; margin-bottom: 18px; }
        .brand-logo {
            width: 108px; height: 108px; margin: 0 auto 14px; border-radius: 28px;
            overflow: hidden; display: grid; place-items: center;
            box-shadow: 0 16px 36px rgba(0,0,0,.35), 0 0 0 5px rgba(212,168,86,.08);
        }
        .brand-logo img { width: 100%; height: 100%; object-fit: contain; }
        .brand h1 {
            font-size: clamp(1.15rem, 5vw, 1.55rem); font-weight: 900; line-height: 1.35;
            background: linear-gradient(180deg, #fff4d6, #d4a856);
            -webkit-background-clip: text; background-clip: text;
            color: transparent; -webkit-text-fill-color: transparent;
        }
        .brand p { margin-top: 6px; color: var(--muted); font-size: .92rem; font-weight: 700; }
        .brand small { display: block; margin-top: 3px; color: #6f7a88; font-size: .76rem; }

        .login-sheet {
            background: rgba(18,22,27,.78);
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 20px 16px 16px;
            backdrop-filter: blur(16px);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.07), 0 22px 48px rgba(0,0,0,.32);
        }

        .login-alert {
            display: flex; gap: 10px; align-items: flex-start;
            padding: 11px 12px; margin-bottom: 14px; border-radius: 14px;
            background: rgba(255,139,130,.1); border: 1px solid rgba(255,139,130,.28);
            color: var(--danger); font-size: .86rem; line-height: 1.55;
        }
        .field { margin-bottom: 13px; }
        .field label { display: block; margin-bottom: 7px; font-size: .84rem; font-weight: 700; color: #d7dde5; }
        .control { position: relative; }
        .control .lead, .control .toggle {
            position: absolute; top: 50%; transform: translateY(-50%);
            width: 44px; height: 44px; display: grid; place-items: center;
            color: var(--gold); background: none; border: 0;
        }
        .control .lead { right: 2px; pointer-events: none; }
        .control .toggle { left: 2px; color: var(--muted); cursor: pointer; }
        .control input {
            width: 100%; height: 52px; padding: 0 46px; border-radius: 16px;
            border: 1px solid rgba(255,255,255,.1); background: rgba(255,255,255,.05);
            color: var(--text); font: inherit; font-size: 16px; text-align: center;
        }
        .control input[name="login"], .control input[name="password"] { direction: ltr; unicode-bidi: plaintext; }
        .control input:focus {
            outline: none; border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(212,168,86,.22); background: rgba(255,255,255,.08);
        }
        .control input.invalid { border-color: var(--danger); }
        .control input:-webkit-autofill {
            -webkit-text-fill-color: var(--text);
            -webkit-box-shadow: 0 0 0 40px #1b2129 inset;
            caret-color: var(--text);
        }
        .field-error { margin-top: 6px; color: var(--danger); font-size: .78rem; }
        .remember { display: flex; align-items: center; gap: 10px; min-height: 42px; margin: 2px 0 14px; }
        .remember input { width: 18px; height: 18px; accent-color: var(--gold); }
        .remember label { font-size: .9rem; font-weight: 700; color: #d7dde5; }
        .login-btn {
            width: 100%; height: 52px; border: 0; border-radius: 16px;
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            font: inherit; font-size: 1.02rem; font-weight: 800; color: #1a1407; cursor: pointer;
            background: linear-gradient(180deg, var(--gold-light), var(--gold) 46%, var(--gold-deep));
            box-shadow: 0 14px 28px -12px rgba(212,168,86,.65);
        }
        .login-btn:active { transform: translateY(1px); }
        .login-btn[disabled] { opacity: .7; cursor: progress; }
        .spinner {
            display: none; width: 18px; height: 18px; border-radius: 50%;
            border: 2px solid rgba(26,20,7,.28); border-top-color: #1a1407;
            animation: spin .7s linear infinite;
        }
        .login-btn.loading .spinner { display: inline-block; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .login-foot { margin-top: 16px; text-align: center; color: #6f7a88; font-size: 12px; }

        /* تابلت */
        @media (min-width: 600px) and (max-width: 1023.98px) {
            .app-login { padding: 28px 28px 24px; }
            .login-stage { max-width: 460px; }
            .brand-logo { width: 120px; height: 120px; }
            .login-sheet { padding: 26px 24px 20px; }
            .m1, .m4 { font-size: 28px; }
            .m3 { width: 34px; height: 44px; }
        }

        /* شاشات كبيرة: نفس الفكرة، مساحة أرحب */
        @media (min-width: 1024px) {
            .app-login {
                align-items: center;
                justify-content: center;
                padding: 40px;
            }
            .login-top {
                position: absolute; top: 28px; right: 36px; left: 36px;
            }
            .login-stage { flex: none; max-width: 440px; }
            .brand-logo { width: 118px; height: 118px; border-radius: 30px; }
            .login-sheet { padding: 28px 26px 22px; }
            .control input, .login-btn { height: 54px; }
            .m1 { font-size: 32px; } .m3 { width: 40px; height: 52px; } .m4 { font-size: 28px; }
        }

        @media (max-height: 700px) and (max-width: 767.98px) {
            .brand-logo { width: 84px; height: 84px; border-radius: 22px; margin-bottom: 8px; }
            .brand { margin-bottom: 10px; }
            .brand small { display: none; }
            .login-sheet { padding: 14px 14px 12px; }
            .control input, .login-btn { height: 48px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; }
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
            <span class="mail-item m6"><i class="fas fa-inbox"></i></span>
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
