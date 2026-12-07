<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="same-origin">
    <title>Masuk Admin — Danova Digital</title>
    <link rel="icon" type="image/png" href="/images/DanovaFavicon-192.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&family=Instrument+Sans:wght@400;600&display=swap">

    <style>
        @include('partials.brand-tokens')
        @include('partials.logo-styles')

        :root { --danger: #B91C1C; }
        * { box-sizing: border-box; margin: 0; }
        :focus-visible { outline: 3px solid var(--accent-2); outline-offset: 3px; }

        body {
            font: 400 16px/1.6 var(--body);
            color: var(--text);
            background: var(--paper);
            -webkit-font-smoothing: antialiased;
        }

        .login { min-height: 100svh; display: grid; grid-template-columns: minmax(0, 1.08fr) minmax(0, .92fr); }

        .panel {
            display: grid;
            align-content: center;
            justify-items: start;
            gap: clamp(22px, 3.5vw, 44px);
            padding: clamp(32px, 6vw, 88px);
            background-color: var(--navy);
            background-image: linear-gradient(#FFFFFF09 1px, transparent 1px), linear-gradient(90deg, #FFFFFF09 1px, transparent 1px);
            background-size: 44px 44px;
        }
        .panel .danova-logo { color: var(--white); }
        .panel .danova-sub { color: #BCCDEA; }
        .panel a { text-decoration: none; }
        .panel-preview { width: 100%; max-width: 640px; color: #DCE6F5; }
        .panel-preview img { display: block; width: 100%; height: auto; border: 1px solid #FFFFFF28; border-radius: 16px; }
        .panel-preview figcaption { margin-top: 10px; font-size: .9rem; }

        .side { display: grid; place-items: center; padding: 36px 20px; }
        .card {
            width: 100%;
            max-width: 460px;
            padding: clamp(24px, 4vw, 42px);
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 20px;
        }
        .mobile-brand { display: none; text-decoration: none; }
        .card h1 { font: 600 clamp(1.6rem, 3vw, 2.1rem)/1.2 var(--head); color: var(--ink); letter-spacing: -.025em; }
        .card .sub { margin: 8px 0 24px; color: var(--muted); }

        .alert { display: flex; gap: 10px; align-items: flex-start; padding: 12px 14px; border-radius: 12px; font-size: .92rem; margin-bottom: 20px; }
        .alert svg { flex: none; width: 18px; height: 18px; margin-top: 2px; }
        .alert-error { background: #FEF2F2; border: 1px solid #FECACA; color: var(--danger); }
        .alert-info { background: #EFF6FF; border: 1px solid #BFDBFE; color: var(--accent); }

        .field { margin-bottom: 18px; }
        .field label { display: block; font-weight: 600; font-size: .92rem; color: var(--ink); margin-bottom: 6px; }
        .control { position: relative; }
        .control input {
            width: 100%;
            min-height: 52px;
            padding: 12px 14px;
            font: 16px/1.4 var(--body);
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            transition: border-color .2s, box-shadow .2s;
        }
        .control input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 4px rgba(59, 130, 246, .15); }
        .control input[aria-invalid="true"] { border-color: #FCA5A5; }
        .control .with-toggle { padding-right: 52px; }
        .toggle {
            position: absolute; right: 4px; top: 50%; transform: translateY(-50%);
            width: 44px; height: 44px; display: grid; place-items: center;
            border: 0; background: none; color: var(--muted); cursor: pointer; border-radius: 10px;
        }
        .toggle:hover { color: var(--accent); }
        .toggle:focus-visible { outline: 2px solid var(--accent); }
        .toggle svg { width: 20px; height: 20px; }
        .caps { display: none; margin-top: 6px; font-size: .85rem; color: #B45309; }
        .caps.on { display: block; }

        .btn {
            width: 100%; min-height: 52px; margin-top: 8px;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            border: 0; border-radius: 12px; cursor: pointer;
            font: 600 1rem var(--body); color: #fff;
            background: var(--grad);
            transition: opacity .2s;
        }
        .btn:hover { opacity: .92; }
        .btn:focus-visible { outline: 3px solid #93C5FD; outline-offset: 2px; }
        .btn:disabled { opacity: .5; cursor: not-allowed; }
        .btn .spin { display: none; width: 18px; height: 18px; border: 2px solid rgba(255, 255, 255, .4); border-top-color: #fff; border-radius: 50%; animation: spin .7s linear infinite; }
        .btn.loading .spin { display: block; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .foot { margin-top: 22px; padding-top: 14px; border-top: 1px solid var(--line); }
        .foot a { display: inline-flex; align-items: center; min-height: 44px; color: var(--accent); text-decoration: none; font-size: .9rem; font-weight: 600; }
        .foot a:hover { text-decoration: underline; }

        @media (max-width: 820px) {
            .login { grid-template-columns: 1fr; }
            .panel { display: none; }
            .mobile-brand { display: inline-flex; margin-bottom: 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>
</head>

<body>
    <main class="login">
        <div class="panel">
            <a href="{{ route('landing') }}" aria-label="Danova Digital, ke beranda">
                @include('partials.danova-logo')
            </a>
            <figure class="panel-preview">
                <img src="{{ asset('images/showcase/kopergrosir-d.webp') }}" alt="Tampilan katalog di website Koper Grosir" width="1000" height="625">
                <figcaption>Koper Grosir, salah satu karya Danova Digital</figcaption>
            </figure>
        </div>

        <section class="side" aria-labelledby="login-title">
            <div class="card">
                <a href="{{ route('landing') }}" class="mobile-brand" aria-label="Danova Digital, ke beranda">
                    @include('partials.danova-logo')
                </a>
                <h1 id="login-title">Masuk ke admin</h1>
                <p class="sub">Kelola portofolio dan brief dari website Danova Digital.</p>

                @if (! $isConfigured)
                    <div class="alert alert-error" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                        <span>Login belum disiapkan. Isi <strong>ADMIN_USER</strong> dan <strong>ADMIN_PASSWORD</strong> di file .env server.</span>
                    </div>
                @endif

                @if ($errors->has('login'))
                    <div class="alert alert-error" role="alert" id="login-error">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                        <span>{{ $errors->first('login') }}</span>
                    </div>
                @elseif (session('status'))
                    <div class="alert alert-info" role="status">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" id="login-form">
                    @csrf
                    <div class="field">
                        <label for="username">Username</label>
                        <div class="control">
                            <input type="text" id="username" name="username" value="{{ old('username') }}"
                                autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="100" required
                                @if ($errors->has('login')) aria-invalid="true" aria-describedby="login-error" @endif
                                @if (! old('username')) autofocus @endif>
                        </div>
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <div class="control">
                            <input type="password" id="password" name="password" class="with-toggle"
                                autocomplete="current-password" maxlength="200" required
                                @if ($errors->has('login')) aria-invalid="true" aria-describedby="login-error" @endif
                                @if (old('username')) autofocus @endif>
                            <button type="button" class="toggle" id="toggle-password" aria-label="Tampilkan password" aria-pressed="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.06 12.35a1 1 0 0 1 0-.7 10.75 10.75 0 0 1 19.88 0 1 1 0 0 1 0 .7 10.75 10.75 0 0 1-19.88 0"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        <p class="caps" id="caps" role="status">Caps Lock sedang aktif.</p>
                    </div>
                    <button class="btn" type="submit" id="login-submit" @disabled(! $isConfigured)>
                        <span class="spin" aria-hidden="true"></span>
                        <span>Masuk</span>
                    </button>
                </form>

                <div class="foot">
                    <a href="{{ route('landing') }}">Ke website</a>
                </div>
            </div>
        </section>
    </main>

    <script>
        (function () {
            var pw = document.getElementById('password');
            var toggle = document.getElementById('toggle-password');
            var caps = document.getElementById('caps');
            var form = document.getElementById('login-form');
            var submit = document.getElementById('login-submit');

            toggle.addEventListener('click', function () {
                var show = pw.type === 'password';
                pw.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', String(show));
                toggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                pw.focus();
            });

            ['keydown', 'keyup'].forEach(function (evt) {
                pw.addEventListener(evt, function (e) {
                    if (e.getModifierState) caps.classList.toggle('on', e.getModifierState('CapsLock'));
                });
            });

            form.addEventListener('submit', function () {
                pw.type = 'password';
                submit.disabled = true;
                submit.classList.add('loading');
            });
        })();
    </script>
</body>

</html>
