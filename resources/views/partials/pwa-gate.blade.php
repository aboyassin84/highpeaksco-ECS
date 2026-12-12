@php
    $pwaLoggedIn = auth()->check();
@endphp

<div id="pwaInstallDock" class="pwa-install-dock" hidden>
    <div class="pwa-install-dock__copy">
        <strong>ثبّت المنظومة على جهازك</strong>
        <span id="pwaDockHint">اختياري — للوصول السريع مثل تطبيق مستقل</span>
    </div>
    <button type="button" id="pwaInstallDockBtn" class="pwa-install-dock__btn">تثبيت</button>
    <button type="button" id="pwaInstallDockLater" class="pwa-install-dock__later">لاحقاً</button>
</div>

<div id="pwaNotifyDock" class="pwa-install-dock pwa-notify-dock" hidden>
    <div class="pwa-install-dock__copy">
        <strong>تشغيل الإشعارات</strong>
        <span>للوثائق والرسائل على هذا الجهاز</span>
    </div>
    <button type="button" id="pwaNotifyDockBtn" class="pwa-install-dock__btn">تشغيل</button>
    <button type="button" id="pwaNotifyDockLater" class="pwa-install-dock__later">لاحقاً</button>
</div>

<style>
    .pwa-install-dock {
        position: fixed;
        z-index: 10940;
        left: 12px;
        right: 12px;
        bottom: max(12px, env(safe-area-inset-bottom, 0px));
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 16px;
        background: #12161b;
        color: #f7e7c1;
        box-shadow: 0 16px 36px rgba(18,22,27,.4);
        border: 1px solid rgba(212,168,86,.4);
        font-family: Cairo, Tajawal, sans-serif;
    }
    .pwa-install-dock[hidden] { display: none !important; }
    .pwa-install-dock__copy { flex: 1; min-width: 0; }
    .pwa-install-dock__copy strong { display: block; font-size: 13px; }
    .pwa-install-dock__copy span { display: block; font-size: 11px; color: #8f99a6; }
    .pwa-install-dock__btn {
        border: 0;
        border-radius: 999px;
        padding: 9px 14px;
        font-weight: 800;
        background: linear-gradient(180deg, #f0d39a, #d4a856);
        color: #1a1407;
        white-space: nowrap;
        cursor: pointer;
    }
    .pwa-install-dock__later {
        border: 0;
        background: transparent;
        color: #c9b27a;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
    }
    body.pwa-dock-on,
    body.pwa-notify-on { padding-bottom: 76px; }
</style>

<script>
    window.EcsPwa = {
        swUrl: @json(route('pwa.sw')),
        swScope: @json(\App\Support\PwaUrl::scopePath()),
        vapidPublicKey: @json(config('services.webpush.vapid_public_key')),
        subscribeUrl: @json(route('push.subscribe')),
        notificationStatusBase: @json(url('/push/notifications')),
        csrfToken: @json(csrf_token()),
        loggedIn: @json($pwaLoggedIn),
        startUrl: @json($pwaLoggedIn ? url('/') : url('/login')),
    };
</script>
<script src="{{ \App\Support\PwaUrl::staticUrl('js/pwa-gate.js') }}?v=6"></script>
