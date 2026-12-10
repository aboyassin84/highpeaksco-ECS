@auth
<div id="reminderNotification" class="ecs-reminder" style="display: none;">
    <div class="ecs-reminder__card">
        <div class="ecs-reminder__head">
            <span class="ecs-reminder__ico"><i class="fas fa-clock"></i></span>
            <strong>تذكير شخصي</strong>
            <button type="button" class="ecs-reminder__close" onclick="closeReminderNotification()" aria-label="إغلاق">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <div class="ecs-reminder__body" id="reminderNotificationContent"></div>
        <div class="ecs-reminder__actions">
            <button type="button" class="ecs-reminder__btn ecs-reminder__btn--ok" id="reminderDoneBtn">تم</button>
            <button type="button" class="ecs-reminder__btn" onclick="snoozeReminder()">تأجيل 10 دقائق</button>
        </div>
    </div>
</div>
<style>
    .ecs-reminder {
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 12050;
        width: min(360px, calc(100vw - 24px));
        font-family: Cairo, Tahoma, sans-serif;
    }
    .ecs-reminder__card {
        background: #12161b;
        color: #eef0f3;
        border: 1px solid rgba(212,168,86,.32);
        border-radius: 22px;
        box-shadow: 0 22px 48px rgba(0,0,0,.38);
        overflow: hidden;
    }
    .ecs-reminder__head {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
    }
    .ecs-reminder__ico {
        width: 36px; height: 36px; border-radius: 12px;
        display: grid; place-items: center;
        background: linear-gradient(180deg, #f0d39a, #d4a856);
        color: #1a1407;
    }
    .ecs-reminder__head strong { flex: 1; font-size: .95rem; }
    .ecs-reminder__close {
        width: 40px; height: 40px; border: 0; border-radius: 12px;
        background: rgba(255,255,255,.08); color: #eef0f3;
    }
    .ecs-reminder__body { padding: 0 14px 12px; }
    .ecs-reminder__body h6 { font-size: 1rem; font-weight: 800; margin: 0 0 6px; }
    .ecs-reminder__body p { margin: 0 0 8px; color: #93a0b0; font-size: .9rem; }
    .ecs-reminder__actions {
        display: flex;
        gap: 8px;
        padding: 0 12px 12px;
    }
    .ecs-reminder__btn {
        flex: 1;
        min-height: 44px;
        border: 0;
        border-radius: 14px;
        background: rgba(255,255,255,.08);
        color: #eef0f3;
        font-weight: 800;
        font-family: inherit;
    }
    .ecs-reminder__btn--ok {
        background: linear-gradient(180deg, #f0d39a, #d4a856);
        color: #1a1407;
    }
    @media (max-width: 991.98px) {
        .ecs-reminder {
            top: 50%;
            left: 16px;
            right: 16px;
            width: auto;
            bottom: auto;
            transform: translateY(-50%);
        }
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const notification = document.getElementById('reminderNotification');
    const notificationContent = document.getElementById('reminderNotificationContent');
    const doneBtn = document.getElementById('reminderDoneBtn');
    if (window.ECS_IMPERSONATING && doneBtn) {
        doneBtn.style.display = 'none';
    }
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const urgentUrl = @json(route('reminders.urgent'));
    const doneUrl = (id) => @json(url('reminders')) + '/' + id + '/done';
    let currentReminderId = null;
    let showing = false;

    function snoozeUntil(id) {
        const raw = sessionStorage.getItem('reminder_snooze_' + id);
        return raw ? parseInt(raw, 10) : 0;
    }
    function isSnoozed(id) {
        return Date.now() < snoozeUntil(id);
    }
    function setSnooze(id, minutes) {
        sessionStorage.setItem('reminder_snooze_' + id, String(Date.now() + minutes * 60 * 1000));
    }

    function checkReminders() {
        if (showing) return;
        fetch(urgentUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(reminders => {
                const next = (reminders || []).find(r => !isSnoozed(r.id));
                if (next) showReminderNotification(next);
            })
            .catch(() => {});
    }

    function showReminderNotification(reminder) {
        currentReminderId = reminder.id;
        showing = true;
        notificationContent.innerHTML = `
            <div>
                <h6 class="mb-2"></h6>
                <p class="text-muted mb-2 reminder-desc"></p>
                <div class="d-flex align-items-center text-warning">
                    <i class="fas fa-clock me-1"></i>
                    <small class="reminder-time"></small>
                </div>
            </div>
        `;
        notificationContent.querySelector('h6').textContent = reminder.title || '';
        const desc = notificationContent.querySelector('.reminder-desc');
        if (reminder.description) {
            desc.textContent = reminder.description;
        } else {
            desc.remove();
        }
        notificationContent.querySelector('.reminder-time').textContent = reminder.time_text || '';
        notification.style.display = 'block';
        if (window.playAsasSound) window.playAsasSound();
        if (!window.ECS_IMPERSONATING && 'Notification' in window && Notification.permission === 'granted') {
            new Notification('تذكير', { body: (reminder.title || '') + '\n' + (reminder.time_text || ''), tag: 'reminder-' + reminder.id });
        }
    }

    window.closeReminderNotification = function () {
        notification.style.display = 'none';
        currentReminderId = null;
        showing = false;
    };

    window.snoozeReminder = function () {
        if (!currentReminderId) return;
        setSnooze(currentReminderId, 10);
        closeReminderNotification();
    };

    doneBtn?.addEventListener('click', function () {
        if (!currentReminderId) return;
        const id = currentReminderId;
        fetch(doneUrl(id), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        }).then(() => {
            sessionStorage.removeItem('reminder_snooze_' + id);
            closeReminderNotification();
            setTimeout(checkReminders, 400);
        }).catch(() => closeReminderNotification());
    });

    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }

    setInterval(checkReminders, 60000);
    setTimeout(checkReminders, 2500);
    window.addEventListener('focus', checkReminders);
});
</script>
@endauth
