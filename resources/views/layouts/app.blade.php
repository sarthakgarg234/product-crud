<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Product Manager')</title>
    @include('partials.favicon')

    {{-- Theme aur sidebar ki saved state pehle hi set karo taaki page flash na kare --}}
    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
        if (localStorage.getItem('sidebar') === 'collapsed') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --page-bg: #f4f6fb;
            --soft-bg: #eef0ff;
            --card-shadow: 0 4px 24px rgba(20, 20, 60, .06);
            --sidebar-w: 260px;
            --sidebar-bg: #1b1d3a;
            --sidebar-text: #b9bce0;
        }
        [data-bs-theme="dark"] {
            --page-bg: #0f1220;
            --soft-bg: #2a2d4d;
            --card-shadow: 0 4px 24px rgba(0, 0, 0, .45);
            --sidebar-bg: #14162b;
        }

        body { font-family: 'Inter', 'Noto Sans Devanagari', sans-serif; background: var(--page-bg); }
        .app-card { border: 0; border-radius: 1rem; box-shadow: var(--card-shadow); }
        .btn-primary { background: linear-gradient(135deg, #6366f1, #8b5cf6); border: 0; }
        .btn-primary:hover, .btn-primary:focus { opacity: .92; background: linear-gradient(135deg, #6366f1, #8b5cf6); }
        .table thead th {
            font-size: .75rem; text-transform: uppercase;
            letter-spacing: .05em; color: var(--bs-secondary-color);
        }
        .table td { vertical-align: middle; }
        .form-control, .form-select { border-radius: .6rem; padding: .6rem .9rem; }
        .form-control:focus, .form-select:focus {
            border-color: #8b5cf6; box-shadow: 0 0 0 .2rem rgba(139,92,246,.15);
        }

        .avatar {
            width: 44px; height: 44px; border-radius: .7rem;
            background: var(--soft-bg); color: #8b8ff5;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 700; flex-shrink: 0;
        }

        /* Product images: poori image dikhe, crop na ho */
        .thumb, .img-preview {
            object-fit: contain; background: #fff;
            border: 1px solid var(--bs-border-color); padding: 2px; flex-shrink: 0;
        }
        .thumb { width: 44px; height: 44px; border-radius: .7rem; }
        .img-preview { width: 90px; height: 90px; border-radius: .75rem; }
        .show-img-wrap {
            background: #fff; border: 1px solid var(--bs-border-color);
            border-radius: 1rem; padding: 1rem;
            display: flex; align-items: center; justify-content: center;
        }
        .show-img { max-width: 100%; max-height: 340px; width: auto; height: auto; object-fit: contain; }

        .stat-icon {
            width: 52px; height: 52px; border-radius: .9rem; font-size: 1.5rem;
            display: inline-flex; align-items: center; justify-content: center;
        }
        #productTable { transition: opacity .2s; }

        /* ---------- Image gallery ---------- */
        .dropzone {
            border: 2px dashed var(--bs-border-color); border-radius: 1rem;
            padding: 1.5rem 1rem; text-align: center; cursor: pointer;
            background: var(--bs-tertiary-bg); color: var(--bs-secondary-color);
            transition: border-color .15s, background .15s;
        }
        .dropzone:hover, .dropzone:focus-visible, .dropzone.dz-active {
            border-color: #8b5cf6; background: var(--soft-bg); outline: 0;
        }
        .dropzone.is-invalid { border-color: var(--bs-danger); }
        .gal-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: .75rem; }
        .gal-tile {
            position: relative; overflow: hidden;
            border: 1px solid var(--bs-border-color); border-radius: .8rem; background: var(--bs-body-bg);
        }
        .gal-tile img { display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: contain; background: #fff; }
        .gal-tile.removed img { opacity: .3; filter: grayscale(1); }
        .gal-main, .gal-remove-check {
            display: flex; align-items: center; gap: .4rem;
            margin: 0; padding: .35rem .6rem; font-size: .8rem; cursor: pointer;
        }
        .gal-remove-check { border-top: 1px solid var(--bs-border-color); color: var(--bs-danger); }
        .gal-remove {
            position: absolute; top: .35rem; right: .35rem;
            background-color: #fff; border-radius: 50%; padding: .35rem; opacity: .9;
        }
        .contents { display: contents; }
        .crop-stage { max-height: 60vh; background: #111; border-radius: .75rem; overflow: hidden; }
        .crop-stage img { display: block; max-width: 100%; }
        .gallery-thumb {
            width: 64px; height: 64px; padding: 2px; cursor: pointer;
            border: 2px solid var(--bs-border-color); border-radius: .7rem; background: #fff;
        }
        .gallery-thumb img { display: block; width: 100%; height: 100%; object-fit: contain; }
        .gallery-thumb.active { border-color: #8b5cf6; }

        /* ---------- Sidebar (WordPress style) ---------- */
        .sidebar {
            position: fixed; top: 0; bottom: 0; left: 0;
            width: var(--sidebar-w);
            background: var(--sidebar-bg); color: var(--sidebar-text);
            display: flex; flex-direction: column;
            overflow-y: auto; z-index: 1040;
            transform: translateX(-100%); transition: transform .25s ease, width .2s ease;
        }
        .sidebar.open { transform: none; }
        .sidebar-backdrop {
            position: fixed; inset: 0; background: rgba(0, 0, 0, .5);
            z-index: 1039; display: none;
        }
        .sidebar-backdrop.show { display: block; }

        .side-brand {
            display: flex; align-items: center; gap: .75rem;
            padding: 1.1rem 1.25rem; color: #fff; font-weight: 700; font-size: 1.1rem;
            text-decoration: none; border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .side-brand-icon {
            width: 36px; height: 36px; border-radius: .6rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: inline-flex; align-items: center; justify-content: center;
        }
        .side-heading {
            font-size: .68rem; text-transform: uppercase; letter-spacing: .08em;
            color: #7c80ad; padding: 1.1rem 1.25rem .35rem;
        }
        .side-link {
            display: flex; align-items: center; gap: .75rem;
            padding: .6rem 1.25rem; color: var(--sidebar-text);
            text-decoration: none; font-weight: 500; font-size: .92rem;
            border-left: 3px solid transparent;
        }
        .side-link i { font-size: 1.1rem; width: 1.25rem; text-align: center; }
        .side-link:hover { background: rgba(255,255,255,.06); color: #fff; }
        .side-link.active {
            background: rgba(99, 102, 241, .22); color: #fff; border-left-color: #8b5cf6;
        }
        .side-user {
            display: flex; align-items: center; gap: .75rem;
            padding: 1rem 1.25rem; text-decoration: none; color: var(--sidebar-text);
            border-top: 1px solid rgba(255,255,255,.08);
        }
        .side-user:hover { background: rgba(255,255,255,.06); }
        .side-avatar { background: rgba(255,255,255,.12); color: #fff; width: 38px; height: 38px; }

        .app-main { min-height: 100vh; display: flex; flex-direction: column; transition: margin-left .2s ease; }
        .app-main > main { flex: 1 0 auto; }
        .app-footer { border-top: 1px solid var(--bs-border-color); background: var(--bs-body-bg); }
        .topbar {
            position: sticky; top: 0; z-index: 1030;
            background: var(--bs-body-bg); border-bottom: 1px solid var(--bs-border-color);
        }
        .content-inner { max-width: 1280px; margin: 0 auto; }

        @media (min-width: 992px) {
            .sidebar { transform: none; }
            .app-main { margin-left: var(--sidebar-w); }
            .sidebar-backdrop { display: none !important; }
        }

        /* ---------- Table scrollbar (hamesha dikhe) ---------- */
        .table-responsive { overflow-x: auto; }
        .table-responsive > .table { min-width: 600px; }

        .table-responsive::-webkit-scrollbar { height: 10px; }
        .table-responsive::-webkit-scrollbar-track { background: var(--bs-tertiary-bg); border-radius: 10px; }
        .table-responsive::-webkit-scrollbar-thumb { background: #8b8ff5; border-radius: 10px; }
        .table-responsive::-webkit-scrollbar-thumb:hover { background: #6366f1; }

        /* Firefox */
        @supports not selector(::-webkit-scrollbar) {
            .table-responsive { scrollbar-width: thin; scrollbar-color: #8b8ff5 transparent; }
        }

        /* ---------- Collapse button ---------- */
        button.side-link {
            background: none; border: 0; border-left: 3px solid transparent;
            width: 100%; text-align: left;
        }
        .collapse-btn i { transition: transform .2s ease; }

        /* ---------- Collapsed sidebar ka hover flyout ---------- */
        .side-flyout {
            position: fixed; left: var(--sidebar-w); z-index: 1045;
            display: none; align-items: center; gap: .6rem;
            padding: 0 1rem;
            background: #2e3166; color: #fff;
            font-size: .9rem; font-weight: 600; white-space: nowrap;
            border-radius: 0 .5rem .5rem 0;
            box-shadow: 8px 8px 24px rgba(0, 0, 0, .25);
            pointer-events: none;
        }
        .side-flyout.show { display: flex; }

        @media (max-width: 991.98px) {
            .side-flyout { display: none !important; }
        }

        /* ---------- Collapsed sidebar (sirf desktop par) ---------- */
        @media (min-width: 992px) {
            html.sidebar-collapsed { --sidebar-w: 72px; }

            html.sidebar-collapsed .side-brand { justify-content: center; padding-left: 0; padding-right: 0; }

            /* Labels, badge, brand ka text aur user ka naam chhupao */
            html.sidebar-collapsed .side-brand > span:not(.side-brand-icon),
            html.sidebar-collapsed .side-link > span,
            html.sidebar-collapsed .side-user > div { display: none; }

            /* Section ke heading ki jagah patli line */
            html.sidebar-collapsed .side-heading {
                font-size: 0; padding: 0; margin: .75rem 1rem;
                border-top: 1px solid rgba(255, 255, 255, .1);
            }

            html.sidebar-collapsed .side-link { justify-content: center; padding-left: 0; padding-right: 0; }
            html.sidebar-collapsed .side-user { justify-content: center; padding-left: 0; padding-right: 0; }
            html.sidebar-collapsed .collapse-btn i { transform: rotate(180deg); }
        }
    </style>
</head>
<body>

@php
    $trashCount = \App\Models\Product::onlyTrashed()->count();

    // [label, icon, route name, active route patterns, badge]
    $menu = [
        __('Main') => [
            [__('Dashboard'), 'bi-speedometer2', 'dashboard', ['dashboard'], null],
        ],
        __('Inventory') => [
            [__('All Products'), 'bi-grid', 'products.index', ['products.index', 'products.show', 'products.edit'], null],
            [__('Add Product'), 'bi-plus-circle', 'products.create', ['products.create'], null],
            [__('Categories'), 'bi-tags', 'categories.index', ['categories.*'], null],
            [__('Trash'), 'bi-trash3', 'trash.index', ['trash.*'], $trashCount],
        ],
        __('System') => [
            [__('Activity Log'), 'bi-clock-history', 'activity.index', ['activity.*'], null],
            [__('Settings'), 'bi-gear', 'settings.edit', ['settings.*'], null],
        ],
    ];

    if (auth()->user()->can('manage-users')) {
        $menu[__('Administration')] = [
            [__('Users'), 'bi-people', 'users.index', ['users.index', 'users.show', 'users.edit'], null],
            [__('Add User'), 'bi-person-plus', 'users.create', ['users.create'], null],
        ];
    }

    // Browser JS ke liye current bhasha ke translations (English me khali)
    $jsLang = app()->getLocale() === 'en'
        ? []
        : app('translator')->getLoader()->load(app()->getLocale(), '*', '*');
@endphp

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="side-brand">
        <span class="side-brand-icon"><i class="bi bi-box-seam"></i></span>
        <span>Product Manager</span>
    </a>

    <nav class="flex-grow-1 pb-3">
        @foreach ($menu as $section => $items)
            <div class="side-heading">{{ $section }}</div>
            @foreach ($items as [$label, $icon, $route, $patterns, $badge])
                <a href="{{ route($route) }}"
                   data-label="{{ $label }}" @if ($badge) data-badge="{{ $badge }}" @endif
                   class="side-link {{ request()->routeIs(...$patterns) ? 'active' : '' }}">
                    <i class="bi {{ $icon }}"></i>
                    <span>{{ $label }}</span>
                    @if ($badge)
                        <span class="badge rounded-pill bg-light text-dark ms-auto">{{ $badge }}</span>
                    @endif
                </a>
            @endforeach
        @endforeach
    </nav>

    <button type="button" class="side-link collapse-btn d-none d-lg-flex" id="collapseToggle"
            data-label="{{ __('Collapse menu') }}">
        <i class="bi bi-arrow-left-circle"></i>
        <span>{{ __('Collapse menu') }}</span>
    </button>

    <a href="{{ route('profile.edit') }}" class="side-user" data-label="{{ auth()->user()->name }}">
        <span class="avatar side-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        <div class="lh-sm overflow-hidden">
            <div class="fw-semibold text-white text-truncate">{{ auth()->user()->name }}</div>
            <small>{{ auth()->user()->is_admin ? __('Administrator') : __('User') }}</small>
        </div>
    </a>
</aside>

<div class="side-flyout" id="sideFlyout"></div>

<div class="app-main">
    <header class="topbar d-flex align-items-center gap-2 px-3 px-md-4 py-2">
        <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggle" type="button">
            <i class="bi bi-list fs-5"></i>
        </button>
        <span class="fw-semibold d-lg-none">Product Manager</span>

        <div class="ms-auto d-flex align-items-center gap-2">
            <button type="button" id="openSearch" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-search"></i>
                <span class="d-none d-md-inline text-muted">{{ __('Search...') }}</span>
                <kbd class="d-none d-md-inline">Ctrl K</kbd>
            </button>

            {{-- Language switcher --}}
            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown"
                        title="{{ __('Language') }}">
                    <i class="bi bi-translate"></i>
                    <span class="d-none d-sm-inline">{{ app()->getLocale() === 'hi' ? 'हिन्दी' : 'English' }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item {{ app()->getLocale() === 'en' ? 'active' : '' }}"
                           href="{{ route('lang.switch', 'en') }}">English</a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ app()->getLocale() === 'hi' ? 'active' : '' }}"
                           href="{{ route('lang.switch', 'hi') }}">हिन्दी</a>
                    </li>
                </ul>
            </div>

            <button id="themeToggle" class="btn btn-outline-secondary btn-sm" type="button"
                    title="{{ __('Toggle dark mode') }}"></button>

            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i>
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="px-3 py-2 small text-muted">{{ auth()->user()->email }}</li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person-gear me-1"></i> {{ __('Profile') }}
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-1"></i> {{ __('Logout') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <main class="p-3 p-md-4 p-xl-5">
        <div class="content-inner">
            @yield('content')
        </div>
    </main>

    <footer class="app-footer px-3 px-md-4 py-3">
        <div class="content-inner d-flex flex-column flex-sm-row justify-content-between align-items-center gap-1">
            <small class="text-muted">&copy; {{ date('Y') }} Product Manager. {{ __('All rights reserved.') }}</small>
            <small class="text-muted">{{ __('Built with Laravel') }}</small>
        </div>
    </footer>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3" id="toastContainer" style="z-index: 2000;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    window.csrf = document.querySelector('meta[name="csrf-token"]').content;

    // ---------- Translations (JS ke liye) ----------
    window.i18n = @json((object) $jsLang);

    // t('Some text') ya t('Hello :p0', { p0: 'Sam' })
    window.t = function (key, replace = {}) {
        let text = (window.i18n && window.i18n[key]) || key;
        Object.keys(replace).forEach(k => { text = text.split(':' + k).join(replace[k]); });
        return text;
    };

    // ---------- Sidebar (mobile) ----------
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    function setSidebar(open) {
        sidebar.classList.toggle('open', open);
        backdrop.classList.toggle('show', open);
    }
    document.getElementById('sidebarToggle').addEventListener('click', () =>
        setSidebar(!sidebar.classList.contains('open')));
    backdrop.addEventListener('click', () => setSidebar(false));
    sidebar.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setSidebar(false)));

    // ---------- Sidebar collapse + hover flyout (desktop) ----------
    const collapseBtn = document.getElementById('collapseToggle');
    const flyout = document.getElementById('sideFlyout');
    const htmlEl = document.documentElement;

    const isCollapsed = () =>
        htmlEl.classList.contains('sidebar-collapsed') && window.innerWidth >= 992;

    function showFlyout(el) {
        if (!isCollapsed() || !el.dataset.label) return;

        flyout.replaceChildren();

        const text = document.createElement('span');
        text.textContent = el.dataset.label;
        flyout.appendChild(text);

        if (el.dataset.badge) {
            const badge = document.createElement('span');
            badge.className = 'badge rounded-pill bg-light text-dark';
            badge.textContent = el.dataset.badge;
            flyout.appendChild(badge);
        }

        const rect = el.getBoundingClientRect();
        flyout.style.top = rect.top + 'px';
        flyout.style.height = rect.height + 'px';
        flyout.classList.add('show');
    }

    function hideFlyout() {
        flyout.classList.remove('show');
    }

    sidebar.querySelectorAll('[data-label]').forEach(el => {
        el.addEventListener('mouseenter', () => showFlyout(el));
        el.addEventListener('mouseleave', hideFlyout);
        el.addEventListener('focus', () => showFlyout(el));
        el.addEventListener('blur', hideFlyout);
    });
    sidebar.addEventListener('scroll', hideFlyout);
    window.addEventListener('resize', hideFlyout);

    function setCollapsed(collapsed) {
        htmlEl.classList.toggle('sidebar-collapsed', collapsed);
        localStorage.setItem('sidebar', collapsed ? 'collapsed' : 'expanded');
        collapseBtn.dataset.label = collapsed ? t('Expand menu') : t('Collapse menu');

        hideFlyout();
        if (collapsed && collapseBtn.matches(':hover')) showFlyout(collapseBtn);
    }

    setCollapsed(htmlEl.classList.contains('sidebar-collapsed'));

    collapseBtn.addEventListener('click', () =>
        setCollapsed(!htmlEl.classList.contains('sidebar-collapsed')));

    // ---------- Toast ----------
    window.showToast = function (message, type = 'success') {
        const icons = {
            success: 'bi-check-circle-fill',
            danger: 'bi-exclamation-triangle-fill',
            info: 'bi-info-circle-fill',
        };
        const el = document.createElement('div');
        el.className = `toast align-items-center text-bg-${type} border-0`;
        el.setAttribute('role', 'alert');
        el.innerHTML = `
            <div class="d-flex">
                <div class="toast-body"><i class="bi ${icons[type] || icons.info} me-2"></i><span class="msg"></span></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>`;
        el.querySelector('.msg').textContent = t(message);
        document.getElementById('toastContainer').appendChild(el);
        new bootstrap.Toast(el, { delay: 3500 }).show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
    };

    // ---------- SweetAlert (dark mode aur bhasha ke saath) ----------
    window.confirmDelete = function (text = "This can't be undone.", confirmText = 'Yes, delete it') {
        const dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        return Swal.fire({
            title: t('Are you sure?'),
            text: t(text),
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: t(confirmText),
            cancelButtonText: t('Cancel'),
            reverseButtons: true,
            background: dark ? '#1e2235' : '#ffffff',
            color: dark ? '#e5e7eb' : '#212529',
        });
    };

    // Koi bhi form jisme class "js-confirm-delete" ho, uspar SweetAlert confirm aayega
    document.addEventListener('submit', async (e) => {
        const form = e.target.closest('form.js-confirm-delete');
        if (!form) return;
        e.preventDefault();
        const result = await confirmDelete(form.dataset.text || undefined);
        if (result.isConfirmed) form.submit();
    });

    // ---------- Dark mode ----------
    const root = document.documentElement;
    const themeBtn = document.getElementById('themeToggle');

    function applyTheme(theme) {
        root.setAttribute('data-bs-theme', theme);
        localStorage.setItem('theme', theme);
        themeBtn.innerHTML = theme === 'dark'
            ? '<i class="bi bi-sun"></i>'
            : '<i class="bi bi-moon-stars"></i>';
        window.dispatchEvent(new Event('themechange'));
    }
    applyTheme(root.getAttribute('data-bs-theme'));
    themeBtn.addEventListener('click', () => {
        applyTheme(root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
    });

    // ---------- Flash messages ko toast me dikhao ----------
    @if (session('success'))
        showToast(@json(session('success')), 'success');
    @endif
    @if (session('error'))
        showToast(@json(session('error')), 'danger');
    @endif
    @if ($errors->any())
        showToast('Please fix the errors and try again.', 'danger');
    @endif
</script>

@include('partials.global-search')
@include('partials.idle-timeout')
@include('partials.network-status')

@stack('scripts')
</body>
</html>
