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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Instrument+Sans:wght@400;600&display=swap">

    <style>
        @include('partials.logo-styles')

        :root {
            --ink: #0F1E3A;
            --text: #475569;
            --muted: #64748B;
            --accent: #2454A5;
            --accent-2: #3B82F6;
            --line: #DCE6F5;
            --paper: #F5F8FE;
            --navy: #0B1A36;
            --danger: #B91C1C;
        }

        * { box-sizing: border-box; margin: 0; }

        body {
            min-height: 100vh;
            font: 400 16px/1.6 'Instrument Sans', system-ui, sans-serif;
            color: var(--text);
            background: var(--paper);
            -webkit-font-smoothing: antialiased;
        }

        .login { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; }

        /* Brand panel */
        .panel {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px clamp(32px, 5vw, 72px);
            background: linear-gradient(150deg, #0B1A36 0%, #173E80 70%, #2454A5 100%);
            color: #C9D7EF;
        }
        .panel::before, .panel::after { content: ''; position: absolute; border-radius: 50%; border: 60px solid rgba(255, 255, 255, .04); }
        .panel::before { width: 460px; height: 460px; right: -180px; top: -160px; }
        .panel::after { width: 360px; height: 360px; left: -140px; bottom: -160px; }
        .panel > * { position: relative; z-index: 1; }
        .panel .danova-logo { color: #fff; }
        .panel .danova-sub { color: #9FB2D3; }
        .panel h1 { font: 600 clamp(1.8rem, 3vw, 2.5rem)/1.2 'Poppins', sans-serif; color: #fff; max-width: 16ch; letter-spacing: -.01em; }
        .panel p { margin-top: 16px; max-width: 34ch; font-size: 1.05rem; }
        .panel ul { list-style: none; padding: 0; margin-top: 32px; display: grid; gap: 12px; }
        .panel li { display: flex; align-items: center; gap: 12px; font-size: .95rem; color: #E2EAF8; }
        .panel li svg { flex: none; width: 20px; height: 20px; color: #9CC0FF; }
        .panel small { font-size: .85rem; color: #8DA2C6; }

        /* Form side */
        .side { display: grid; place-items: center; padding: 48px 24px; }
        .card { width: 100%; max-width: 400px; }
        .card .danova-logo { display: none; margin-bottom: 32px; }
        .card h2 { font: 600 1.6rem/1.25 'Poppins', sans-serif; color: var(--ink); }
        .card .sub { margin: 6px 0 28px; color: var(--muted); }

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
            font: 16px/1.4 'Instrument Sans', system-ui, sans-serif;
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
            font: 600 1rem 'Instrument Sans', system-ui, sans-serif; color: #fff;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            transition: opacity .2s;
        }
        .btn:hover { opacity: .92; }
        .btn:focus-visible { outline: 3px solid #93C5FD; outline-offset: 2px; }
        .btn:disabled { opacity: .5; cursor: not-allowed; }
        .btn .spin { display: none; width: 18px; height: 18px; border: 2px solid rgba(255, 255, 255, .4); border-top-color: #fff; border-radius: 50%; animation: spin .7s linear infinite; }
        .btn.loading .spin { display: block; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .foot { margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--line); display: flex; justify-content: space-between; gap: 12px; font-size: .88rem; color: var(--muted); }
        .foot a { color: var(--accent); text-decoration: none; font-weight: 600; white-space: nowrap; }
        .foot a:hover { text-decoration: underline; }
        .secure { display: inline-flex; align-items: center; gap: 6px; }
        .secure svg { width: 15px; height: 15px; }

        @media (max-width: 900px) {
            .login { grid-template-columns: 1fr; }
            .panel { display: none; }
            .card .danova-logo { display: inline-flex; }
            .side { align-items: start; padding-top: 56px; }
        }
    </style>
</head>

<body>
    <main class="login">
        <section class="panel" aria-hidden="true">
            @include('partials.danova-logo')
            <div>
                <h1>Kelola website dan leads dari satu tempat.</h1>
                <p>Panel admin Danova Digital untuk tim internal.</p>
                <ul>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Leads dan brief dari website</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>Portofolio, testimoni, dan FAQ</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>Penawaran, invoice, dan dokumen</li>
                </ul>
            </div>
            <small>© {{ date('Y') }} Danova Digital</small>
        </section>

        <section class="side">
            <div class="card">
                @include('partials.danova-logo')
                <h2>Masuk ke admin</h2>
                <p class="sub">Gunakan akun admin yang sudah disiapkan.</p>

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

                <form method="POST" action="{{ route('admin.login.submit') }}" id="login-form" novalidate>
                    @csrf
                    <div class="field">
                        <label for="username">Username</label>
                        <div class="control">
                            <input type="text" id="username" name="username" value="{{ old('username') }}"
                                autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="100" required
                                @if ($errors->any()) aria-invalid="true" aria-describedby="login-error" @endif
                                @if (! old('username')) autofocus @endif>
                        </div>
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <div class="control">
                            <input type="password" id="password" name="password" class="with-toggle"
                                autocomplete="current-password" maxlength="200" required
                                @if ($errors->any()) aria-invalid="true" aria-describedby="login-error" @endif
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
                    <span class="secure">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Sesi otomatis keluar setelah 60 menit tidak aktif
                    </span>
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
