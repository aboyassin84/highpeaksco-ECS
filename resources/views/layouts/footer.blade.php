<footer class="app-footer">
    جميع الحقوق محفوظة &copy; {{ date('Y') }}
    {{ config('app.company_name') }}
</footer>
<style>
    .app-footer {
        background: var(--asas-navy, #12161b);
        color: var(--asas-gold-light, #f0d39a);
        text-align: center;
        padding: 10px 16px;
        font-size: 13px;
        line-height: 1.4;
        border-top: 1px solid color-mix(in srgb, var(--asas-gold) 28%, transparent);
    }

    @media (max-width: 768px) {
        .app-footer {
            padding: 4px 10px;
            padding-bottom: max(4px, env(safe-area-inset-bottom, 0px));
            font-size: 11px;
            line-height: 1.3;
        }
    }
</style>
