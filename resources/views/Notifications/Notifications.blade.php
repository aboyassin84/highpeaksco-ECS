<div id="documentToast" class="toast ecs-notice hide" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="ecs-notice__grip" aria-hidden="true"></div>
    <div class="toast-header ecs-notice__head">
        <div class="ecs-notice__bell">
            <i class="fas fa-bell"></i>
        </div>
        <div class="ecs-notice__head-copy">
            <strong>إشعارات غير مقروءة</strong>
            <small id="notification-time">الآن</small>
        </div>
        <button type="button" class="ecs-notice__close" data-bs-dismiss="toast" onclick="hideNotificationToast(event)" aria-label="إغلاق">
            <i class="fas fa-xmark"></i>
        </button>
    </div>
    @if(!empty($impersonating))
        <div class="ecs-notice__hint">عرض فقط — كما يراها هذا الحساب على جهازه</div>
    @endif
    <div class="toast-body ecs-notice__body">
        <button type="button" class="ecs-notice__row" id="documents-notification" onclick="openDocuments()">
            <span class="ecs-notice__ico ecs-notice__ico--doc"><i class="fas fa-file-lines"></i></span>
            <span class="ecs-notice__copy">
                <span class="ecs-notice__title">وارد جديد</span>
                <span class="ecs-notice__meta"><span id="doc-count">0</span> وثيقة</span>
                <span class="notification-preview ecs-notice__preview" id="doc-preview"></span>
            </span>
            <i class="fas fa-chevron-left ecs-notice__go"></i>
        </button>
        <button type="button" class="ecs-notice__row" id="cc-notification" onclick="openCC()">
            <span class="ecs-notice__ico ecs-notice__ico--cc"><i class="fas fa-copy"></i></span>
            <span class="ecs-notice__copy">
                <span class="ecs-notice__title">نسخ CC</span>
                <span class="ecs-notice__meta"><span id="cc-count">0</span> وثيقة</span>
                <span class="notification-preview ecs-notice__preview" id="cc-preview"></span>
            </span>
            <i class="fas fa-chevron-left ecs-notice__go"></i>
        </button>
        <button type="button" class="ecs-notice__row" id="chat-notification" onclick="openChats()">
            <span class="ecs-notice__ico ecs-notice__ico--chat"><i class="fas fa-comments"></i></span>
            <span class="ecs-notice__copy">
                <span class="ecs-notice__title">محادثات</span>
                <span class="ecs-notice__meta"><span id="chat-count">0</span> دعوة</span>
                <span class="notification-preview ecs-notice__preview" id="chat-preview"></span>
            </span>
            <i class="fas fa-chevron-left ecs-notice__go"></i>
        </button>
        <button type="button" class="ecs-notice__row" id="replies-notification" onclick="openReplies()">
            <span class="ecs-notice__ico ecs-notice__ico--reply"><i class="fas fa-reply"></i></span>
            <span class="ecs-notice__copy">
                <span class="ecs-notice__title">ردود جديدة</span>
                <span class="ecs-notice__meta"><span id="reply-count">0</span> رد</span>
                <span class="notification-preview ecs-notice__preview" id="reply-preview"></span>
            </span>
            <i class="fas fa-chevron-left ecs-notice__go"></i>
        </button>
    </div>
</div>

