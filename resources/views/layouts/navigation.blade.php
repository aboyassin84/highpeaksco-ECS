<!-- السايدبار -->
<nav class="sidebar collapsed" id="sidebar">
    <!-- اللوجو -->
    <a class="sidebar-brand" href="{{ route('dashboard') }}">
        <span class="brand-mark">
            <img src="{{ asset('/img/logoo.png') }}?v=hp2" alt="{{ config('app.company_name') }}">
        </span>
        <span class="brand-copy">
            <span class="brand-kicker">ECS · منظومة المراسلات</span>
            <span class="brand-name">{{ config('app.company_name') }}</span>
            @if(config('app.company_name_en'))
                <span class="brand-sub">{{ config('app.company_name_en') }}</span>
            @endif
        </span>
    </a>

    <!-- قوائم التنقل -->
    <ul class="sidebar-nav">

        @can('overview.view')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.documents.overview') }}">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    <span class="sidebar-text">لوحة التحكم</span>
                </a>
            </li>
        @endcan

        <!-- ➕ إنشاء وثيقة جديدة -->
        <!--<li class="nav-item">-->
        <!--    <a class="nav-link" href="{{ route('documents.create') }}">-->
        <!--        <i class="fas fa-plus-circle me-2"></i>-->
        <!--        <span class="sidebar-text">إنشاء وثيقة جديدة</span>-->
        <!--    </a>-->
        <!--</li>-->

        @can('correspondence.view')
        <!-- 📂 المراسلات (بنفس نمط الأقسام الأخرى) -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="correspondenceDropdown" role="button"
                aria-expanded="false">
                <i class="fas fa-envelope-open-text me-2"></i>
                <span class="sidebar-text">المراسلات</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="correspondenceDropdown">
                <!-- 📥 الصندوق الوارد -->
                <li>
                    <a class="dropdown-item" href="{{ route('documents.inbox') }}">
                        <i class="fas fa-inbox me-2"></i> صندوق الوارد
                    </a>
                </li>
                <!-- 📤 الصادر -->
                <li>
                    <a class="dropdown-item" href="{{ route('documents.sent') }}">
                        <i class="fas fa-paper-plane me-2"></i> صندوق الصادر
                    </a>
                </li>
                <!-- 📤 الصادر -->
                <li>
                    <a class="dropdown-item" href="{{ route('documents.cc') }}">
                        <i class="fas fa-copy  me-2"></i> نسخة للإطلاع (CC)
                    </a>
                </li>
            </ul>
        </li>
        @endcan

        @can('memos.create')
        <!-- 📄 مذكرة داخلية -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('documents.memo.create') }}">
                <i class="fas fa-file-alt me-2"></i>
                <span class="sidebar-text">مذكرة داخليــة</span>
            </a>
        </li>
        @endcan

        <li class="nav-item">
            <a class="nav-link" href="{{ route('reminders.index') }}">
                <i class="fas fa-bell me-2"></i>
                <span class="sidebar-text">التذكيرات</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('appearance.index') }}">
                <i class="fas fa-sliders-h me-2"></i>
                <span class="sidebar-text">المظهر والصوت</span>
            </a>
        </li>
        @can('chat.view')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('chat.rooms.index') }}">
                <i class="fas fa-comments me-2"></i>
                <span class="sidebar-text">غرف المحادثة</span>
            </a>
        </li>
        @endcan

@if(
    auth()->user()->can('hr.create') ||
    (auth()->user()->profile && (
        auth()->user()->profile->department === 'الشؤون الادارية' ||
        auth()->user()->profile->job_title === 'مدير إدارة الشؤون الادارية'
    )) ||
    auth()->user()->can('المدير')
)

   <!-- 👥 الموارد البشرية -->

