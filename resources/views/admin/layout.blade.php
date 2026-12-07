<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="icon" type="image/png" href="/images/DanovaFavicon-192.png" />
    <link rel="apple-touch-icon" href="/images/DanovaFavicon-192.png" />

    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#2454A5">
    <title>@yield('title', 'Admin — Danova')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        @include('partials.brand-tokens')
        @include('partials.logo-styles')

        :root {
            --primary: var(--accent);
            --primary-hover: var(--accent-dark);
            --primary-light: var(--accent-soft);
            --surface: var(--paper);
            --black: var(--ink);
            --dark-gray: var(--text);
            --medium-gray: var(--muted);
            --light-gray: var(--line);
            --bg-gray: var(--paper);
            --sidebar-width: 248px;
            --header-height: 76px;
            --radius: 20px;
            --radius-sm: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--body);
            background: var(--bg-gray);
            color: var(--black);
            line-height: 1.6;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .card-title {
            font-family: var(--head);
            font-weight: 600;
            letter-spacing: -0.025em;
            color: var(--black);
        }

        strong, b, th, dt, summary { font-weight: 600; }
        :focus-visible { outline: 3px solid var(--accent-2); outline-offset: 3px; }

        /* Layout */
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: min(var(--sidebar-width), 100%);
            background: var(--navy);
            color: #E1EAFA;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            min-height: var(--header-height);
            padding: 16px 24px;
            border-bottom: 1px solid #FFFFFF24;
        }

        .brand { display: inline-flex; text-decoration: none; }
        .sidebar .danova-logo { color: var(--white); }
        .sidebar .danova-sub { color: #BCCDEA; }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
        }

        .nav-section {
            margin-bottom: 24px;
        }

        .nav-section-title {
            font-size: 12px;
            font-weight: 600;
            color: #BCCDEA;
            margin-bottom: 8px;
            padding: 0 12px;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            color: #E1EAFA;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .nav-link:hover { background: #FFFFFF15; color: var(--white); }

        .nav-link[aria-current] {
            background: #224679;
            color: var(--white);
            font-weight: 600;
        }

        .nav-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid #FFFFFF24;
            display: grid;
            gap: 8px;
        }

        .sidebar-footer .btn {
            width: 100%;
            color: #E1EAFA;
            background: transparent;
            border-color: #FFFFFF3D;
        }

        .sidebar-footer .btn:hover { background: #FFFFFF15; color: var(--white); }

        /* Main Content */
        .main-content {
            flex: 1;
            min-width: 0;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .header {
            min-height: var(--header-height);
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px clamp(20px, 3vw, 42px);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .mobile-sidebar-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            border: 1px solid var(--light-gray);
            background: var(--white);
            color: var(--black);
            cursor: pointer;
            flex-shrink: 0;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(20, 39, 70, 0.35);
            z-index: 90;
        }

        .sidebar-backdrop.is-open {
            display: block;
        }

        .header-title h1 {
            font-size: clamp(1.2rem, 2.3vw, 1.65rem);
            line-height: 1.25;
        }

        .header-subtitle {
            font-size: 13px;
            color: var(--medium-gray);
            margin-top: 2px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Content Area */
        .content {
            flex: 1;
            padding: clamp(20px, 3vw, 42px);
            max-width: 1440px;
            margin-inline: auto;
            width: 100%;
        }

        /* Card */
        .card {
            background: var(--white);
            border: 1px solid var(--light-gray);
            border-radius: var(--radius);
            padding: 0;
            overflow-x: auto;
            width: 100%;
        }

        [class*="grid"] > .card + .card { margin-top: 0; }
        .project-form { max-width: 880px; }
        .form-section { background: var(--white); border: 1px solid var(--light-gray); border-radius: var(--radius); padding: 28px; margin-bottom: 20px; }
        .form-section > h2 { font-size: 17px; margin-bottom: 20px; }
        .form-section .field:last-child { margin-bottom: 0; }
        code { font-family: ui-monospace, Menlo, monospace; font-size: .92em; background: var(--surface); padding: 1px 6px; border-radius: 6px; }
        .card+.card {
            margin-top: 24px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 24px;
            margin-bottom: 0;
        }

        .card>*:not(table) {
            padding: 24px;
        }

        .card>table {
            margin: 0;
            width: 100%;
            min-width: 100%;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
        }

        .muted {
            color: var(--medium-gray);
            font-size: 13px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--light-gray);
            background: var(--white);
            color: var(--dark-gray);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
            white-space: nowrap;
        }

        .btn:hover {
            background: var(--surface);
            border-color: #BBD4F2;
        }

        .btn-primary {
            background: var(--grad);
            color: var(--white);
            border-color: transparent;
        }

        .btn-primary:hover {
            background: var(--accent-dark);
            border-color: transparent;
        }

        .btn-danger {
            background: #fff;
            border-color: #f1c0c0;
            color: #b42318;
        }

        .btn-danger:hover {
            background: #FEF2F2;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        /* Table */
        table {
            width: 100%;
            min-width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            table-layout: auto;
        }

        th,
        td {
            text-align: left;
            padding: 16px 24px;
            border-bottom: 1px solid var(--light-gray);
            vertical-align: middle;
        }

        th {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--medium-gray);
            background: var(--surface);
            padding: 12px 24px;
        }

        tbody tr:hover td {
            background: var(--bg-gray);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .row-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Forms */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .field {
            margin-bottom: 20px;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: var(--dark-gray);
            display: block;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="url"],
        textarea,
        select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--light-gray);
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 14px;
            color: var(--black);
            background: var(--white);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(36, 84, 165, 0.12);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            color: var(--dark-gray);
        }

        .help {
            font-size: 12px;
            color: var(--medium-gray);
            margin-top: 6px;
        }

        .errors {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .pill {
            display: inline-flex;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: var(--primary-light);
            color: var(--primary);
        }

        /* Empty State */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 48px 24px;
        }

        .empty-state-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .empty-state-title {
            font-family: var(--head);
            font-size: 16px;
            font-weight: 600;
            color: var(--black);
            margin-bottom: 6px;
        }

        .empty-state-desc {
            font-size: 14px;
            color: var(--medium-gray);
            max-width: 38ch;
            line-height: 1.55;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                visibility: hidden;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
            }

            .sidebar.is-open {
                visibility: visible;
                transform: translateX(0);
            }

            .mobile-sidebar-toggle {
                display: inline-flex;
            }

            .main-content {
                margin-left: 0;
                min-width: 0;
            }

            .content {
                padding: 16px;
            }

            .card-header,
            .card > *:not(table) {
                padding: 16px;
            }

            th,
            td {
                padding: 12px 14px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .header {
                height: auto;
                min-height: 64px;
                padding: 12px 16px;
                flex-wrap: wrap;
                gap: 10px;
            }

            .header-title h1 {
                font-size: 17px;
            }

            .header-actions {
                flex-wrap: wrap;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
        }
    </style>
</head>

<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <a class="brand" href="{{ route('admin.dashboard') }}">
                    @include('partials.danova-logo')
                </a>
            </div>

            <nav class="sidebar-nav" aria-label="Navigasi admin">
                <div class="nav-section">
                    <div class="nav-section-title">Operasional</div>
                    <div class="nav-links">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link" @if (request()->routeIs('admin.dashboard')) aria-current="true" @endif>
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Dashboard
                        </a>
                        <a href="{{ route('admin.leads.index') }}" class="nav-link" @if (request()->routeIs('admin.leads.*')) aria-current="true" @endif>
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            Brief masuk
                        </a>
                        <a href="{{ route('admin.documents.index') }}" class="nav-link" @if (request()->routeIs('admin.documents.*')) aria-current="true" @endif>
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.707.293V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Dokumen PDF
                        </a>
                    </div>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Konten website</div>
                    <div class="nav-links">
                        <a href="{{ route('admin.projects.index') }}" class="nav-link" @if (request()->routeIs('admin.projects.*')) aria-current="true" @endif>
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Portofolio
                        </a>
                        <a href="{{ route('admin.testimonials.index') }}" class="nav-link" @if (request()->routeIs('admin.testimonials.*')) aria-current="true" @endif>
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            Testimoni
                        </a>
                        <a href="{{ route('admin.faqs.index') }}" class="nav-link" @if (request()->routeIs('admin.faqs.*')) aria-current="true" @endif>
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            FAQ
                        </a>
                    </div>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Pengaturan</div>
                    <div class="nav-links">
                        <a href="{{ route('admin.settings.index') }}" class="nav-link" @if (request()->routeIs('admin.settings.*')) aria-current="true" @endif>
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Pengaturan
                        </a>
                    </div>
                </div>
            </nav>

            <div class="sidebar-footer">
                <a href="{{ route('landing') }}" class="btn btn-sm" target="_blank" rel="noreferrer noopener">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    Lihat Website
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <div class="header-left">
                    <button type="button" class="mobile-sidebar-toggle" id="sidebarToggle" aria-label="Buka menu admin" aria-expanded="false" aria-controls="adminSidebar">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div class="header-title">
                        <h1>@yield('header-title', 'Dashboard')</h1>
                        @hasSection('header-subtitle')
                        <div class="header-subtitle">@yield('header-subtitle')</div>
                        @endif
                    </div>
                </div>
                <div class="header-actions">
                    @yield('header-actions')
                </div>
            </header>

            <div class="content">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toggle = document.getElementById('sidebarToggle');
            var sidebar = document.getElementById('adminSidebar');
            var backdrop = document.getElementById('sidebarBackdrop');
            if (!toggle || !sidebar || !backdrop) return;

            function setOpen(open) {
                sidebar.classList.toggle('is-open', open);
                backdrop.classList.toggle('is-open', open);
                toggle.setAttribute('aria-expanded', String(open));
                toggle.setAttribute('aria-label', open ? 'Tutup menu admin' : 'Buka menu admin');

                if (open) sidebar.querySelector('a').focus();
                else if (sidebar.contains(document.activeElement)) toggle.focus();
            }

            toggle.addEventListener('click', function () {
                setOpen(!sidebar.classList.contains('is-open'));
            });

            backdrop.addEventListener('click', function () {
                setOpen(false);
            });

            window.matchMedia('(max-width: 768px)').addEventListener('change', function () {
                setOpen(false);
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setOpen(false);
            });
        });
    </script>
</body>

</html>
