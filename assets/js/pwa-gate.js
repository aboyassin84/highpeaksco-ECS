(function () {
    const config = window.EcsPwa || {};
    const dock = document.getElementById('pwaInstallDock');
    const dockBtn = document.getElementById('pwaInstallDockBtn');
    const dockLater = document.getElementById('pwaInstallDockLater');
    const dockHint = document.getElementById('pwaDockHint');
    const notifyDock = document.getElementById('pwaNotifyDock');
    const notifyDockBtn = document.getElementById('pwaNotifyDockBtn');
    const notifyDockLater = document.getElementById('pwaNotifyDockLater');

    const ua = navigator.userAgent || '';
    const isIos = /iphone|ipad|ipod/i.test(ua)
        || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const isAndroid = /android/i.test(ua);
    const isFirefox = /firefox|fxios/i.test(ua);
    const isIosChrome = isIos && /crios|chrome|fxios/i.test(ua);
    const firefoxDesktop = isFirefox && !isAndroid && !isIos;
    function startOfTomorrow() {
        const d = new Date();
        d.setHours(24, 0, 0, 0);
        return d.getTime();
    }

    function deferredPrompt() {
        return window.__ecsDeferredPrompt || null;
    }

    function isStandalone() {
        return window.matchMedia('(display-mode: standalone)').matches
            || window.matchMedia('(display-mode: fullscreen)').matches
            || window.matchMedia('(display-mode: minimal-ui)').matches
            || window.navigator.standalone === true;
    }

    function notificationState() {
        if (!('Notification' in window)) {
            return 'unsupported';
        }
        return Notification.permission;
    }

    function laterUntil(key) {
        try {
            return parseInt(localStorage.getItem(key) || '0', 10) || 0;
        } catch (e) {
            return 0;
        }
    }

    function snooze(key) {
        try { localStorage.setItem(key, String(startOfTomorrow())); } catch (e) {}
    }

    function installLater() {
        return Date.now() < laterUntil('ecsInstallLaterUntil');
    }

    function notifyLater() {
        return Date.now() < laterUntil('ecsNotifyLaterUntil');
    }

    function refreshDock() {
        if (!dock) {
            return;
        }
        const show = !!config.loggedIn
            && !isStandalone()
            && !firefoxDesktop
            && !installLater();
        dock.hidden = !show;
        document.body.classList.toggle('pwa-dock-on', show);
        if (dockBtn) {
            dockBtn.textContent = deferredPrompt() ? 'تثبيت' : (isIos ? 'طريقة التثبيت' : 'تثبيت');
        }
    }

    function refreshNotifyDock() {
        if (!notifyDock) {
            return;
        }
        const state = notificationState();
        const show = !!config.loggedIn
            && isStandalone()
            && state === 'default'
            && !notifyLater();
        notifyDock.hidden = !show;
        document.body.classList.toggle('pwa-notify-on', show);
    }

    function refreshUi() {
        refreshDock();
        refreshNotifyDock();
    }

    async function promptInstall() {
        const prompt = deferredPrompt();
        if (prompt) {
            prompt.prompt();
            const choice = await prompt.userChoice;
            window.__ecsDeferredPrompt = null;
            if (choice && choice.outcome === 'accepted') {
                afterInstalled();
            } else {
                refreshUi();
            }
            return;
        }
        const hint = isIosChrome
            ? 'على آيفون افتح الموقع من Safari ثم: مشاركة → إضافة إلى الشاشة الرئيسية.'
            : (isIos
                ? 'من Safari: مشاركة → إضافة إلى الشاشة الرئيسية، ثم افتح التطبيق من الأيقونة.'
                : (isFirefox && isAndroid
                    ? 'من قائمة فايرفوكس ⋮ اختر «تثبيت» أو «إضافة إلى الشاشة الرئيسية».'
                    : 'من Chrome أو Edge: أيقونة التثبيت في الشريط أو القائمة ⋮ ثم تثبيت التطبيق.'));
        if (dockHint) {
            dockHint.textContent = hint;
        }
        refreshUi();
    }

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const raw = atob(base64);
        const output = new Uint8Array(raw.length);
        for (let i = 0; i < raw.length; i += 1) {
            output[i] = raw.charCodeAt(i);
        }
        return output;
    }

    async function registerWorker() {
        if (!('serviceWorker' in navigator)) {
            return null;
        }
        const options = config.swScope ? { scope: config.swScope } : {};
        await navigator.serviceWorker.register(config.swUrl, options);
        return navigator.serviceWorker.ready;
    }

    function stashSubscription(subscription) {
        try {
            localStorage.setItem('ecsPushSub', JSON.stringify(subscription.toJSON()));
        } catch (e) {}
    }

    async function persistSubscription(subscription) {
        if (!subscription) {
            return;
        }
        stashSubscription(subscription);
        if (!config.loggedIn || !config.subscribeUrl) {
            return;
        }
        const response = await fetch(config.subscribeUrl, {
            method: 'POST',
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': config.csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(subscription.toJSON()),
        });
        if (!response.ok) {
            throw new Error('تعذر حفظ الاشتراك على السيرفر.');
        }
        try { localStorage.removeItem('ecsPushSub'); } catch (e) {}
    }

    async function enableNotifications() {
        if (!isStandalone()) {
            refreshUi();
            return;
        }
        if (!('Notification' in window)) {
            refreshUi();
            return;
        }
        const permission = await Notification.requestPermission();
        if (permission !== 'granted') {
            refreshUi();
            return;
        }
        try {
            const registration = await registerWorker();
            if (registration && config.vapidPublicKey && registration.pushManager) {
                const options = {
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(config.vapidPublicKey),
                };
                let subscription = await registration.pushManager.getSubscription();
                try {
                    if (!subscription) {
                        subscription = await registration.pushManager.subscribe(options);
                    }
                } catch (subscribeError) {
                    const old = await registration.pushManager.getSubscription();
                    if (old) {
                        await old.unsubscribe();
                    }
                    subscription = await registration.pushManager.subscribe(options);
                }
                await persistSubscription(subscription);
            }
        } catch (e) {}
        refreshUi();
    }

    function afterInstalled() {
        window.__ecsDeferredPrompt = null;
        refreshUi();
    }

    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        window.__ecsDeferredPrompt = event;
        refreshUi();
    });
    window.addEventListener('ecs-install-ready', refreshUi);
    window.addEventListener('appinstalled', afterInstalled);

    if (dockBtn) {
        dockBtn.addEventListener('click', promptInstall);
    }
    if (dockLater) {
        dockLater.addEventListener('click', function () {
            snooze('ecsInstallLaterUntil');
            refreshDock();
        });
    }
    if (notifyDockBtn) {
        notifyDockBtn.addEventListener('click', function () {
            enableNotifications();
        });
    }
    if (notifyDockLater) {
        notifyDockLater.addEventListener('click', function () {
            snooze('ecsNotifyLaterUntil');
            refreshNotifyDock();
        });
    }

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            refreshUi();
        }
    });

    registerWorker().then(refreshUi).catch(refreshUi);

    if (config.loggedIn && isStandalone() && notificationState() === 'granted') {
        enableNotifications();
    } else if (config.loggedIn) {
        try {
            const pending = localStorage.getItem('ecsPushSub');
            if (pending && isStandalone()) {
                persistSubscription({ toJSON: function () { return JSON.parse(pending); } }).catch(function () {});
            }
        } catch (e) {}
    }

    const notificationId = new URLSearchParams(window.location.search).get('notification_id');
    if (config.loggedIn && notificationId && config.notificationStatusBase) {
        fetch(config.notificationStatusBase + '/' + notificationId + '/opened', {
            method: 'POST',
            credentials: 'include',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': config.csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
        }).catch(function () {});
    }

    refreshUi();
})();