<style>
    #documentToast.ecs-notice {
        position: fixed;
        top: 24px;
        left: 24px;
        z-index: 12040;
        width: min(380px, calc(100vw - 32px));
        max-height: min(72vh, 520px);
        overflow: auto;
        background: #12161b;
        color: #eef0f3;
        border: 1px solid rgba(212, 168, 86, .32);
        border-radius: 22px;
        box-shadow: 0 22px 48px rgba(0,0,0,.38);
        opacity: 0;
        transform: translateY(18px) scale(.98);
        transition: opacity .28s ease, transform .28s ease;
        font-family: Cairo, Tahoma, sans-serif;
        display: none;
    }
    #documentToast.ecs-notice.show {
        display: block;
        opacity: 1;
        transform: none;
    }
    .ecs-notice__grip {
        display: none;
        width: 42px;
        height: 4px;
        border-radius: 99px;
        background: rgba(255,255,255,.22);
        margin: 8px auto 0;
    }
    .ecs-notice__head {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 12px 10px 8px;
        background: transparent;
        border: 0;
        color: inherit;
    }
    .ecs-notice__bell {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: linear-gradient(180deg, #f0d39a, #d4a856);
        color: #1a1407;
        flex-shrink: 0;
    }
    .ecs-notice__head-copy {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        line-height: 1.25;
    }
    .ecs-notice__head-copy strong {
        font-size: .95rem;
        font-weight: 800;
    }
    #notification-time {
        font-size: 11px;
        color: #93a0b0;
    }
    .ecs-notice__close {
        width: 40px;
        height: 40px;
        border: 0;
        border-radius: 12px;
        background: rgba(255,255,255,.08);
        color: #eef0f3;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }
    .ecs-notice__hint {
        margin: 0 12px 8px;
        padding: 6px 10px;
        border-radius: 999px;
        background: rgba(212,168,86,.12);
        color: #f0d39a;
        font-size: 11px;
        font-weight: 700;
        text-align: center;
    }
    .ecs-notice__body {
        padding: 4px 10px 12px;
        background: transparent;
    }
    .ecs-notice__row {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        margin-bottom: 8px;
        border: 0;
        border-radius: 16px;
        background: rgba(255,255,255,.05);
        color: inherit;
        text-align: right;
        font: inherit;
        cursor: pointer;
        min-height: 56px;
    }
    .ecs-notice__row.hidden,
    .ecs-notice__preview.hidden { display: none !important; }
    .ecs-notice__row:last-child { margin-bottom: 0; }
    .ecs-notice__ico {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        font-size: 15px;
    }
    .ecs-notice__ico--doc { background: rgba(96,165,250,.16); color: #93c5fd; }
    .ecs-notice__ico--cc { background: rgba(251,146,60,.16); color: #fdba74; }
    .ecs-notice__ico--chat { background: rgba(167,139,250,.16); color: #c4b5fd; }
    .ecs-notice__ico--reply { background: rgba(74,222,128,.16); color: #86efac; }
    .ecs-notice__copy {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .ecs-notice__title { font-weight: 800; font-size: .92rem; }
    .ecs-notice__meta {
        font-size: 12px;
        color: #93a0b0;
        font-weight: 700;
    }
    .ecs-notice__preview {
        font-size: 12px;
        color: #c9d2dc;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
    }
    .ecs-notice__go { color: #8f99a6; font-size: 12px; }

    @media (max-width: 991.98px) {
        #documentToast.ecs-notice,
        #documentToast.ecs-notice.show {
            top: 50%;
            left: 16px;
            right: 16px;
            bottom: auto;
            width: auto;
            max-width: none;
            max-height: min(70vh, 520px);
            transform: translateY(-50%) !important;
            border-radius: 22px;
            z-index: 12040;
        }
        .ecs-notice__grip { display: block; }
        .ecs-notice__row { min-height: 58px; }
    }

    @media print {
        #documentToast { display: none !important; }
    }
</style>

<script>
let toastShown = false;
let soundInterval = null;

const toastEl = document.getElementById('documentToast');
const docCountEl = document.getElementById('doc-count');
const ccCountEl = document.getElementById('cc-count');
const replyCountEl = document.getElementById('reply-count');
const chatCountEl = document.getElementById('chat-count');
const docPreviewEl = document.getElementById('doc-preview');
const ccPreviewEl = document.getElementById('cc-preview');
const replyPreviewEl = document.getElementById('reply-preview');
const documentsNotification = document.getElementById('documents-notification');
const ccNotification = document.getElementById('cc-notification');
const repliesNotification = document.getElementById('replies-notification');
const chatNotification = document.getElementById('chat-notification');
const chatPreviewEl = document.getElementById('chat-preview');
let chatJumpUrl = "{{ route('chat.rooms.index') }}";
const notificationTimeEl = document.getElementById('notification-time');
let toast = null;

if (toastEl && docCountEl && ccCountEl && replyCountEl && chatCountEl) {
    toast = new bootstrap.Toast(toastEl, {
        autohide: false,
        animation: true
    });

    toastEl.addEventListener('hidden.bs.toast', () => {
        hideNotificationToast();
    });

    function updateNotificationTime() {
        const now = new Date();
        notificationTimeEl.textContent = now.toLocaleTimeString('ar-SA', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function openDocuments() {
        window.location.href = "{{ route('documents.inbox') }}?filter=unread";
    }
    function openCC() {
        window.location.href = "{{ route('documents.cc') }}?filter=unread";
    }
    function openReplies() {
        window.location.href = "{{ route('documents.inbox') }}?filter=replies";
    }
    function openChats() {
        window.location.href = chatJumpUrl || "{{ route('chat.rooms.index') }}";
    }
    window.openChats = openChats;
    function openAllNotifications() {
        window.location.href = "{{ route('documents.inbox') }}";
    }

    function updatePreview(element, preview) {
        if (preview) {
            element.textContent = preview;
            element.classList.remove('hidden');
        } else {
            element.classList.add('hidden');
        }
    }

    function notifyOsLockscreen(documentsCount, ccCount, repliesCount, chatsCount, docPreview, ccPreview, replyPreview, chatPreview) {
        if (window.ECS_IMPERSONATING) {
            return;
        }
        if (!('Notification' in window) || Notification.permission !== 'granted') {
            return;
        }
        const parts = [];
        if (documentsCount > 0) parts.push(documentsCount + ' وثيقة');
        if (ccCount > 0) parts.push(ccCount + ' نسخة CC');
        if (repliesCount > 0) parts.push(repliesCount + ' رد');
        if (chatsCount > 0) parts.push(chatsCount + ' محادثة');
        const body = (docPreview || ccPreview || replyPreview || chatPreview || parts.join(' • ') || 'لديك إشعار جديد').toString();
        const key = parts.join('|') + '|' + body;
        if (sessionStorage.getItem('ecs_os_notice') === key) {
            return;
        }
        sessionStorage.setItem('ecs_os_notice', key);
        const title = 'منظومة المراسلات';
        const icon = @json(asset('img/logoo.png').'?v=hp2');
        const url = @json(url('/documents/inbox'));
        const options = { body: body, icon: icon, badge: icon, dir: 'rtl', lang: 'ar', tag: 'ecs-inbox', renotify: true, data: { url: url } };
        if (navigator.serviceWorker && navigator.serviceWorker.ready) {
            navigator.serviceWorker.ready.then(function (reg) {
                if (reg.showNotification) {
                    return reg.showNotification(title, options);
                }
                new Notification(title, options);
            }).catch(function () {
                try { new Notification(title, options); } catch (e) {}
            });
            return;
        }
        try { new Notification(title, options); } catch (e) {}
    }

    function playNotificationSound() {
        if (window.playAsasSound) {
            window.playAsasSound();
        }
    }

    function setupSoundInterval() {
        soundInterval = setInterval(() => {
            if (toastShown && window.playAsasSound) {
                window.playAsasSound();
            }
        }, 300000);
    }

    function checkUnreadNotifications() {
        fetch('{{ route('notifications.unread.count') }}')
            .then(response => {
                if (!response.ok) throw new Error('فشل الاتصال');
                return response.json();
            })
            .then(data => {
                const documentsCount = data.documents || 0;
                const ccCount = data.cc_documents || 0;
                const repliesCount = data.replies || 0;
                const chatsCount = data.chats || 0;
                const docPreview = data.doc_preview || "";
                const ccPreview = data.cc_preview || "";
                const replyPreview = data.reply_preview || "";
                const chatPreview = data.chat_preview || "";
                chatJumpUrl = data.chat_url || chatJumpUrl;

                docCountEl.textContent = documentsCount;
                ccCountEl.textContent = ccCount;
                replyCountEl.textContent = repliesCount;
                chatCountEl.textContent = chatsCount;

                updatePreview(docPreviewEl, docPreview);
                updatePreview(ccPreviewEl, ccPreview);
                updatePreview(replyPreviewEl, replyPreview);
                updatePreview(chatPreviewEl, chatPreview);

                documentsNotification.classList.toggle('hidden', documentsCount <= 0);
                ccNotification.classList.toggle('hidden', ccCount <= 0);
                repliesNotification.classList.toggle('hidden', repliesCount <= 0);
                chatNotification.classList.toggle('hidden', chatsCount <= 0);

                const total = documentsCount + ccCount + repliesCount + chatsCount;

                if (total > 0) {
                    if (!toastShown) {
                        updateNotificationTime();
                        toast.show();
                        playNotificationSound();
                        setupSoundInterval();
                        notifyOsLockscreen(documentsCount, ccCount, repliesCount, chatsCount, docPreview, ccPreview, replyPreview, chatPreview);
                        toastShown = true;
                    }
                } else if (toastShown) {
                    hideNotificationToast();
                }
            })
            .catch(err => {
                console.error('خطأ في جلب الإشعارات:', err);
            });
    }

    window.hideNotificationToast = function (event) {
        if (event && event.stopPropagation) {
            event.stopPropagation();
        }
        if (toast && toastShown) {
            toast.hide();
            toastShown = false;
            if (soundInterval) {
                clearInterval(soundInterval);
                soundInterval = null;
            }
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        toastEl.classList.add('hide');
        documentsNotification.classList.add('hidden');
        ccNotification.classList.add('hidden');
        repliesNotification.classList.add('hidden');
        chatNotification.classList.add('hidden');
        setTimeout(checkUnreadNotifications, 1500);
        setInterval(checkUnreadNotifications, 30000);
    });
}
</script>