<li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="hrDropdown" role="button"
                aria-expanded="false">
                <i class="fas fa-users me-2"></i>
                <span class="sidebar-text">الموارد البشرية</span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="hrDropdown">
                    <li>
                        <a class="dropdown-item" href="{{ route('hr.hiring') }}">
                            <i class="fas fa-user-plus me-2"></i> قرار تعيين
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('hr.end_of_service') }}">
                            <i class="fas fa-user-times me-2"></i> إنهاء خدمة
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('hr.permission') }}">
                            <i class="fas fa-clock me-2"></i> إذن انصراف
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('hr.return_to_work') }}">
                            <i class="fas fa-user-check me-2"></i> طلب رجوع للعمل
                        </a>
                    </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <!--<li>-->
                <!--    <a class="dropdown-item" href="#">-->
                <!--        <i class="fas fa-money-bill-wave me-2"></i> مكافآت-->
                <!--    </a>-->
                <!--</li>-->
                <!--<li>-->
                <!--    <a class="dropdown-item" href="#">-->
                <!--        <i class="fas fa-exclamation-triangle me-2"></i> جزاءات-->
                <!--    </a>-->
                <!--</li>-->
            </ul>
        </li>

    @endif
        <!-- 📦 المخازن -->
        <!--<li class="nav-item dropdown">-->
        <!--    <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="inventoryDropdown" role="button"-->
        <!--        aria-expanded="false">-->
        <!--        <i class="fas fa-warehouse me-2"></i>-->
        <!--        <span class="sidebar-text">المخازن</span>-->
        <!--    </a>-->
        <!--    <ul class="dropdown-menu" aria-labelledby="inventoryDropdown">-->
        <!--        <li>-->
        <!--            <a class="dropdown-item" href="#">-->
        <!--                <i class="fas fa-box-open me-2"></i> طلب صرف-->
        <!--            </a>-->
        <!--        </li>-->
        <!--        <li>-->
        <!--            <a class="dropdown-item" href="#">-->
        <!--                <i class="fas fa-undo me-2"></i> إرجاع مواد-->
        <!--            </a>-->
        <!--        </li>-->
        <!--        <li>-->
        <!--            <a class="dropdown-item" href="#">-->
        <!--                <i class="fas fa-clipboard-list me-2"></i> جرد دوري-->
        <!--            </a>-->
        <!--        </li>-->
        <!--    </ul>-->
        <!--</li>-->

        <!-- 💰 المالية -->
        <!--<li class="nav-item dropdown">-->
        <!--    <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="financeDropdown" role="button"-->
        <!--        aria-expanded="false">-->
        <!--        <i class="fas fa-money-bill-wave me-2"></i>-->
        <!--        <span class="sidebar-text">المالية</span>-->
        <!--    </a>-->
        <!--    <ul class="dropdown-menu" aria-labelledby="financeDropdown">-->
        <!--        <li>-->
        <!--            <a class="dropdown-item" href="#">-->
        <!--                <i class="fas fa-file-invoice-dollar me-2"></i> فاتورة-->
        <!--            </a>-->
        <!--        </li>-->
        <!--        <li>-->
        <!--            <a class="dropdown-item" href="#">-->
        <!--                <i class="fas fa-receipt me-2"></i> سند صرف-->
        <!--            </a>-->
        <!--        </li>-->
        <!--        <li>-->
        <!--            <a class="dropdown-item" href="#">-->
        <!--                <i class="fas fa-hand-holding-usd me-2"></i> سند قبض-->
        <!--            </a>-->
        <!--        </li>-->
        <!--    </ul>-->
        <!--</li>-->

        <!-- 📑 الإدارية -->
        <!--<li class="nav-item dropdown">-->
        <!--    <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="adminDropdown" role="button"-->
        <!--        aria-expanded="false">-->
        <!--        <i class="fas fa-building me-2"></i>-->
        <!--        <span class="sidebar-text">الإدارية</span>-->
        <!--    </a>-->
        <!--    <ul class="dropdown-menu" aria-labelledby="adminDropdown">-->
        <!--        <li>-->
        <!--            <a class="dropdown-item" href="#">-->
        <!--                <i class="fas fa-file-contract me-2"></i> عقد-->
        <!--            </a>-->
        <!--        </li>-->
        <!--        <li>-->
        <!--            <a class="dropdown-item" href="#">-->
        <!--                <i class="fas fa-clipboard-check me-2"></i> محضر اجتماع-->
        <!--            </a>-->
        <!--        </li>-->
        <!--        <li>-->
        <!--            <a class="dropdown-item" href="#">-->
        <!--                <i class="fas fa-tasks me-2"></i> تكليف عمل-->
        <!--            </a>-->
        <!--        </li>-->
        <!--    </ul>-->
        <!--</li>-->
        
        
        @can('books.view')
      {{-- ========== تنبيه المخزون المنخفض ========== --}}
        @if($lowStockCount > 0)
        <li class="nav-item">
            <a class="nav-link text-danger fw-bold position-relative" href="{{ route('book-transactions.index') }}" 
               title="{{ $lowStockCount }} نوع دفتر تحت الحد الأدنى للطلب">
                <i class="fas fa-exclamation-circle me-1"></i>
                تنبيه المخزون
                <span class="badge bg-danger rounded-pill ms-1" style="font-size: 0.6rem;">
                    {{ $lowStockCount }}
                </span>
            </a>
        </li>
        @endif
        {{-- ========================================== --}}
    
        <!-- 📚 دفاتر السريالات -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="bookSerialsDropdown" role="button"
                aria-expanded="false">
                <i class="fas fa-book me-2"></i>
                <span class="sidebar-text">إدارة الدفاتر ( السيريال ) </span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="bookSerialsDropdown">
                <!-- 📋 إدارة الأنواع -->
                <li>
                    <a class="dropdown-item" href="{{ route('book-types.index') }}">
                        <i class="fas fa-tags me-2"></i> أنواع الدفاتر
                    </a>
                </li>
                <!-- 📥/📤 إدارة المعاملات -->
                <li>
                    <a class="dropdown-item" href="{{ route('book-transactions.index') }}">
                        <i class="fas fa-exchange-alt me-2"></i> إدارة الدفاتر
                    </a>
                </li>
         
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('book-returns.index') }}">
                        <i class="fas fa-undo-alt  me-2"></i> إرجاع الدفاتر
                    </a>
                </li>
                <!-- 📊 التقارير -->
                <li>
                    <a class="dropdown-item" href="{{ route('book-transactions.reports') }}">
                        <i class="fas fa-chart-bar me-2"></i> تقارير الدفاتر
                    </a>
                </li>
        
            </ul>
        </li>
         @endcan
           @can('reports.view')
        <!-- 📚 تقارير عامة -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="bookSerialsDropdown" role="button"
                aria-expanded="false">
                <i class="fas fa-book me-2"></i>
                <span class="sidebar-text"> التقاريــر </span>
            </a>
            <ul class="dropdown-menu" aria-labelledby="bookSerialsDropdown">
                <!-- 📋 إدارة الأنواع -->
                <li>
                    <a class="dropdown-item" href="{{ route('reports.employees-performance-debug') }}">
                        <i class="fas fa-tags me-2"></i> تقرير أداء المستخدمين
                    </a>
                </li>
                <!-- 📥/📤 إدارة المعاملات -->
                <li>
                    <a class="dropdown-item" href="{{ route('reports.hr_dashboard') }}">
                        <i class="fas fa-exchange-alt me-2"></i> تقرير عام
                    </a>
                </li>
         
        
            </ul>
        </li>
        @endcan
        <!-- 👥 إدارة المستخدمين -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle click-only-dropdown" href="#" id="navbarDropdown"
                role="button" aria-expanded="false">
                <i class="fas fa-user-circle me-2"></i>
                @auth
                    <span class="sidebar-text">{{ Auth::user()->name }}</span>
                @endauth
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="{{ route('appearance.index') }}"><i
                            class="fas fa-sliders-h me-2"></i> المظهر والصوت</a></li>
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i
                            class="fas fa-user-edit me-2"></i> الملف الشخصي</a></li>
            @can('profiles.view')
                <li><a class="dropdown-item" href="{{ route('profiles.index') }}"><i class="fas fa-user-circle me-2"></i>
                        الملفات الرسمية للموظفين</a></li>
            @endcan
            @can('users.view')
                 <li><a class="dropdown-item" href="{{ route('users.index') }}"><i class="fas fa-users me-2"></i>
                            إدارة المستخدمين</a></li>
            @endcan
            @if(empty($impersonating) && auth()->check() && \App\Support\Impersonation::allowed(auth()->user()))
                <li><a class="dropdown-item" href="{{ route('impersonation.index') }}"><i class="fas fa-user-secret me-2"></i>
                        تقمص حساب</a></li>
            @endif
                @canany(['permissions.view', 'users.create'])
                    @can('permissions.view')
                    <li><a class="dropdown-item" href="{{ route('permissions.index') }}"><i class="fas fa-key me-2"></i>
                            الصلاحيات</a></li>
                    @endcan
                    @can('users.create')
                    <li><a class="dropdown-item" href="{{ route('register') }}"><i class="fas fa-user-plus me-2"></i>
                            إضافة مستخدم</a></li>
                    @endcan
                @endcanany
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i> تسجيل
                            الخروج</button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<button class="sidebar-toggle" id="sidebarToggle" aria-label="القائمة">
    <i class="fas fa-bars"></i>
