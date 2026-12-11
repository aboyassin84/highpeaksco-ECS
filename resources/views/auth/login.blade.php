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

        .archive {
            position: absolute; inset: 0; pointer-events: none; z-index: 0;
            perspective: 900px;
            mask-image: radial-gradient(ellipse at center, transparent 18%, #000 58%);
        }
        .sheet {
            position: absolute;
            width: 110px; height: 142px;
            background:
                linear-gradient(180deg, rgba(255,248,232,.14), rgba(18,24,32,.35)),
                repeating-linear-gradient(180deg, transparent 0 18px, rgba(240,211,154,.07) 18px 19px);
            border: 1px solid rgba(240,211,154,.2);
            border-radius: 3px 14px 3px 3px;
            box-shadow: 0 20px 40px rgba(0,0,0,.32), inset 0 0 0 1px rgba(255,255,255,.04);
            transform-style: preserve-3d;
            will-change: transform, opacity;
        }
        .sheet::before {
            content: ""; position: absolute; top: 12px; right: 12px; width: 28px; height: 28px;
            border: 1.5px solid rgba(212,168,86,.35); border-radius: 50%;
        }
        .sheet::after {
            content: ""; position: absolute; right: 14px; left: 14px; top: 48px; height: 2px;
            background: rgba(240,211,154,.2);
            box-shadow: 0 10px 0 rgba(240,211,154,.12), 0 20px 0 rgba(240,211,154,.1), 0 30px 0 rgba(240,211,154,.08);
        }
        .sheet b {
            position: absolute; bottom: 12px; right: 10px; left: 10px;
            font-size: 9px; letter-spacing: .1em; color: rgba(240,211,154,.5);
            font-weight: 800; text-align: center;
        }
        .far { filter: blur(.4px); opacity: .38; }
        .mid { opacity: .55; }
        .near { opacity: .72; }

        .s1 { top: 6%; right: -4%; animation: flyRtl 34s linear infinite; }
        .s2 { top: 22%; left: -8%; width: 92px; height: 118px; animation: flyLtr 38s linear infinite; animation-delay: -12s; }
        .s3 { bottom: 8%; right: -6%; animation: flyRtl 30s linear infinite; animation-delay: -8s; }
        .s4 { bottom: 18%; left: -5%; width: 84px; height: 108px; animation: flyLtr 36s linear infinite; animation-delay: -20s; }
        .s5 { top: 40%; right: -10%; width: 70px; height: 92px; animation: flyRtl 28s linear infinite; animation-delay: -16s; }
        .s6 { top: 12%; left: 18%; width: 64px; height: 84px; animation: riseAway 22s ease-in-out infinite; animation-delay: -6s; }
        .s7 { bottom: 12%; right: 16%; width: 76px; height: 98px; animation: riseAway 26s ease-in-out infinite; animation-delay: -14s; }

        @keyframes flyRtl {
            0%   { transform: translate3d(18vw, 8px, -80px) rotate(-14deg); opacity: 0; }
            12%  { opacity: .55; }
            88%  { opacity: .55; }
            100% { transform: translate3d(-92vw, -40px, 40px) rotate(10deg); opacity: 0; }
        }
        @keyframes flyLtr {
            0%   { transform: translate3d(-16vw, 0, -60px) rotate(11deg); opacity: 0; }
            14%  { opacity: .5; }
            86%  { opacity: .5; }
            100% { transform: translate3d(90vw, -28px, 20px) rotate(-8deg); opacity: 0; }
        }
        @keyframes riseAway {
            0%,100% { transform: translate3d(0, 18px, -40px) rotate(-6deg); opacity: .15; }
            50% { transform: translate3d(10px, -34px, 30px) rotate(8deg); opacity: .5; }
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
        .mark {
            position: relative;
            width: 78px; height: 78px; flex: 0 0 78px;
            display: grid; place-items: center;
        }
        .mark .orbit,
        .mark .orbit-2 {
            position: absolute; inset: -9px;
            border-radius: 24px;
            pointer-events: none;
        }
        .mark .orbit {
            border: 1px dashed rgba(240,211,154,.55);
            animation: orbitSpin 18s linear infinite;
        }
        .mark .orbit-2 {
            inset: -15px;
            border: 1px solid rgba(212,168,86,.18);
            border-radius: 28px;
            animation: orbitSpin 28s linear infinite reverse;
        }
        .mark-plate {
            width: 78px; height: 78px; border-radius: 20px; overflow: hidden;
            padding: 3px;
            background: linear-gradient(145deg, #f4e2b3, #b88a33 46%, #7c5c1c);
            box-shadow: 0 12px 28px rgba(0,0,0,.4), 0 0 0 1px rgba(240,211,154,.35);
        }
        .mark-plate img {
            width: 100%; height: 100%; object-fit: contain; display: block;
            border-radius: 17px; background: #10141b;
        }
        @keyframes orbitSpin { to { transform: rotate(360deg); } }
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
            .mark, .mark-plate { width: 92px; height: 92px; }
            .mark { flex-basis: 92px; }
            .mark-plate { border-radius: 24px; }
            .mark-plate img { border-radius: 21px; }
            .body { padding: 22px 28px 26px; }
            .sheet { opacity: 1; }
            .s1, .s3 { width: 140px; height: 178px; }
        }
        @media (min-width: 1100px) {
            .s5 { display: block; }
            .stage { padding: 40px; }
        }
        @media (max-width: 599.98px) {
            .s5, .s2, .s6 { display: none; }
            .archive { opacity: .7; }
            .letterhead { padding: 18px 16px 14px; }
            .body { padding: 16px; }
            .ref-row { padding: 8px 16px; }
        }
        @media (max-height: 700px) and (max-width: 767.98px) {
            .mark, .mark-plate { width: 62px; height: 62px; }
            .mark { flex-basis: 62px; }
            .mark-plate { border-radius: 16px; }
            .mark-plate img { border-radius: 13px; }
            .mark .orbit-2 { display: none; }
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
            <span class="sheet far s1"><b>S-GEN-2026</b></span>
            <span class="sheet mid s2"><b>وارد</b></span>
            <span class="sheet near s3"><b>صادر</b></span>
            <span class="sheet mid s4"><b>مذكرة</b></span>
            <span class="sheet far s5"><b>CC</b></span>
            <span class="sheet far s6"><b>رد</b></span>
            <span class="sheet mid s7"><b>أرشيف</b></span>
        </div>

        <main class="dossier">
            <header class="letterhead">
                <div class="mark">
                    <span class="orbit"></span>
                    <span class="orbit-2"></span>
                    <div class="mark-plate">
                        <img src="{{ asset('img/logoo.png') }}?v=hp2" alt="{{ config('app.company_name') }}">
                    </div>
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
