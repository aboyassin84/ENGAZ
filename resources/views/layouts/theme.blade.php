{{-- هوية موحدة لكل الصفحات: كحلي + ذهبي + أخضر، بنفس ألوان صفحة الدخول --}}
<link rel="icon" href="{{ asset('Enjaz-192.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --navy: #0a1c33; --navy-2: #14365c; --gold: #d9b768; --gold-ink: #8a6a1f; --green: #1d9a68;
        --ink: #0f1f33; --mute: #5d6b7e; --line: #dfe6ee; --field: #f5f8fb; --danger: #b42318;
    }

    html, body { overflow-x: clip; }
    body { font-family: 'Cairo', system-ui, sans-serif; background: #f2f5f8; color: var(--ink); font-variant-numeric: tabular-nums; }
    button, input, select, textarea { font-family: inherit; }
    :focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }

    /* أغلفة الصفحات القديمة كانت ترسم مستطيلاً رمادياً حول المحتوى */
    main > .min-h-screen { background: none; min-height: 0; }

    /* رؤوس الصفحات: كحلي بنقشة الأوراق المالية */
    main .bg-gradient-to-r.text-white.from-blue-600.to-purple-600.shadow-xl,
    main .bg-gradient-to-r.text-white.from-blue-500.to-purple-600.shadow-lg,
    main .bg-gradient-to-r.text-white.from-indigo-600.to-purple-600.shadow-xl,
    main #transactionModal .bg-gradient-to-r.from-indigo-600.to-purple-600,
    .ledger-hero {
        background-color: var(--navy);
        background-image:
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='60'%3E%3Cg fill='none' stroke='%23d9b768' stroke-opacity='.13'%3E%3Cpath d='M0 30Q30 0 60 30T120 30M0 30Q30 60 60 30T120 30M0 30Q30 15 60 30T120 30M0 30Q30 45 60 30T120 30'/%3E%3C/g%3E%3C/svg%3E"),
            linear-gradient(105deg, var(--navy) 20%, var(--navy-2));
        box-shadow: 0 10px 28px -14px rgba(10, 28, 51, .55);
    }

    .page-head { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin-bottom: 16px; padding: 22px 24px; border-radius: 22px; color: #fff; }
    .page-head > div:not(.ph-actions) { flex: 1; min-width: 0; }
    .page-head h1 { font-size: 24px; font-weight: 800; line-height: 1.5; }
    .page-head p { font-size: 14px; color: #b9c8d9; }
    .ph-ic { flex: none; display: grid; place-items: center; width: 48px; height: 48px; border-radius: 14px; border: 1px solid rgba(217, 183, 104, .45); color: var(--gold); }
    .ph-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-right: auto; }
    .ph-actions button { display: inline-flex; align-items: center; gap: 8px; min-height: 42px; padding: 8px 16px; border-radius: 11px; border: 1px solid rgba(255, 255, 255, .28); background: rgba(255, 255, 255, .1); color: #fff; font-size: 14px; font-weight: 700; white-space: nowrap; transition: background .2s; }
    .ph-actions button:hover { background: rgba(255, 255, 255, .2); }
    @media (max-width: 560px) { .page-head { padding: 18px; } .page-head h1 { font-size: 20px; } .ph-actions { width: 100%; } .ph-actions button { flex: 1; justify-content: center; } }

    /* ---------- القائمة العلوية ---------- */
    .app-nav { position: sticky; top: 0; z-index: 50; background: #fff; border-bottom: 1px solid var(--line); }
    .app-nav::before { content: ''; display: block; height: 3px; background: linear-gradient(90deg, var(--navy), var(--gold), var(--navy)); }
    .nav-link { display: inline-flex; align-items: center; gap: 7px; padding: 8px 12px; border-radius: 10px; font-size: 14.5px; font-weight: 600; color: var(--mute); white-space: nowrap; transition: color .2s, background .2s; }
    .nav-link:hover { color: var(--navy); background: var(--field); }
    .nav-link.on { color: var(--navy); background: #f7f1e1; }
    .nav-link.on svg { color: var(--gold-ink); }
    .user-menu { position: relative; }
    .user-menu .panel { position: absolute; left: 0; top: 100%; width: 230px; padding: 6px; background: #fff; border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 18px 40px -16px rgba(10, 28, 51, .35); opacity: 0; visibility: hidden; transform: translateY(4px); transition: .18s; }
    .user-menu:hover .panel, .user-menu:focus-within .panel { opacity: 1; visibility: visible; transform: none; }
    .menu-item { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 12px; border-radius: 9px; font-size: 14px; font-weight: 600; color: var(--ink); text-align: right; }
    .menu-item:hover { background: var(--field); }
    .menu-item.out { color: var(--danger); }
    .tab-bar { position: fixed; inset: auto 0 0; z-index: 40; display: flex; background: #fff; border-top: 1px solid var(--line); padding: 6px 6px calc(6px + env(safe-area-inset-bottom)); }
    .tab-bar a { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 5px 0; border-radius: 10px; font-size: 11.5px; font-weight: 600; color: var(--mute); }
    .tab-bar a.on { color: var(--navy); }
    .tab-bar a.on svg { color: var(--gold-ink); }
    @media (min-width: 768px) { .tab-bar { display: none; } }

    /* لكل أيقونة لونها، يظهر عند المرور (أو اللمس) مع خلفية خفيفة من نفس اللون */
    .app-nav a:has(.ic-home), .tab-bar a:has(.ic-home) { --ic: #2f7fd1; }
    :is(.app-nav, .tab-bar) a:has(.ic-pages) { --ic: #1d9a68; }
    :is(.app-nav, .tab-bar, #mobileMenuPopup) a:has(.ic-projects) { --ic: #d9822b; }
    :is(.app-nav, .tab-bar, .dash-actions) a:has(.ic-report) { --ic: #7a5bd0; }
    :is(.nav-link, .menu-item):has(.ic-user) { --ic: #2f7fd1; }
    :is(.menu-item, .dash-actions a):has(.ic-tag) { --ic: #c98a12; }
    .dash-actions a:has(.ic-projects) { --ic: #d9822b; }
    .menu-item:has(.ic-users) { --ic: #0f94a8; }
    .menu-item:has(.ic-user-add) { --ic: #1d9a68; }
    :is(.menu-item, .dash-actions a):has(.ic-key) { --ic: #c2418b; }
    .menu-item:has(.ic-logout) { --ic: var(--danger); }
    .dash-actions a:has(.ic-bolt) { --ic: #d9822b; }
    .dash-actions a:has(.ic-upload) { --ic: #1d9a68; }

    :is(.nav-link, .menu-item, .tab-bar a, .dash-actions a) svg { transition: color .2s, transform .35s cubic-bezier(.3, 1.7, .5, 1); }
    .app-nav nav .nav-link { position: relative; }
    .app-nav nav .nav-link::after { content: ''; position: absolute; inset: auto 12px 2px; height: 2.5px; border-radius: 9px; background: var(--ic, var(--gold)); transform: scaleX(0); transition: transform .3s cubic-bezier(.22, 1, .36, 1); }
    .app-nav nav .nav-link.on::after { background: var(--gold); transform: none; }
    @media (hover: hover) {
        :is(.nav-link, .menu-item, .tab-bar a, .dash-actions a):hover svg:not(.ic-down) { color: var(--ic, var(--navy)); transform: translateY(-2px) scale(1.14); }
        :is(.nav-link, .menu-item):hover { background: color-mix(in srgb, var(--ic, var(--navy)) 9%, #fff); }
        .app-nav nav .nav-link:hover::after { transform: none; }
        .user-menu:hover .ic-down { transform: rotate(180deg); }
        .app-nav a > img { transition: transform .35s cubic-bezier(.3, 1.7, .5, 1); }
        .app-nav a:hover > img { transform: rotate(-6deg) scale(1.08); }
    }
    :is(.nav-link, .menu-item, .tab-bar a, .dash-actions a):active svg { color: var(--ic, var(--navy)); }

    /* ---------- رسائل النظام ---------- */
    .flash { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; padding: 12px 14px; border-radius: 12px; border: 1px solid var(--line); border-right: 4px solid var(--c); background: #fff; font-size: 14.5px; font-weight: 600; }
    .flash svg { color: var(--c); flex: none; }
    .flash button { margin-right: auto; color: var(--mute); }
    .flash.ok { --c: var(--green); } .flash.bad { --c: var(--danger); } .flash.warn { --c: #c98a12; }

    .app-footer { margin-top: 28px; padding: 18px 0; border-top: 1px solid var(--line); font-size: 13px; color: var(--mute); }
    .app-footer > div { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 4px 16px; }
    .app-footer strong { color: var(--navy); font-weight: 700; }

    /* ---------- صفحات الإدارة: مكتوبة بأسماء Bootstrap وهو غير محمّل ---------- */
    main .row { display: flex; flex-wrap: wrap; gap: 14px; }
    main .row > * { flex: 1 1 260px; min-width: 0; }
    main .row > .col-12, main .row > .col-md-12 { flex-basis: 100%; }
    main .card { background: #fff; border: 1px solid var(--line); border-radius: 16px; overflow: hidden; }
    main .card-body { padding: 20px; }
    main .card-title { font-size: 18px; font-weight: 700; color: var(--navy); }
    main .card-text, main .text-muted { color: var(--mute); font-size: 14px; }
    main .card-header, main .bg-dark { background: var(--navy); color: #fff; padding: 14px 20px; font-weight: 700; font-size: 17px; }
    main > .card-header { border-radius: 16px 16px 0 0; }
    main > .card-body { background: #fff; border: 1px solid var(--line); border-top: 0; border-radius: 0 0 16px 16px; }
    main .alert:not(.bg-dark) { padding: 12px 16px; border-radius: 12px; margin-bottom: 14px; font-size: 14px; background: var(--field); }
    main .alert-success { background: #e9f7f0; color: #146c49; }
    main .alert-danger { background: #fdeeec; color: var(--danger); }
    main .alert-warning { background: #fdf6e3; color: #7a5a10; }
    main .table-responsive { overflow-x: auto; }
    main table.table { display: table; width: 100%; border-collapse: collapse; font-size: 14px; }
    main table.table th { padding: 11px 12px; background: var(--field); color: var(--mute); font-weight: 700; border-bottom: 1px solid var(--line); white-space: nowrap; }
    main table.table td { padding: 11px 12px; border-bottom: 1px solid var(--line); }
    main table.table tbody tr:hover { background: #fafcfd; }
    main table.table.text-center :is(th, td) { text-align: center; }
    main .form-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 700; }
    main :is(.form-control, .form-select) { width: 100%; min-height: 46px; padding: 9px 14px; font-size: 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--field); }
    main :is(.form-control, .form-select):focus { outline: 0; background: #fff; border-color: var(--navy-2); box-shadow: 0 0 0 3px rgba(20, 54, 92, .13); }
    main .is-invalid { border-color: var(--danger); }
    main .invalid-feedback { margin-top: 4px; font-size: 13px; color: var(--danger); }
    main .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 42px; padding: 8px 18px; border-radius: 11px; font-size: 14.5px; font-weight: 700; background: #e9eef4; color: var(--navy); transition: filter .2s; }
    main .btn:hover { filter: brightness(1.08); }
    main .btn-sm { min-height: 36px; padding: 5px 13px; font-size: 13px; }
    main .btn-primary { background: var(--navy); color: #fff; }
    main .btn-success { background: var(--green); color: #fff; }
    main .btn-danger { background: var(--danger); color: #fff; }
    main .w-100 { width: 100%; }
    main .mb-3 { margin-bottom: 14px; }
    main .btn-close::before { content: '×'; font-size: 20px; line-height: 1; }
    main .alert-dismissible { display: flex; justify-content: space-between; align-items: center; }
    main .modal { display: none; position: fixed; inset: 0; z-index: 200; background: rgba(10, 28, 51, .6); align-items: center; justify-content: center; padding: 16px; }
    main .modal.show { display: flex; }
    main .modal-content { width: min(480px, 92vw); background: #fff; border-radius: 16px; overflow: hidden; }
    main :is(.modal-header, .modal-body, .modal-footer) { padding: 16px 20px; }
    main :is(.modal-header, .modal-footer) { display: flex; justify-content: space-between; gap: 10px; }

    @media print { .app-nav, .tab-bar, .app-footer, .print-hide { display: none !important; } }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; } }
</style>
