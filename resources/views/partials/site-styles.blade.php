:root {
    --ink: #0F1E3A;
    --text: #3A4865;
    --muted: #5E6B85;
    --accent: #2454A5;
    --accent-2: #3B82F6;
    --accent-dark: #173E80;
    --accent-soft: #EAF2FF;
    --paper: #F5F8FE;
    --line: #DCE6F5;
    --white: #fff;
    --navy: #0B1A36;
    --radius: 20px;
    --shadow: none;
    --shadow-lg: 0 12px 32px -16px rgba(15,30,58,.18);
    --grad: linear-gradient(135deg, #2454A5 0%, #3B82F6 100%);
    --head: 'Poppins', ui-sans-serif, system-ui, sans-serif;
    --body: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif;
}
*, *::before, *::after { box-sizing: border-box; }
* { margin: 0; }
html { scroll-behavior: smooth; scroll-padding-top: 84px; -webkit-text-size-adjust: 100%; }
body { font-family: var(--body); font-size: 17px; line-height: 1.6; color: var(--text); background: var(--white); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
img, svg { display: block; max-width: 100%; }
a { color: var(--accent); }
h1, h2, h3 { font-family: var(--head); color: var(--ink); line-height: 1.12; letter-spacing: -.025em; text-wrap: balance; }
h1 { font-size: clamp(2.15rem, 5.6vw, 3.6rem); }
h2 { font-size: clamp(1.7rem, 3.8vw, 2.5rem); }
h3 { font-size: 1.12rem; letter-spacing: -.01em; }
p { text-wrap: pretty; }
:focus-visible { outline: 3px solid var(--accent-2); outline-offset: 3px; }
@media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } *, *::before, *::after { transition: none !important; animation: none !important; } }

.wrap { width: 100%; max-width: 1160px; margin: 0 auto; padding: 0 20px; }
.narrow { max-width: 780px; }
.skip-link { position: absolute; left: -999px; top: 8px; z-index: 2000; background: var(--white); padding: 10px 16px; border-radius: 8px; }
.skip-link:focus { left: 8px; }
.muted { color: var(--muted); }
.sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; border: 0; }
.small { font-size: .9rem; }
.center { text-align: center; }
.hl { background: linear-gradient(transparent 62%, #BFD7FF 62%, #BFD7FF 92%, transparent 92%); padding: 0 .08em; }

h1, h2, h3, h4, h5, h6, strong, b, th, dt, summary { font-weight: 600; }

/* Header */
.site-header { position: sticky; top: 0; z-index: 1000; background: rgba(255,255,255,.9); backdrop-filter: saturate(180%) blur(14px); -webkit-backdrop-filter: saturate(180%) blur(14px); border-bottom: 1px solid rgba(220,230,245,.8); }
.header-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 68px; }
.brand { display: inline-flex; align-items: center; min-height: 44px; }
.danova-logo { display: block; width: auto; height: 24px; max-width: 124px; object-fit: contain; object-position: left center; }
.nav { display: flex; gap: 6px; }
.nav a { color: var(--ink); text-decoration: none; font-weight: 600; font-size: .95rem; display: inline-flex; align-items: center; min-height: 44px; padding: 0 14px; border-radius: 10px; transition: background-color .2s, color .2s; }
.nav a:hover { color: var(--accent); background: var(--accent-soft); }
.header-actions { display: flex; align-items: center; gap: 8px; }
.menu-toggle { display: none; width: 44px; height: 44px; place-items: center; border: 1px solid var(--line); border-radius: 12px; background: var(--white); color: var(--ink); cursor: pointer; }
@media (max-width: 860px) {
    .menu-toggle { display: grid; }
    .nav { display: none; position: absolute; top: 100%; left: 0; right: 0; flex-direction: column; gap: 0; padding: 8px 16px 16px; background: var(--white); border-bottom: 1px solid var(--line); box-shadow: 0 16px 32px rgba(15,30,58,.10); }
    .nav.is-open { display: flex; }
    .nav a { min-height: 50px; border-radius: 12px; }
}
@media (max-width: 420px) { .header-actions .btn-sm span { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; } .header-actions .btn-sm { padding: 0 12px; min-width: 44px; } }

/* Buttons */
.btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 54px; padding: 0 26px; border-radius: 14px; font: 600 1rem/1.2 var(--body); text-decoration: none; border: 2px solid transparent; cursor: pointer; transition: transform .2s, box-shadow .2s, background-color .2s, border-color .2s; }
.btn-primary { background: var(--grad); color: var(--white); box-shadow: none; }
.btn-primary:hover { transform: translateY(-2px); box-shadow: none; }
.btn-ghost { background: var(--white); color: var(--accent); border-color: var(--line); }
.btn-ghost:hover { border-color: var(--accent); transform: translateY(-2px); }
.btn-sm { min-height: 44px; padding: 0 16px; font-size: .95rem; border-radius: 12px; box-shadow: none; }
.btn-block { width: 100%; }
.btn-row { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
@media (max-width: 560px) { .btn-row .btn { width: 100%; } }
.text-link { display: inline-flex; align-items: center; gap: 6px; min-height: 44px; font-weight: 600; text-decoration: none; }
.text-link:hover { text-decoration: underline; }

/* Sections */
.section { padding: clamp(64px, 9vw, 112px) 0; }
.section-alt { background: var(--paper); }
.section-head { max-width: 660px; margin-bottom: 40px; }
.section-head p { margin-top: 12px; font-size: 1.05rem; }
.section-head.center { margin-left: auto; margin-right: auto; }
.eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: .85rem; font-weight: 600; color: var(--accent); background: var(--white); border: 1px solid var(--line); padding: 6px 14px 6px 12px; border-radius: 999px; margin-bottom: 18px; box-shadow: var(--shadow); }
.eyebrow::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: #22C55E; box-shadow: 0 0 0 4px rgba(34,197,94,.18); }
.kicker { display: block; font-size: .8rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--accent); margin-bottom: 10px; }

