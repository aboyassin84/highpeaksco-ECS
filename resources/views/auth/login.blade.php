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
            --navy: #0a0e14;
            --gold: #d4a856;
            --gold-light: #f0d39a;
            --gold-deep: #b88a33;
            --text: #eef0f3;
            --muted: #8b97a6;
            --danger: #ff8b82;
            --safe-t: env(safe-area-inset-top, 0px);
            --safe-b: env(safe-area-inset-bottom, 0px);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { min-height: 100%; min-height: 100dvh; background: #070a0e; }
        body { font-family: Cairo, Tahoma, sans-serif; color: var(--text); -webkit-text-size-adjust: 100%; }

        .stage {
            min-height: 100dvh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: max(16px, var(--safe-t)) 16px max(16px, calc(var(--safe-b) + 16px));
            background:
                radial-gradient(900px 420px at 80% -10%, rgba(212,168,86,.14), transparent 50%),
                radial-gradient(700px 380px at 0% 110%, rgba(40,70,110,.2), transparent 46%),
                linear-gradient(180deg, #121821 0%, #0a0e14 55%, #070a0e 100%);
        }

        /* أرشيف وثائق يتحرك في العمق */
        .archive { position: absolute; inset: 0; pointer-events: none; z-index: 0; }
        .sheet {
            position: absolute;
            width: 118px; height: 150px;
            background: linear-gradient(180deg, rgba(255,248,232,.09), rgba(212,168,86,.05));
            border: 1px solid rgba(240,211,154,.16);
            border-radius: 4px 12px 4px 4px;
            box-shadow: 0 18px 40px rgba(0,0,0,.28);
            animation: drift 28s ease-in-out infinite;
        }
        .sheet::before, .sheet::after {
            content: ""; position: absolute; right: 14px; left: 14px; height: 2px;
            background: rgba(240,211,154,.18);
        }
        .sheet::before { top: 28%; }
        .sheet::after { top: 38%; box-shadow: 0 12px 0 rgba(240,211,154,.12), 0 24px 0 rgba(240,211,154,.08); }
        .sheet b {
            position: absolute; bottom: 12px; right: 10px; left: 10px;
            font-size: 9px; letter-spacing: .08em; color: rgba(240,211,154,.45);
            font-weight: 700; text-align: center;
        }
        .s1 { top: 8%; right: 6%; transform: rotate(-12deg); animation-duration: 26s; }
        .s2 { top: 18%; left: 5%; transform: rotate(9deg); animation-duration: 32s; animation-delay: -8s; width: 96px; height: 124px; }
        .s3 { bottom: 10%; right: 8%; transform: rotate(7deg); animation-duration: 24s; animation-delay: -4s; }
        .s4 { bottom: 16%; left: 7%; transform: rotate(-8deg); animation-duration: 30s; animation-delay: -12s; width: 88px; height: 112px; }
        .s5 { top: 42%; right: 3%; transform: rotate(14deg); animation-duration: 22s; animation-delay: -16s; width: 72px; height: 96px; opacity: .7; }
        @keyframes drift {
            0%,100% { translate: 0 0; }
            50% { translate: 12px -28px; }
        }

        /* الوثيقة الرسمية */
        .dossier {
            position: relative; z-index: 2; width: min(100%, 460px);
            background: linear-gradient(180deg, rgba(22,28,36,.92), rgba(14,18,24,.94));
            border: 1px solid rgba(212,168,86,.28);
            border-radius: 22px;
            box-shadow: 0 30px 70px rgba(0,0,0,.45), inset 0 1px 0 rgba(255,255,255,.06);
            overflow: hidden;
        }
        .dossier::before {
            content: ""; position: absolute; top: 0; right: 0; left: 0; height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), var(--gold-light), var(--gold), transparent);
        }

        .letterhead {
            display: flex; align-items: center; gap: 14px;
            padding: 22px 22px 16px;
            background: linear-gradient(180deg, rgba(212,168,86,.1), transparent);
            border-bottom: 1px solid rgba(212,168,86,.16);
        }
        .seal {
            position: relative; width: 72px; height: 72px; flex: 0 0 72px;
            border-radius: 50%;
            display: grid; place-items: center;
            background: #0e1218;
            border: 2px solid rgba(212,168,86,.55);
            box-shadow: 0 0 0 6px rgba(212,168,86,.08), 0 10px 24px rgba(0,0,0,.35);
            animation: sealPulse 5.5s ease-in-out infinite;
        }
        .seal img { width: 58px; height: 58px; object-fit: contain; border-radius: 50%; }
        @keyframes sealPulse {
            0%,100% { box-shadow: 0 0 0 6px rgba(212,168,86,.08), 0 10px 24px rgba(0,0,0,.35); }
            50% { box-shadow: 0 0 0 10px rgba(212,168,86,.16), 0 10px 24px rgba(0,0,0,.35); }
        }
        .letterhead h1 {
            font-size: clamp(1.05rem, 4.4vw, 1.32rem); font-weight: 900; line-height: 1.35;
            background: linear-gradient(180deg, #fff4d6, #d4a856);
            -webkit-background-clip: text; background-clip: text;
            color: transparent; -webkit-text-fill-color: transparent;
        }
        .letterhead p { margin-top: 2px; color: var(--muted); font-size: .78rem; font-weight: 700; }
        .letterhead small { display: block; margin-top: 3px; color: #6d7886; font-size: .7rem; letter-spacing: .04em; }

        .ref-row {
            display: flex; justify-content: space-between; gap: 8px;
            padding: 10px 22px; color: #c9b27a; font-size: 11px; font-weight: 800;
            letter-spacing: .08em;
            background: rgba(0,0,0,.18);
        }

        .body { padding: 18px 22px 22px; }
        .kicker {
            font-size: .78rem; color: var(--muted); font-weight: 700; margin-bottom: 16px; line-height: 1.7;
        }

        .login-alert {
            display: flex; gap: 10px; padding: 10px 12px; margin-bottom: 14px; border-radius: 12px;
            background: rgba(255,139,130,.1); border: 1px solid rgba(255,139,130,.28);
            color: var(--danger); font-size: .86rem;
        }
        .field { margin-bottom: 13px; }
        .field label { display: block; margin-bottom: 6px; font-size: .82rem; font-weight: 800; color: #d7dde5; }
        .control { position: relative; }
        .control .lead, .control .toggle {
            position: absolute; top: 50%; transform: translateY(-50%);
            width: 44px; height: 44px; display: grid; place-items: center;
            color: var(--gold); background: none; border: 0;
        }
        .control .lead { right: 2px; pointer-events: none; }
        .control .toggle { left: 2px; color: var(--muted); cursor: pointer; }
        .control input {
            width: 100%; height: 52px; padding: 0 46px; border-radius: 14px;
            border: 1px solid rgba(255,255,255,.1); background: rgba(255,255,255,.045);
            color: var(--text); font: inherit; font-size: 16px; text-align: center;
        }
        .control input[name="login"], .control input[name="password"] { direction: ltr; unicode-bidi: plaintext; }
        .control input:focus {
            outline: none; border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(212,168,86,.2);
        }
        .control input.invalid { border-color: var(--danger); }
        .control input:-webkit-autofill {
            -webkit-text-fill-color: var(--text);
            -webkit-box-shadow: 0 0 0 40px #161c24 inset;
        }
        .field-error { margin-top: 6px; color: var(--danger); font-size: .78rem; }
        .remember { display: flex; align-items: center; gap: 10px; min-height: 40px; margin: 2px 0 14px; }
        .remember input { width: 18px; height: 18px; accent-color: var(--gold); }
        .remember label { font-size: .88rem; font-weight: 700; color: #d7dde5; }
        .login-btn {
            width: 100%; height: 52px; border: 0; border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            font: inherit; font-size: 1rem; font-weight: 800; color: #1a1407; cursor: pointer;
            background: linear-gradient(180deg, var(--gold-light), var(--gold) 48%, var(--gold-deep));
            box-shadow: 0 14px 28px -12px rgba(212,168,86,.7);
        }
        .login-btn[disabled] { opacity: .7; cursor: progress; }
        .spinner {
            display: none; width: 18px; height: 18px; border-radius: 50%;
            border: 2px solid rgba(26,20,7,.28); border-top-color: #1a1407;
            animation: spin .7s linear infinite;
        }
        .login-btn.loading .spinner { display: inline-block; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .foot { margin-top: 14px; text-align: center; color: #6f7a88; font-size: 11px; }

        @media (min-width: 768px) {
            .dossier { width: 500px; border-radius: 26px; }
            .letterhead { padding: 26px 28px 18px; gap: 16px; }
            .seal { width: 84px; height: 84px; flex-basis: 84px; }
            .seal img { width: 68px; height: 68px; }
            .body { padding: 22px 28px 26px; }
            .sheet { opacity: 1; }
            .s1, .s3 { width: 140px; height: 178px; }
        }
        @media (min-width: 1100px) {
            .s5 { display: block; }
            .stage { padding: 40px; }
        }
        @media (max-width: 599.98px) {
            .s5, .s2 { display: none; }
            .archive { opacity: .55; }
            .letterhead { padding: 18px 16px 14px; }
            .body { padding: 16px; }
            .ref-row { padding: 8px 16px; }
        }
        @media (max-height: 700px) and (max-width: 767.98px) {
            .seal { width: 58px; height: 58px; flex-basis: 58px; }
            .seal img { width: 46px; height: 46px; }
            .kicker { display: none; }
            .control input, .login-btn { height: 48px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; }
        }
    </style>
</head>
<body>
    @include('partials.pwa-splash')

    <div class="stage">
        <div class="archive" aria-hidden="true">
            <span class="sheet s1"><b>S-GEN-2026</b></span>
            <span class="sheet s2"><b>وارد</b></span>
            <span class="sheet s3"><b>صادر</b></span>
            <span class="sheet s4"><b>مذكرة</b></span>
            <span class="sheet s5"><b>CC</b></span>
        </div>

        <main class="dossier">
            <header class="letterhead">
                <div class="seal">
                    <img src="{{ asset('img/logoo.png') }}?v=hp2" alt="{{ config('app.company_name') }}">
                </div>
                <div>
                    <h1>{{ config('app.company_name') }}</h1>
                    <p>{{ config('app.company_name_en') }}</p>
                    <small>الإدارة العامة للمراسلات والأرشفة الإلكترونية</small>
                </div>
            </header>

            <div class="ref-row">
                <span>ECS · دخول مؤمّن</span>
                <span>{{ now()->format('Y/m/d') }}</span>
            </div>

            <div class="body">
                <p class="kicker">للوصول إلى الأرشيف والمراسلات الرسمية، أكّد هويتك أدناه. هذه الجلسة محمية بصلاحياتك المعتمدة.</p>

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
                        <span id="btnText">فتح الأرشيف</span>
                    </button>
                </form>
                <div class="foot">جميع الحقوق محفوظة &copy; {{ date('Y') }} {{ config('app.company_name') }}</div>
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
                btnText.textContent = 'جارٍ التحقق…';
            });
        })();
    </script>
</body>
</html>
