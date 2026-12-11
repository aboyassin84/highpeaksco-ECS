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
            --navy: #0b1018;
            --navy-2: #141b26;
            --gold: #d4a856;
            --gold-light: #f0d39a;
            --gold-deep: #b88a33;
            --paper: #f6f1e8;
            --ink: #1c232c;
            --muted: #6f7a88;
            --line: rgba(184, 138, 51, .22);
            --danger: #c45b4a;
            --safe-t: env(safe-area-inset-top, 0px);
            --safe-b: env(safe-area-inset-bottom, 0px);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { min-height: 100%; min-height: 100dvh; background: var(--navy); }
        body { font-family: Cairo, Tahoma, sans-serif; color: var(--ink); -webkit-text-size-adjust: 100%; }

        .app-login {
            min-height: 100dvh;
            display: grid;
            grid-template-columns: 1fr;
            position: relative;
            overflow: hidden;
        }

        .login-hero {
            position: relative;
            display: none;
            color: #eef0f3;
            padding: 48px 56px;
            background:
                radial-gradient(900px 420px at 10% 0%, rgba(212,168,86,.22), transparent 55%),
                linear-gradient(165deg, #161d28 0%, #0b1018 58%, #101821 100%);
            overflow: hidden;
        }
        .login-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(240,211,154,.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(240,211,154,.05) 1px, transparent 1px);
            background-size: 42px 42px;
            mask-image: radial-gradient(circle at 30% 20%, #000 0, transparent 72%);
            pointer-events: none;
        }

        .mail-sky { position: absolute; inset: 0; z-index: 1; pointer-events: none; overflow: hidden; }
        .mail-item {
            position: absolute; display: grid; place-items: center; color: var(--gold-light);
            opacity: .5; animation: mailDrift 18s linear infinite;
        }
        .mail-item.letter {
            background: linear-gradient(180deg, #fff8e8, #f0d39a); color: #6a4b16;
            border-radius: 4px 10px 4px 4px; opacity: .7;
        }
        .mail-item.letter::after {
            content: ""; position: absolute; top: 28%; right: 18%; left: 18%; height: 2px;
            background: rgba(106,75,22,.28); box-shadow: 0 6px 0 rgba(106,75,22,.16);
        }
        .m1 { top: 14%; right: 12%; font-size: 34px; animation-duration: 20s; }
        .m2 { top: 28%; left: 10%; font-size: 22px; animation-duration: 24s; animation-delay: -6s; }
        .m3 { top: 62%; right: 18%; width: 38px; height: 50px; animation-duration: 16s; animation-delay: -3s; }
        .m4 { bottom: 16%; left: 16%; font-size: 26px; animation-duration: 22s; animation-delay: -10s; }
        .m5 { top: 46%; left: 28%; font-size: 18px; animation-duration: 15s; animation-delay: -8s; }
        @keyframes mailDrift {
            0%,100% { transform: translate3d(0,0,0) rotate(-6deg); }
            50% { transform: translate3d(14px,-40px,0) rotate(8deg); }
        }

        .hero-inner { position: relative; z-index: 2; max-width: 460px; margin: auto 0; }
        .hero-kicker {
            display: inline-flex; gap: 8px; align-items: center;
            font-size: 12px; font-weight: 800; letter-spacing: .16em;
            color: var(--gold-light); border: 1px solid var(--line);
            padding: 6px 12px; border-radius: 999px; margin-bottom: 22px;
        }
        .hero-inner h1 {
            font-size: clamp(1.8rem, 3vw, 2.5rem); font-weight: 900; line-height: 1.35;
            background: linear-gradient(180deg, #fff4d6, #d4a856);
            -webkit-background-clip: text; background-clip: text; color: transparent;
            -webkit-text-fill-color: transparent; margin-bottom: 10px;
        }
        .hero-inner p { color: #9aa6b4; font-size: 1.02rem; line-height: 1.8; margin-bottom: 28px; }
        .hero-points { display: grid; gap: 12px; }
        .hero-points li {
            list-style: none; display: flex; gap: 12px; align-items: center;
            color: #d7dde5; font-weight: 700; font-size: .95rem;
        }
        .hero-points i {
            width: 36px; height: 36px; display: grid; place-items: center;
            border-radius: 10px; background: rgba(212,168,86,.12); color: var(--gold);
        }

        .login-panel {
            display: flex; flex-direction: column; justify-content: center;
            padding: max(20px, var(--safe-t)) 22px max(20px, calc(var(--safe-b) + 16px));
            background: var(--paper);
            position: relative; z-index: 2;
        }
        .panel-inner { width: 100%; max-width: 420px; margin: 0 auto; }
        .mobile-brand { text-align: center; margin-bottom: 22px; }
        .mobile-brand img {
            width: 96px; height: 96px; object-fit: contain; border-radius: 24px;
            box-shadow: 0 16px 40px rgba(18,22,27,.18);
        }
        .mobile-brand h2 { margin-top: 12px; font-size: 1.25rem; color: var(--navy); }
        .mobile-brand span { display: block; color: var(--muted); font-size: .85rem; margin-top: 2px; }

        .panel-title { font-size: 1.45rem; font-weight: 900; color: var(--navy); margin-bottom: 6px; }
        .panel-sub { color: var(--muted); margin-bottom: 22px; font-weight: 600; }

        .login-alert {
            display: flex; gap: 10px; padding: 12px 14px; margin-bottom: 16px;
            border-radius: 12px; background: #fdecea; color: var(--danger);
            border: 1px solid #f3c4bc; font-size: .88rem;
        }
        .field { margin-bottom: 14px; }
        .field label { display: block; margin-bottom: 7px; font-size: .86rem; font-weight: 800; color: #31404f; }
        .control { position: relative; }
        .control .lead, .control .toggle {
            position: absolute; top: 50%; transform: translateY(-50%);
            width: 44px; height: 44px; display: grid; place-items: center;
            color: var(--gold-deep); background: none; border: 0;
        }
        .control .lead { right: 2px; pointer-events: none; }
        .control .toggle { left: 2px; color: var(--muted); cursor: pointer; }
        .control input {
            width: 100%; height: 54px; padding: 0 48px; border-radius: 14px;
            border: 1px solid #e2d6c2; background: #fff; color: var(--ink);
            font: inherit; font-size: 16px; text-align: center;
        }
        .control input[name="login"], .control input[name="password"] { direction: ltr; unicode-bidi: plaintext; }
        .control input:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 4px rgba(212,168,86,.18); }
        .control input.invalid { border-color: var(--danger); }
        .field-error { margin-top: 6px; color: var(--danger); font-size: .78rem; }
        .remember { display: flex; align-items: center; gap: 10px; min-height: 44px; margin: 2px 0 16px; }
        .remember input { width: 18px; height: 18px; accent-color: var(--gold); }
        .remember label { font-size: .92rem; font-weight: 700; color: #31404f; }
        .login-btn {
            width: 100%; height: 54px; border: 0; border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            font: inherit; font-size: 1.05rem; font-weight: 800; color: #1a1407; cursor: pointer;
            background: linear-gradient(180deg, var(--gold-light), var(--gold) 48%, var(--gold-deep));
            box-shadow: 0 12px 24px -12px rgba(184,138,51,.7);
        }
        .login-btn[disabled] { opacity: .7; cursor: progress; }
        .spinner { display: none; width: 18px; height: 18px; border: 2px solid rgba(26,20,7,.28); border-top-color: #1a1407; border-radius: 50%; animation: spin .7s linear infinite; }
        .login-btn.loading .spinner { display: inline-block; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .login-foot { margin-top: 22px; text-align: center; color: #8a8174; font-size: 12px; }

        @media (min-width: 960px) {
            .app-login { grid-template-columns: 1.08fr .92fr; }
            .login-hero { display: flex; }
            .mobile-brand { display: none; }
            .login-panel { padding: 48px 56px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; }
        }
    </style>
</head>
<body>
    @include('partials.pwa-splash')

    <div class="app-login">
        <aside class="login-hero">
            <div class="mail-sky" aria-hidden="true">
                <span class="mail-item m1"><i class="fas fa-envelope-open-text"></i></span>
                <span class="mail-item m2"><i class="fas fa-paper-plane"></i></span>
                <span class="mail-item letter m3"></span>
                <span class="mail-item m4"><i class="fas fa-envelope"></i></span>
                <span class="mail-item m5"><i class="fas fa-file-alt"></i></span>
            </div>
            <div class="hero-inner">
                <div class="hero-kicker">ECS · منظومة المراسلات</div>
                <h1>{{ config('app.company_name') }}</h1>
                <p>منصة موحّدة لإرسال الوثائق، تتبّع الوارد، والردود الرسمية داخل الشركة.</p>
                <ul class="hero-points">
                    <li><i class="fas fa-inbox"></i> صندوق وارد وصادر مؤرشف</li>
                    <li><i class="fas fa-file-signature"></i> مذكرات وقرارات معتمدة</li>
                    <li><i class="fas fa-shield-halved"></i> دخول آمن بصلاحيات محددة</li>
                </ul>
            </div>
        </aside>

        <main class="login-panel">
            <div class="panel-inner">
                <div class="mobile-brand">
                    <img src="{{ asset('img/logoo.png') }}?v=hp2" alt="{{ config('app.company_name') }}">
                    <h2>{{ config('app.company_name') }}</h2>
                    <span>منظومة المراسلات الإلكترونية</span>
                </div>

                <div class="panel-title">تسجيل الدخول</div>
                <p class="panel-sub">أدخل بيانات حسابك للمتابعة إلى لوحة التحكم.</p>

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
                <div class="login-foot">جميع الحقوق محفوظة &copy; {{ date('Y') }} {{ config('app.company_name') }}</div>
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