/* Hero */
.hero { position: relative; overflow: hidden; padding: clamp(40px, 7vw, 88px) 0 clamp(56px, 8vw, 104px);
    background:
        radial-gradient(60% 70% at 85% 20%, rgba(59,130,246,.18), transparent 70%),
        radial-gradient(50% 60% at 0% 100%, rgba(36,84,165,.10), transparent 70%),
        linear-gradient(180deg, #F3F7FF 0%, #fff 100%); }
.hero::after { content: ''; position: absolute; inset: 0; background-image: linear-gradient(rgba(36,84,165,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(36,84,165,.05) 1px, transparent 1px); background-size: 44px 44px; mask-image: radial-gradient(70% 70% at 70% 30%, #000, transparent 75%); -webkit-mask-image: radial-gradient(70% 70% at 70% 30%, #000, transparent 75%); pointer-events: none; }
.hero > .wrap { position: relative; z-index: 1; }
.hero-grid { display: grid; grid-template-columns: 1.05fr .95fr; gap: 48px; align-items: center; }
.hero h1 { max-width: 15ch; }
.hero .lead { font-size: clamp(1.05rem, 2vw, 1.25rem); max-width: 36rem; margin-top: 20px; }
.hero-note { margin-top: 18px; font-size: .95rem; color: var(--muted); }
.trust-row { display: flex; flex-wrap: wrap; gap: 10px 22px; margin-top: 26px; padding: 0; list-style: none; }
.trust-row li { display: inline-flex; align-items: center; gap: 8px; font-size: .95rem; font-weight: 600; color: var(--ink); }
.trust-row li::before { content: '✓'; display: grid; place-items: center; width: 22px; height: 22px; border-radius: 50%; background: #DCFCE7; color: #15803D; font-size: .75rem; font-weight: 600; }
@media (max-width: 900px) { .hero-grid { grid-template-columns: 1fr; gap: 36px; } }

/* Mockup */
.mock { position: relative; min-height: 400px; }
.mock-browser { position: absolute; top: 10px; left: 0; right: 40px; background: var(--white); border-radius: 18px; box-shadow: var(--shadow-lg); border: 1px solid var(--line); overflow: hidden; }
.mock-bisnis .mock-browser { right: 0; }
.mock-bar { display: flex; align-items: center; gap: 6px; padding: 10px 14px; background: #F1F5FB; border-bottom: 1px solid var(--line); }
.mock-bar i { width: 10px; height: 10px; border-radius: 50%; background: #FCA5A5; }
.mock-bar i:nth-child(2) { background: #FCD34D; } .mock-bar i:nth-child(3) { background: #86EFAC; }
.mock-bar span { margin-left: 10px; flex: 1; font-size: .72rem; color: var(--muted); background: var(--white); border-radius: 6px; padding: 3px 10px; }
.mock-page { padding: 18px; }
.mock-nav { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
.mock-nav b { width: 26px; height: 26px; border-radius: 8px; background: var(--grad); }
.mock-nav span { height: 7px; width: 42px; border-radius: 4px; background: #E2E8F0; }
.mock-nav span:first-of-type { margin-left: auto; }
.mock-hero-row { display: grid; grid-template-columns: 1.2fr 1fr; gap: 18px; align-items: end; }
.mock-line { height: 8px; border-radius: 5px; background: #E2E8F0; margin-bottom: 8px; }
.mock-line.thick { height: 14px; background: #1E3A6E; }
.w50 { width: 50%; } .w60 { width: 60%; } .w70 { width: 70%; } .w80 { width: 80%; } .w90 { width: 90%; }
.mock-btn { display: inline-block; margin-top: 8px; font-size: .7rem; font-weight: 600; color: #fff; background: var(--grad); padding: 7px 12px; border-radius: 8px; }
.mock-chart { display: flex; align-items: flex-end; gap: 6px; height: 104px; padding: 10px; border-radius: 12px; background: var(--accent-soft); }
.mock-chart i { flex: 1; border-radius: 4px 4px 2px 2px; background: var(--grad); }
.mock-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 18px; }
.mock-cards span { height: 54px; border-radius: 10px; background: #F1F5FB; border: 1px solid var(--line); }
.mock-phone { position: absolute; right: 0; bottom: -10px; width: 185px; padding: 10px; background: var(--navy); border-radius: 32px; box-shadow: var(--shadow-lg); }
.mock-umkm { min-height: 0; padding: 10px 0 20px; }
.mock-umkm .mock-phone { position: relative; margin: 0 auto; right: auto; width: 250px; }
.mock-notch { width: 70px; height: 16px; margin: 2px auto 8px; border-radius: 10px; background: #000; }
.mock-store { background: var(--white); border-radius: 22px; padding: 14px 12px; }
.mock-store-head { padding: 12px; border-radius: 14px; background: var(--grad); color: #fff; margin-bottom: 12px; }
.mock-store-head b { display: block; font-family: var(--head); font-size: .9rem; }
.mock-store-head small { font-size: .68rem; opacity: .9; }
.mock-products { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.mock-product { padding: 6px; border-radius: 10px; border: 1px solid var(--line); }
.mock-product span { display: block; height: 50px; border-radius: 7px; margin-bottom: 6px; }
.mock-product .mock-line { height: 6px; margin-bottom: 5px; }
.mock-price { background: #93C5FD !important; margin-bottom: 0 !important; }
.mock-wa { margin-top: 12px; text-align: center; font-size: .72rem; font-weight: 600; color: #fff; background: #15803D; border-radius: 10px; padding: 9px; }
.mock-chip { position: absolute; z-index: 2; display: inline-flex; align-items: center; gap: 8px; padding: 9px 14px; border-radius: 12px; background: var(--white); box-shadow: var(--shadow-lg); font-size: .85rem; font-weight: 600; color: var(--ink); white-space: nowrap; animation: float 6s ease-in-out infinite; }
.mock-chip span { display: grid; place-items: center; width: 22px; height: 22px; border-radius: 7px; background: var(--accent-soft); color: var(--accent); font-size: .75rem; }
.mock-chip-a { left: -14px; bottom: 70px; }
.mock-chip-b { right: 150px; top: -6px; animation-delay: -3s; }
.mock-umkm .mock-chip-a { left: 0; bottom: 90px; }
.mock-umkm .mock-chip-b { right: 0; top: 60px; }
.mock-bisnis { min-height: 330px; }
.mock-bisnis .mock-chip-b { right: 16px; top: auto; bottom: -10px; }
@keyframes float { 50% { transform: translateY(-8px); } }
@media (max-width: 900px) {
    .mock { min-height: 330px; max-width: 520px; width: 100%; margin: 0 auto; }
    .mock-browser { right: 60px; }
    .mock-phone { width: 170px; }
    .mock-umkm { min-height: 0; }
    .mock-umkm .mock-phone { width: 230px; }
}
@media (max-width: 480px) {
    .mock { min-height: 290px; }
    .mock-umkm { min-height: 0; }
    .mock-page { padding: 12px; }
    .mock-chart { height: 72px; }
    .mock-cards span { height: 36px; }
    .mock-phone { width: 150px; border-radius: 26px; padding: 8px; }
    .mock-chip { font-size: .78rem; padding: 7px 10px; }
    .mock-chip-a { left: 0; bottom: 40px; }
    .mock-chip-b { right: auto; left: 12px; top: -10px; }
    .mock-umkm .mock-chip-b { left: auto; right: 0; top: 40px; }
    .mock-bisnis { min-height: 270px; }
}

/* Cards & grids */
.grid { display: grid; gap: 20px; }
.grid-2 { grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr)); }
.grid-3 { grid-template-columns: repeat(auto-fit, minmax(min(100%, 270px), 1fr)); }
.card { position: relative; background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); padding: 26px; box-shadow: var(--shadow); transition: transform .25s, box-shadow .25s, border-color .25s; }
a.card:hover, .card.lift:hover { border-color: #9DB8E6; }
.card h3 + p { margin-top: 8px; }
.icon { width: 48px; height: 48px; border-radius: 14px; display: grid; place-items: center; background: var(--accent-soft); color: var(--accent); flex: none; }
.icon svg { width: 24px; height: 24px; }
.feature { display: flex; gap: 16px; align-items: flex-start; }
.feature-stack { display: flex; flex-direction: column; gap: 14px; }
.feature-stack .icon { background: var(--grad); color: #fff; box-shadow: none; }
.placeholder { border: 1.5px dashed #E3C96B; background: #FFFCF0; color: #6B5A14; box-shadow: none; }

/* Doors */
.doors { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.door { position: relative; overflow: hidden; display: flex; flex-direction: column; gap: 12px; min-height: 300px; padding: 32px; border-radius: 24px; text-decoration: none; color: #E1EAFA; transition: transform .25s, box-shadow .25s; }
.door:hover { transform: translateY(-3px); }
.door h3 { color: #fff; font-size: clamp(1.4rem, 3vw, 1.8rem); }
.door p { max-width: 30ch; }
.door .icon { background: rgba(255,255,255,.16); color: #fff; }
.door-umkm { background: var(--grad); }
.door-bisnis { background: linear-gradient(135deg, #0B1A36 0%, #1E3A6E 100%); }
.door::after { content: ''; position: absolute; width: 260px; height: 260px; right: -70px; bottom: -90px; border-radius: 50%; border: 40px solid rgba(255,255,255,.07); }
.door-tag { position: absolute; top: 28px; right: 28px; font-family: var(--head); font-weight: 600; color: #fff; font-size: 1rem; background: rgba(255,255,255,.16); padding: 6px 12px; border-radius: 10px; }
.door-go { margin-top: auto; display: inline-flex; align-items: center; gap: 10px; font-weight: 600; color: #fff; }
.door-go span { display: grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; background: #fff; color: var(--accent); transition: transform .2s; }
.door:hover .door-go span { transform: translateX(4px); }
@media (max-width: 760px) { .doors { grid-template-columns: 1fr; } .door { min-height: 0; padding: 24px; } .door-tag { top: 22px; right: 22px; } }

/* Package */
.package-wrap { display: grid; grid-template-columns: .9fr 1.1fr; gap: 48px; align-items: center; }
.package { position: relative; background: var(--white); border-radius: 26px; border: 1px solid var(--line); overflow: hidden; }
.package-top { background: var(--grad); color: #E1EAFA; padding: 28px 32px; }
.package-top h2 { color: #fff; font-size: 1.3rem; }
.package-body { padding: 28px 32px 32px; }
.price { font-family: var(--head); color: #fff; font-size: clamp(2.6rem, 7vw, 3.4rem); line-height: 1; margin-top: 10px; letter-spacing: -.03em; }
.price small { font-family: var(--body); font-size: 1rem; color: #D6E4FA; font-weight: 400; letter-spacing: 0; margin-right: 6px; }
.price-note { margin-top: 8px; font-size: .95rem; }
.checklist { list-style: none; padding: 0; display: grid; gap: 16px; margin: 0 0 22px; }
.checklist li { display: flex; gap: 12px; }
.checklist li::before { content: ''; flex: none; width: 26px; height: 26px; margin-top: 1px; border-radius: 50%; background: #DCFCE7 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2315803D' stroke-width='3'%3E%3Cpath d='M6 12l4 4 8-8'/%3E%3C/svg%3E") center/14px no-repeat; }
.checklist strong { color: var(--ink); }
.addon { padding: 16px 18px; border-radius: 14px; background: var(--paper); border: 1px solid var(--line); font-size: .95rem; }
@media (max-width: 900px) { .package-wrap { grid-template-columns: 1fr; gap: 28px; } }

/* Steps */
.steps { list-style: none; padding: 0; display: grid; gap: 20px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); counter-reset: step; }
.steps li { counter-increment: step; position: relative; background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); padding: 26px; box-shadow: var(--shadow); }
.steps li::before { content: counter(step); display: grid; place-items: center; width: 44px; height: 44px; border-radius: 14px; background: var(--grad); color: var(--white); font-family: var(--head); font-weight: 600; margin-bottom: 16px; box-shadow: none; }
.steps h3 + p { margin-top: 6px; }

/* Case study */
.case dl { display: grid; gap: 12px; margin-top: 16px; }
.case dt { font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .1em; color: var(--accent); }
.case dd { margin: 2px 0 0; }
.case-note { font-size: .88rem; color: var(--muted); margin-top: 14px; }
.case img { width: 100%; height: auto; aspect-ratio: 16/10; object-fit: cover; border-radius: 14px; margin-bottom: 16px; background: var(--paper); }
a.case h3 { display: flex; justify-content: space-between; gap: 8px; }
a.case h3::after { content: '↗'; color: var(--accent); }

/* Quote */
.quote { display: flex; flex-direction: column; }
.quote::before { content: '“'; font-family: var(--head); font-size: 3.4rem; line-height: .8; color: #BFD3F2; }
.quote blockquote { color: var(--ink); margin-top: 6px; }
.quote figcaption { margin-top: auto; padding-top: 16px; font-size: .95rem; color: var(--muted); }

/* FAQ */
.faq-grid { display: grid; grid-template-columns: 5fr 7fr; gap: 56px; align-items: start; }
.faq-side { position: sticky; top: 100px; }
.faq-side p { margin: 12px 0 22px; }
.faq { border-top: 1px solid var(--line); }
.faq details { border-bottom: 1px solid var(--line); }
.faq summary { cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 16px; min-height: 64px; padding: 18px 0; font-family: var(--head); font-weight: 600; font-size: 1.05rem; color: var(--ink); }
.faq summary::-webkit-details-marker { display: none; }
.faq summary::after { content: ''; flex: none; width: 12px; height: 12px; border-right: 2px solid var(--accent); border-bottom: 2px solid var(--accent); transform: rotate(45deg) translate(-3px, -3px); transition: transform .25s; }
.faq details[open] summary::after { transform: rotate(-135deg); }
.faq summary:hover { color: var(--accent); }
.faq details p { padding: 0 32px 20px 0; color: var(--muted); }
@media (max-width: 860px) { .faq-grid { grid-template-columns: 1fr; gap: 20px; } .faq-side { position: static; } .faq-side .btn { display: none; } }

/* Portfolio */
.split-head { max-width: none; display: flex; justify-content: space-between; align-items: end; gap: 16px; flex-wrap: wrap; }
.split-head > p { margin: 0; color: var(--muted); }
.works { display: grid; gap: 28px; grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr)); }
.work { display: block; text-decoration: none; color: inherit; }
.work-frame { border-radius: 16px; overflow: hidden; background: var(--white); border: 1px solid var(--line); box-shadow: var(--shadow); transition: transform .3s, box-shadow .3s; }
.work-bar { display: flex; gap: 5px; padding: 9px 12px; background: #F1F5FB; border-bottom: 1px solid var(--line); }
.work-bar i { width: 8px; height: 8px; border-radius: 50%; background: #CBD6E8; }
.work-frame img, .work-empty { display: block; width: 100%; aspect-ratio: 16/10; object-fit: cover; object-position: top; }
.work-empty { display: grid; place-items: center; background: var(--grad); color: #fff; font-family: var(--head); font-weight: 600; font-size: 1.2rem; padding: 20px; text-align: center; }
.work:hover .work-frame { border-color: #9DB8E6; }
.work-meta { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 16px 4px 0; }
.work-meta h3 { font-size: 1.1rem; }
.work-tag { display: inline-block; font-size: .78rem; font-weight: 600; color: var(--accent); background: var(--accent-soft); padding: 3px 10px; border-radius: 999px; margin-bottom: 6px; }
.work-go { flex: none; display: grid; place-items: center; width: 40px; height: 40px; border-radius: 50%; border: 1px solid var(--line); color: var(--accent); transition: background-color .2s, color .2s; }
.work:hover .work-go { background: var(--accent); color: #fff; border-color: var(--accent); }
.quotes { margin-top: 36px; }

/* Process assurance strip */
.assure { list-style: none; padding: 0; margin-top: 28px; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 16px; }
.assure li { display: flex; gap: 14px; align-items: flex-start; padding: 18px 20px; border-radius: var(--radius); background: var(--white); border: 1px solid var(--line); }
.assure .icon { width: 40px; height: 40px; flex: none; }
.assure strong { display: block; color: var(--ink); }
.assure span { font-size: .95rem; color: var(--muted); }

/* Contact / form */
.contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: start; }
@media (max-width: 860px) { .contact-grid { grid-template-columns: 1fr; gap: 28px; } }
.form-card { max-width: 560px; padding: 28px; }
.form-title { font-family: var(--head); font-weight: 600; color: var(--ink); font-size: 1.1rem; margin-bottom: 18px; }
.field { display: grid; gap: 6px; margin-bottom: 16px; }
.field label { font-weight: 600; color: var(--ink); font-size: .95rem; }
.field input, .field textarea { width: 100%; min-height: 50px; padding: 12px 14px; font: 16px/1.4 var(--body); color: var(--ink); background: var(--paper); border: 1px solid var(--line); border-radius: 12px; transition: border-color .2s, background-color .2s, box-shadow .2s; }
.field textarea { min-height: 100px; resize: vertical; }
.field input:focus, .field textarea:focus { outline: none; background: var(--white); border-color: var(--accent); box-shadow: 0 0 0 4px rgba(59,130,246,.15); }
.form-status { margin-top: 12px; font-size: .95rem; }

/* Contact panel */
.contact-panel { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center; background: linear-gradient(135deg, #0B1A36 0%, #173E80 60%, #2454A5 100%); color: #C9D7EF; border-radius: 28px; padding: clamp(28px, 5vw, 56px); }
.contact-panel h2 { color: #fff; }
.contact-panel .kicker { color: #9CC0FF; }
.contact-copy > p { margin-top: 12px; font-size: 1.05rem; }
.contact-panel .form-card { max-width: none; border: 0; }
.contact-list { list-style: none; padding: 0; margin-top: 24px; display: grid; gap: 10px; }
.contact-list li { display: flex; align-items: center; gap: 10px; }
.contact-list a { color: #fff; }
.contact-list .icon { width: 32px; height: 32px; border-radius: 10px; background: rgba(255,255,255,.12); box-shadow: none; color: #fff; }
.contact-list .icon svg { stroke: #fff; width: 16px; height: 16px; }
.btn-white { background: #fff; color: var(--ink); box-shadow: none; }
.btn-white:hover { transform: translateY(-2px); }
@media (max-width: 860px) { .contact-panel { grid-template-columns: 1fr; gap: 28px; border-radius: 22px; } }

/* CTA band */
.cta-band { position: relative; overflow: hidden; background: linear-gradient(135deg, #0B1A36 0%, #173E80 60%, #2454A5 100%); color: #D3E0F6; border-radius: 28px; padding: clamp(40px, 7vw, 72px) clamp(24px, 6vw, 64px); text-align: center; }
.cta-band::before, .cta-band::after { content: ''; position: absolute; border-radius: 50%; border: 50px solid rgba(255,255,255,.05); }
.cta-band::before { width: 340px; height: 340px; left: -120px; top: -160px; }
.cta-band::after { width: 300px; height: 300px; right: -100px; bottom: -150px; }
.cta-band > * { position: relative; z-index: 1; }
.cta-band h2 { color: var(--white); }
.cta-band p { margin: 14px auto 0; max-width: 34rem; font-size: 1.08rem; }
.cta-band .btn-row { justify-content: center; }
.cta-band .btn-primary { background: var(--white); color: var(--ink); box-shadow: none; }

/* Footer */
.site-footer { background: var(--navy); color: #A9B8D3; padding: 64px 0 0; margin-top: 24px; }
.site-footer .danova-logo { filter: brightness(0) invert(1); height: 26px; }
.footer-grid { display: grid; grid-template-columns: 1.6fr 1fr 1fr 1.2fr; gap: 40px; padding-bottom: 48px; }
.footer-brand p { margin: 14px 0 20px; max-width: 30ch; font-size: .95rem; }
.footer-col { display: flex; flex-direction: column; align-items: flex-start; gap: 2px; }
.footer-col h2 { font-family: var(--body); font-size: .78rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: #6F84A8; margin-bottom: 10px; }
.footer-col a, .footer-col span { color: #E2EAF8; text-decoration: none; font-size: .95rem; min-height: 36px; display: inline-flex; align-items: center; word-break: break-word; }
.footer-col a:hover { color: #fff; text-decoration: underline; }
.footer-bottom { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px 24px; padding: 20px 20px 28px; border-top: 1px solid rgba(255,255,255,.08); font-size: .85rem; color: #6F84A8; }
@media (max-width: 860px) { .footer-grid { grid-template-columns: 1fr 1fr; gap: 32px 20px; } .footer-brand { grid-column: 1 / -1; } }
@media (max-width: 640px) { .site-footer { padding-top: 44px; padding-bottom: 72px; } .footer-bottom { flex-direction: column; } }
.mobile-whatsapp { color: #fff; }

/* Phones: denser and shorter */
.swipe-hint { display: none; }
@media (max-width: 640px) {
    body { font-size: 16px; }
    .section { padding: 52px 0; }
    .section-head { margin-bottom: 24px; }
    .btn-row { margin-top: 22px; }
    .grid { gap: 14px; }
    .card { padding: 20px; border-radius: 18px; }
    .icon { width: 42px; height: 42px; border-radius: 12px; }
    .package-top, .package-body { padding: 22px; }
    .checklist { gap: 12px; }
    .placeholder { padding: 14px 16px; font-size: .9rem; }
    .trust-row { gap: 8px 16px; }
    .trust-row li { font-size: .88rem; }

    .grid-chips { grid-template-columns: 1fr 1fr; }
    .grid-chips .feature { flex-direction: column; gap: 10px; }
    .grid-chips p { font-size: .88rem; line-height: 1.45; }

    .scroll-x { display: grid; grid-auto-flow: column; grid-auto-columns: 84%; grid-template-columns: none; overflow-x: auto; scroll-snap-type: x mandatory; margin: 0 -20px; padding: 4px 20px 16px; scrollbar-width: none; }
    .scroll-x::-webkit-scrollbar { display: none; }
    .scroll-x > * { scroll-snap-align: start; }
    .swipe-hint { display: block; font-size: .85rem; color: var(--muted); margin-top: 4px; }

    .steps { gap: 10px; }
    .steps li { display: grid; grid-template-columns: 40px 1fr; column-gap: 14px; padding: 16px 18px; }
    .steps li::before { grid-row: span 2; width: 40px; height: 40px; margin: 0; border-radius: 12px; }

    .is-collapsed > :nth-child(n+5) { display: none; }
    .show-more { margin-top: 14px; }
    .form-card { padding: 22px; }
}
@media (min-width: 641px) { .show-more { display: none !important; } }

/* Bisnis core services */
.core { display: grid; grid-template-columns: 1.3fr 1fr; grid-template-rows: auto auto; gap: 20px; }
.core-item { border: 1px solid var(--line); border-radius: 22px; padding: 32px; background: var(--white); }
.core-main { grid-row: span 2; background: var(--navy); border-color: var(--navy); color: #C9D7EF; padding: 40px; }
.core-main h3 { color: #fff; font-size: 1.7rem; }
.core-item h3 { font-size: 1.3rem; margin-bottom: 10px; }
.core-no { display: block; font-family: var(--head); font-weight: 600; font-size: .95rem; color: var(--accent); margin-bottom: 18px; }
.core-main .core-no { color: #9CC0FF; }
.core-points { list-style: none; padding: 0; margin-top: 26px; display: grid; gap: 10px; border-top: 1px solid rgba(255,255,255,.12); padding-top: 22px; }
.core-points li::before { content: '✓'; color: #7DD3A8; font-weight: 600; margin-right: 10px; }
.core-points li { color: #E2EAF8; }
.included { margin-top: 20px; display: flex; flex-wrap: wrap; align-items: center; gap: 12px 24px; padding: 20px 24px; border-radius: 18px; background: var(--paper); }
.included-title { font-weight: 600; color: var(--ink); }
.included ul { list-style: none; padding: 0; display: flex; flex-wrap: wrap; gap: 8px 20px; }
.included li { font-size: .95rem; }
.included li::before { content: '✓'; color: var(--accent); font-weight: 600; margin-right: 8px; }
@media (max-width: 860px) { .core { grid-template-columns: 1fr; } .core-main { grid-row: auto; padding: 28px; } .core-item { padding: 24px; } .core-main h3 { font-size: 1.4rem; } .included { flex-direction: column; align-items: flex-start; } .included ul { flex-direction: column; } }

/* Process timeline */
.timeline { list-style: none; padding: 0; display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; position: relative; }
.timeline::before { content: ''; position: absolute; top: 27px; left: 28px; right: 28px; height: 2px; background: repeating-linear-gradient(90deg, #BFD3F2 0 8px, transparent 8px 14px); }
.timeline li { position: relative; }
.tl-no { position: relative; z-index: 1; display: grid; place-items: center; width: 56px; height: 56px; border-radius: 50%; background: var(--white); border: 2px solid var(--accent); color: var(--accent); font-family: var(--head); font-weight: 600; font-size: 1.05rem; margin-bottom: 22px; }
.timeline li:last-child .tl-no { background: var(--accent); color: #fff; }
.section-alt .tl-no { background: var(--paper); }
.section-alt .timeline li:last-child .tl-no { background: var(--accent); }
.timeline h3 { font-size: 1.15rem; margin-bottom: 8px; }
.timeline p { font-size: .97rem; }
@media (max-width: 860px) {
    .timeline { grid-template-columns: 1fr; gap: 0; }
    .timeline::before { top: 28px; bottom: 28px; left: 27px; right: auto; width: 2px; height: auto; background: repeating-linear-gradient(180deg, #BFD3F2 0 8px, transparent 8px 14px); }
    .timeline li { display: grid; grid-template-columns: 56px 1fr; column-gap: 18px; padding-bottom: 26px; }
    .timeline li:last-child { padding-bottom: 0; }
    .tl-no { grid-row: span 2; margin: 0; }
    .timeline h3 { margin-top: 14px; }
}

/* Portfolio domain */
.work-bar { align-items: center; }
.work-bar span { margin-left: 10px; font-size: .75rem; color: var(--muted); background: var(--white); padding: 2px 10px; border-radius: 6px; flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.work-domain { display: inline-flex; align-items: center; gap: 6px; margin-top: 4px; font-size: .88rem; color: var(--muted); }
.work-domain .icon { width: 16px; height: 16px; background: none; border-radius: 0; color: var(--muted); }
.work-domain .icon svg { width: 14px; height: 14px; }
.icon-wa { color: #25D366; }
.contact-list .icon-wa svg { fill: #fff; stroke: none; }
.work-desc { margin-top: 10px; font-size: .95rem; padding: 0 4px; }
.work-result { margin: 10px 4px 0; padding: 10px 14px; border-radius: 12px; background: var(--accent-soft); color: var(--ink); font-size: .92rem; }
.work-result strong { color: var(--accent); }

/* Why section */
.why { display: grid; grid-template-columns: 5fr 7fr; gap: 56px; align-items: start; }
.why > div > p { margin: 14px 0 12px; font-size: 1.05rem; }
.why-list { list-style: none; padding: 0; display: grid; gap: 0; border-top: 1px solid var(--line); }
.why-list li { display: flex; gap: 18px; padding: 22px 0; border-bottom: 1px solid var(--line); }
.why-list h3 { font-size: 1.1rem; margin-bottom: 4px; }
@media (max-width: 860px) { .why { grid-template-columns: 1fr; gap: 24px; } }

/* Tentang */
.about-hero { display: grid; grid-template-columns: 7fr 5fr; gap: 56px; align-items: end; }
.about-hero h1 { max-width: 16ch; }
.about-intro p + p { margin-top: 14px; }
.values { display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; }
.values h3 { font-size: 1.1rem; margin: 18px 0 8px; }
.contact-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 16px; }
.contact-card { display: flex; flex-direction: column; gap: 4px; padding: 24px; border: 1px solid var(--line); border-radius: var(--radius); background: var(--white); text-decoration: none; color: inherit; transition: border-color .2s; }
a.contact-card:hover { border-color: var(--accent); }
.contact-card .icon { margin-bottom: 14px; }
.contact-card .icon-wa { background: #E9F9EF; color: #16A34A; }
.cc-label { font-size: .85rem; color: var(--muted); }
.cc-value { font-weight: 600; color: var(--ink); word-break: break-word; }
@media (max-width: 960px) { .about-hero { grid-template-columns: 1fr; gap: 20px; } .values { grid-template-columns: 1fr 1fr; gap: 28px; } }
@media (max-width: 560px) { .values { grid-template-columns: 1fr; } }

/* Work detail */
.case-head-sec { padding: 32px 0 64px; background: linear-gradient(180deg, var(--paper), var(--white)); }
.crumbs { display: flex; flex-wrap: wrap; gap: 8px; font-size: .88rem; color: var(--muted); margin-bottom: 32px; }
.crumbs a { color: var(--muted); text-decoration: none; }
.crumbs a:hover { color: var(--accent); }
.crumbs [aria-current] { color: var(--ink); }
.case-intro { display: grid; grid-template-columns: 1fr 340px; gap: 48px; align-items: end; margin-bottom: 40px; }
.case-intro h1 { margin-top: 10px; }
.case-intro .lead { margin-top: 14px; }
.case-intro .btn .icon { width: 18px; height: 18px; background: none; color: inherit; }
.case-intro .btn .icon svg { width: 18px; height: 18px; }
.case-facts { display: grid; grid-template-columns: 1fr 1fr; gap: 18px 24px; padding: 24px; border: 1px solid var(--line); border-radius: var(--radius); background: var(--white); }
.case-facts dt { font-size: .8rem; color: var(--muted); }
.case-facts dd { margin: 2px 0 0; font-weight: 600; color: var(--ink); word-break: break-word; }
.case-shot { border-radius: 20px; overflow: hidden; border: 1px solid var(--line); background: var(--white); box-shadow: var(--shadow-lg); }
.case-shot .work-bar { padding: 12px 16px; }
.case-shot img, .case-shot .work-empty { display: block; width: 100%; height: auto; aspect-ratio: 16/10; object-fit: cover; object-position: top; }
.case-metrics { list-style: none; padding: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); gap: 16px; }
.case-metrics li { padding: 24px; border-radius: var(--radius); background: var(--white); border: 1px solid var(--line); }
.case-metrics strong { display: block; font-family: var(--head); font-size: clamp(1.8rem, 4vw, 2.4rem); color: var(--accent); line-height: 1.1; margin-bottom: 6px; }
.case-story { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; }
.case-story h2 { margin-bottom: 14px; }
.chips { list-style: none; padding: 0; display: flex; flex-wrap: wrap; gap: 10px; }
.chips li { padding: 8px 16px; border-radius: 999px; background: var(--white); border: 1px solid var(--line); font-weight: 600; color: var(--ink); font-size: .95rem; }
.case-quote blockquote { font-family: var(--head); font-size: clamp(1.25rem, 2.6vw, 1.6rem); line-height: 1.45; color: var(--ink); }
.case-quote figcaption { margin-top: 16px; color: var(--muted); }
@media (max-width: 860px) { .case-intro { grid-template-columns: 1fr; gap: 24px; } .case-story { grid-template-columns: 1fr; gap: 36px; } .case-head-sec { padding-bottom: 40px; } }