</button>

<style>
    /* ضمان أن المودال فوق السايدبار */
    .modal {
        z-index: 1050 !important;
    }

    .modal-backdrop {
        z-index: 1040 !important;
    }

    /* تنسيق السايدبار */
    .sidebar {
        position: fixed;
        top: 0;
        right: 0;
        height: 100vh;
        height: 100dvh;
        width: var(--sidebar-w, 248px);
        background: linear-gradient(180deg, var(--asas-navy-2) 0%, var(--asas-navy) 46%, color-mix(in srgb, var(--asas-navy) 88%, #000) 100%);
        color: #fff;
        transition: width 0.3s ease;
        z-index: 11100;
        overflow-y: auto;
        box-shadow: -12px 0 40px rgba(0, 0, 0, 0.22);
        border-left: 1px solid color-mix(in srgb, var(--asas-gold) 22%, transparent);
        font-family: Cairo, Tajawal, sans-serif;
    }

    .sidebar.collapsed {
        width: var(--sidebar-collapsed, 64px);
    }

    .sidebar.collapsed .sidebar-text,
    .sidebar.collapsed .dropdown-toggle::after,
    .sidebar.collapsed .brand-copy {
        display: none;
    }

    .sidebar.collapsed .nav-link {
        justify-content: center;
        align-items: center;
        padding: 12px;
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 14px 14px;
        text-decoration: none;
        color: inherit;
        border-bottom: 1px solid color-mix(in srgb, var(--asas-gold) 28%, transparent);
        background:
            radial-gradient(circle at 100% 0, color-mix(in srgb, var(--asas-gold) 22%, transparent), transparent 42%),
            linear-gradient(180deg, rgba(255,255,255,.04), transparent);
    }

    .brand-mark {
        flex: 0 0 auto;
        width: 52px;
        height: 52px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        overflow: hidden;
        background: color-mix(in srgb, var(--asas-navy) 92%, #000);
        border: 1px solid color-mix(in srgb, var(--asas-gold) 50%, transparent);
        box-shadow: 0 8px 18px rgba(0,0,0,.28), inset 0 0 0 1px color-mix(in srgb, var(--asas-gold-light) 18%, transparent);
    }

    .brand-mark img {
        height: 100%;
        width: 100%;
        object-fit: contain;
        background: transparent;
    }

    .brand-copy {
        display: flex;
        flex-direction: column;
        min-width: 0;
        line-height: 1.2;
    }

    .brand-kicker {
        font-size: 10px;
        letter-spacing: .12em;
        color: var(--asas-gold-light);
        font-weight: 700;
        margin-bottom: 3px;
    }

    .brand-name {
        font-size: clamp(0.92rem, 1.05vw + 0.7rem, 1.15rem);
        font-weight: 900;
        line-height: 1.3;
        background: linear-gradient(180deg, var(--asas-gold-light), var(--asas-gold));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        -webkit-text-fill-color: transparent;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .brand-sub {
        margin-top: 2px;
        font-size: 11px;
        color: rgba(238, 240, 243, .72);
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .sidebar.collapsed .brand-mark {
        width: 44px;
        height: 44px;
        border-radius: 14px;
    }

    .sidebar.collapsed .sidebar-brand {
        justify-content: center;
        padding: 14px 8px;
    }

    /* تنسيق القوائم */
    .sidebar-nav {
        padding: 10px;
    }

    .sidebar-nav .nav-link {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        color: #fff;
        border-radius: 8px;
        margin-bottom: 4px;
        transition: all 0.2s ease;
        font-size: 15px;
        font-family: 'Tajawal', 'Noto Sans Arabic', sans-serif;
    }

    .sidebar-nav .nav-link:hover,
    .sidebar-nav .nav-link.active {
        background: color-mix(in srgb, var(--asas-gold) 16%, transparent);
        color: var(--asas-gold-light);
        font-weight: 700;
        box-shadow: inset -3px 0 0 var(--asas-gold, #d4a856);
    }

    .sidebar-nav .nav-link:hover i,
    .sidebar-nav .nav-link.active i {
        color: var(--asas-gold, #d4a856);
    }

    /* تنسيق القوائم المنسدلة */
    .sidebar-nav .dropdown-menu {
        position: static !important;
        width: 100%;
        background: var(--asas-navy, #12161b);
        border: none;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        margin-top: 0;
        padding: 0;
        margin: 0;
        transform: none !important;
        top: auto !important;
        left: auto !important;
        display: none;
        border-radius: 3px;
    }

    .sidebar-nav .dropdown-menu.show {
        display: block;
    }

    .sidebar-nav .dropdown-item {
        padding: 8px 20px;
        color: #d7dde5;
        font-size: 15px;
        transition: all 0.2s ease;
        font-family: Cairo, Tajawal, sans-serif;
    }

    .sidebar-nav .dropdown-item:hover {
        padding-right: 24px;
        background: color-mix(in srgb, var(--asas-gold) 12%, transparent);
        color: var(--asas-gold-light);
        font-weight: 700;
    }

    /* زر التبديل */
    .sidebar-toggle {
        position: fixed;
        top: 15px;
        right: calc(var(--sidebar-w, 248px) + 12px);
        z-index: 11120;
        background: var(--asas-navy);
        color: var(--asas-gold-light, #f0d39a);
        border: 1px solid var(--asas-gold, #d4a856);
        border-radius: 12px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: right 0.3s ease, background 0.2s ease;
        cursor: pointer;
        touch-action: manipulation;
        -webkit-tap-highlight-color: transparent;
    }

    .sidebar-toggle.collapsed {
        right: calc(var(--sidebar-collapsed, 64px) + 12px);
    }

    /* تعطيل القوائم المنسدلة عند الإغلاق على الشاشات العريضة فقط */
    @media (min-width: 992px) {
        .sidebar.collapsed .dropdown-toggle {
            pointer-events: none;
        }
    }

    .sidebar-overlay {
        z-index: 11050;
    }

    @media (max-width: 991.98px) {
        .sidebar,
        .sidebar.collapsed {
            width: min(var(--sidebar-w, 240px), 86vw) !important;
            transform: translateX(110%);
            z-index: 11100;
            pointer-events: auto;
        }

        .sidebar.mobile-open {
            transform: translateX(0) !important;
            width: min(var(--sidebar-w, 240px), 86vw) !important;
        }

        .sidebar.mobile-open .sidebar-text,
        .sidebar.mobile-open .dropdown-toggle::after {
            display: inline !important;
        }

        .sidebar.mobile-open .brand-copy {
            display: flex !important;
        }

        .sidebar.mobile-open .dropdown-toggle,
        .sidebar.mobile-open .nav-link,
        .sidebar.mobile-open .dropdown-item,
        .sidebar.mobile-open a {
            pointer-events: auto !important;
        }

        .sidebar.mobile-open .nav-link {
            justify-content: flex-start;
            padding: 10px 15px;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            transform: none;
        }

        .sidebar {
            padding-top: env(safe-area-inset-top, 0px);
        }

        .sidebar-toggle,
        .sidebar-toggle.collapsed {
            top: max(10px, calc(env(safe-area-inset-top, 0px) + 8px)) !important;
            right: max(12px, calc(env(safe-area-inset-right, 0px) + 8px)) !important;
            width: 48px;
            height: 48px;
            font-size: 1.15rem;
        }

        .sidebar.mobile-open ~ .sidebar-toggle {
            right: auto !important;
            left: max(12px, calc(env(safe-area-inset-left, 0px) + 8px)) !important;
        }
    }

    /* إزاحة المحتوى عند فتح السايدبار */
    .container {
        width: 100%;
        transition: transform 0.3s ease;
    }

    /* إضافة قاعدة لإخفاء الصورة عند طي السايدبار */
    .sidebar.collapsed .sidebar-brand img {
        height: 20px;
        width: auto;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');
        const isMobile = () => window.innerWidth < 992;

        function syncLayout() {
            const expanded = !sidebar.classList.contains('collapsed');
            const mobileOpen = isMobile() && sidebar.classList.contains('mobile-open');
            document.body.classList.toggle('sidebar-expanded', expanded && !isMobile());
            document.body.classList.toggle('sidebar-mobile-open', mobileOpen);
            if (overlay) overlay.classList.toggle('show', mobileOpen);
        }

        const savedCollapsed = localStorage.getItem('sidebarCollapsed');
        const startCollapsed = savedCollapsed === null ? true : savedCollapsed === 'true';
        sidebar.classList.toggle('collapsed', startCollapsed);
        toggleBtn.classList.toggle('collapsed', startCollapsed);
        if (isMobile()) {
            sidebar.classList.remove('mobile-open');
        }
        syncLayout();

        function closeMobileNav() {
            sidebar.classList.remove('mobile-open');
            syncLayout();
        }

        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (isMobile()) {
                sidebar.classList.toggle('mobile-open');
                syncLayout();
                return;
            }
            sidebar.classList.toggle('collapsed');
            toggleBtn.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            syncLayout();
        });

        sidebar.addEventListener('click', function (e) {
            e.stopPropagation();
        });

        // إدارة القوائم المنسدلة الرئيسية (بما في ذلك المراسلات)
        const dropdownToggles = document.querySelectorAll('.click-only-dropdown');
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const dropdownMenu = toggle.nextElementSibling;
                const isOpen = dropdownMenu.classList.contains('show');

                // إغلاق جميع القوائم المفتوحة أولاً
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    if (menu !== dropdownMenu) menu.classList.remove('show');
                });

                // فتح/إغلاق القائمة الحالية
                if (!isOpen) {
                    dropdownMenu.classList.add('show');
                } else {
                    dropdownMenu.classList.remove('show');
                }
            });
        });

        // إغلاق القوائم عند النقر خارجها
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                });
            }
        });

        document.addEventListener('click', function(e) {
            if (e.target.closest('.sidebar') || e.target.closest('.sidebar-toggle')) {
                return;
            }
            if (isMobile()) {
                return;
            }
            if (!sidebar.classList.contains('collapsed')) {
                sidebar.classList.add('collapsed');
                toggleBtn.classList.add('collapsed');
                localStorage.setItem('sidebarCollapsed', true);
                syncLayout();
            }
        });

        window.addEventListener('resize', syncLayout);
        if (overlay) overlay.addEventListener('click', closeMobileNav);
    });
</script>