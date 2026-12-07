@include('partials.brand-tokens')
:root {
    --radius: 20px;
    --shadow: none;
    --shadow-lg: 0 12px 32px -16px rgba(15,30,58,.18);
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
.brand { display: inline-flex; align-items: center; min-height: 44px; text-decoration: none; }
@include('partials.logo-styles')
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
.btn-wa { background: #15803D; color: var(--white); }
.btn-wa:hover { background: #166534; transform: translateY(-2px); }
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

/* Hero showcase: real client screenshots in device frames */
.mock { position: relative; padding: 0 0 28px; }
.mock-browser { width: 88%; background: var(--white); border-radius: 16px; border: 1px solid var(--line); overflow: hidden; box-shadow: var(--shadow-lg); }
.mock-bar { display: flex; align-items: center; gap: 6px; padding: 10px 14px; background: #F1F5FB; border-bottom: 1px solid var(--line); }
.mock-bar i { width: 10px; height: 10px; border-radius: 50%; background: #CBD6E8; }
.mock-bar span { margin-left: 10px; flex: 1; font-size: .72rem; color: var(--muted); background: var(--white); border-radius: 6px; padding: 3px 10px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.mock-browser img { display: block; width: 100%; height: auto; aspect-ratio: 1000 / 625; object-fit: cover; object-position: top; }
.mock-phone { position: absolute; right: 0; bottom: 0; width: 27%; padding: 6px; background: var(--navy); border-radius: 26px; box-shadow: var(--shadow-lg); }
.mock-phone img { display: block; width: 100%; height: auto; aspect-ratio: 420 / 907; object-fit: cover; object-position: top; border-radius: 20px; }
.mock-umkm .mock-browser { width: 84%; }
.mock-umkm .mock-phone { width: 29%; }
.mock-back { position: absolute; right: 0; bottom: 0; width: 70%; }
.mock-bisnis .mock-browser:first-child { width: 78%; }
.mock-bisnis .mock-back { width: 66%; box-shadow: var(--shadow-lg); }
.mock-chip { position: absolute; z-index: 2; display: inline-flex; align-items: center; gap: 8px; padding: 9px 14px; border-radius: 12px; background: var(--white); border: 1px solid var(--line); box-shadow: var(--shadow-lg); font-size: .85rem; font-weight: 600; color: var(--ink); white-space: nowrap; animation: float 6s ease-in-out infinite; }
.mock-chip span { display: grid; place-items: center; width: 22px; height: 22px; border-radius: 7px; background: var(--accent-soft); color: var(--accent); font-size: .75rem; }
.mock-chip-a { left: -16px; bottom: 56px; }
.mock-chip-b { right: 24%; top: -14px; animation-delay: -3s; }
@keyframes float { 50% { transform: translateY(-8px); } }
@media (max-width: 900px) { .mock { max-width: 560px; width: 100%; margin: 0 auto; } }
@media (max-width: 480px) {
    .mock-phone { border-radius: 18px; padding: 4px; }
    .mock-phone img { border-radius: 14px; }
    .mock-chip { font-size: .76rem; padding: 6px 10px; }
    .mock-chip-a { left: 0; bottom: 36px; }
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

/* Steps */
.steps { list-style: none; padding: 0; display: grid; gap: 20px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); counter-reset: step; }
.steps li { counter-increment: step; position: relative; background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); padding: 26px; box-shadow: var(--shadow); }
.steps li::before { content: counter(step); display: grid; place-items: center; width: 44px; height: 44px; border-radius: 14px; background: var(--grad); color: var(--white); font-family: var(--head); font-weight: 600; margin-bottom: 16px; box-shadow: none; }
.steps h3 + p { margin-top: 6px; }

/* Case study */
.case dl { display: grid; gap: 12px; margin-top: 16px; }
.case dt { font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .1em; color: var(--accent); }
.case dd { margin: 2px 0 0; }
.case img { width: 100%; height: auto; aspect-ratio: 16/10; object-fit: cover; border-radius: 14px; margin-bottom: 16px; background: var(--paper); }
a.case h3 { display: flex; justify-content: space-between; gap: 8px; }
a.case h3::after { content: '↗'; color: var(--accent); }

/* Quote */
.quote { display: flex; flex-direction: column; }
.quote::before { content: '“'; font-family: var(--head); font-size: 3.4rem; line-height: .8; color: #BFD3F2; }
.quote blockquote { color: var(--ink); margin-top: 6px; }
.quote figcaption { margin-top: auto; padding-top: 16px; font-size: .95rem; color: var(--muted); }

.quote figcaption { display: flex; align-items: center; gap: 12px; }
.quote figcaption img { width: 40px; height: 40px; flex: none; border-radius: 50%; object-fit: cover; }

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
.hint { display: inline-flex; align-items: center; gap: 8px; }
.hint .icon { width: 30px; height: 30px; border-radius: 9px; }
.hint .icon svg { width: 16px; height: 16px; }
.works { display: grid; gap: 28px; grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr)); }
.work { display: block; text-decoration: none; color: inherit; }
.work-frame { border-radius: 16px; overflow: hidden; background: var(--white); border: 1px solid var(--line); box-shadow: var(--shadow); transition: transform .3s, box-shadow .3s; }
.work-bar { display: flex; gap: 5px; padding: 9px 12px; background: #F1F5FB; border-bottom: 1px solid var(--line); }
.work-bar i { width: 8px; height: 8px; border-radius: 50%; background: #CBD6E8; }
.work-frame img, .work-empty { display: block; width: 100%; height: auto; aspect-ratio: 16/10; object-fit: cover; object-position: top; }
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
.site-footer .danova-logo { color: #fff; }
.site-footer .danova-sub { color: #9FB2D3; }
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

/* Highlight for words that matter ("gratis") */
.free { display: inline-block; padding: .02em .42em .06em; border-radius: 6px; background: #DCFCE7; color: #15803D; font-weight: 600; line-height: 1.25; }
.contact-panel .free { background: #22C55E; color: #fff; }

/* Home hero extras */
.hero-note { margin-top: 18px; font-size: 1rem; color: var(--text); }
.live-strip { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 10px; margin-top: 22px; padding-top: 20px; border-top: 1px solid var(--line); font-size: .88rem; color: var(--muted); max-width: 36rem; }
.live-chip { display: inline-flex; align-items: center; gap: 8px; padding: 5px 12px; border-radius: 999px; background: var(--white); border: 1px solid var(--line); color: var(--ink); font-weight: 600; }
.live-chip i { width: 7px; height: 7px; border-radius: 50%; background: #22C55E; box-shadow: 0 0 0 3px rgba(34,197,94,.18); }

/* Services */
.services { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.service { display: flex; flex-direction: column; gap: 10px; padding: 28px; border: 1px solid var(--line); border-radius: var(--radius); background: var(--white); transition: border-color .2s; }
.service:hover { border-color: #9DB8E6; }
.service .icon { margin-bottom: 8px; }
.service h3 { font-size: 1.15rem; }
.service p { font-size: .98rem; }
.service-cta { background: var(--navy); border-color: var(--navy); color: #C9D7EF; text-decoration: none; }
.service-cta:hover { border-color: var(--accent); }
.service-cta h3 { color: #fff; }
.service-go { margin-top: auto; padding-top: 12px; display: inline-flex; gap: 8px; font-weight: 600; color: #fff; }
@media (max-width: 960px) { .services { grid-template-columns: 1fr 1fr; } }
@media (max-width: 600px) {
    .services { grid-template-columns: 1fr; gap: 12px; }
    .service { display: grid; grid-template-columns: 42px 1fr; column-gap: 14px; row-gap: 4px; padding: 18px; }
    .service .icon { grid-row: span 2; margin: 0; }
    .service p { font-size: .94rem; }
    .service-cta { grid-template-columns: 1fr; }
}

/* Form hint */
.form-hint { margin-top: 10px; text-align: center; font-size: .88rem; color: var(--muted); }

/* Tentang: story, goals, team */
.story { display: grid; grid-template-columns: 4fr 8fr; gap: 56px; align-items: start; }
.story-side { position: sticky; top: 100px; }
.story-body { max-width: 62ch; display: grid; gap: 18px; font-size: 1.08rem; }
.story-lead { font-family: var(--head); font-weight: 600; color: var(--ink); font-size: clamp(1.25rem, 2.6vw, 1.6rem); line-height: 1.35; letter-spacing: -.015em; }
.goals { display: grid; grid-template-columns: 1fr 1.2fr; gap: 20px; }
.goal { padding: clamp(24px, 4vw, 40px); border-radius: 24px; background: var(--white); border: 1px solid var(--line); }
.goal-main { background: var(--grad); border: 0; color: #fff; }
.goal-main p { font-family: var(--head); font-weight: 600; font-size: clamp(1.3rem, 2.6vw, 1.75rem); line-height: 1.3; letter-spacing: -.02em; }
.goal-label { display: inline-block; margin-bottom: 16px; font-size: .8rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--accent); }
.goal-main .goal-label { color: #CFE0FF; }
.goal ul { list-style: none; padding: 0; display: grid; gap: 14px; }
.goal li { display: flex; gap: 12px; color: var(--ink); }
.goal li::before { content: ''; flex: none; width: 8px; height: 8px; margin-top: 10px; border-radius: 50%; background: var(--accent-2); }
.team { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr)); gap: 20px; }
.member { margin: 0; padding: 26px; border: 1px solid var(--line); border-radius: var(--radius); background: var(--white); }
.member img, .member-initials { width: 72px; height: 72px; border-radius: 50%; object-fit: cover; margin-bottom: 18px; }
.member-initials { display: grid; place-items: center; background: var(--accent-soft); color: var(--accent); font-family: var(--head); font-weight: 600; font-size: 1.4rem; }
.member strong { display: block; font-family: var(--head); color: var(--ink); font-size: 1.12rem; }
.member figcaption > span { display: block; margin-top: 2px; font-size: .92rem; color: var(--accent); font-weight: 600; }
.member p { margin-top: 10px; font-size: .95rem; }
@media (max-width: 860px) { .story { grid-template-columns: 1fr; gap: 16px; } .story-side { position: static; } .goals { grid-template-columns: 1fr; } }

/* Work detail */
.case-hero { padding: 20px 0 clamp(40px, 6vw, 64px); background: linear-gradient(180deg, var(--paper), var(--white) 80%); }
.case-back { color: var(--accent); font-size: .95rem; }
.case-head { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 24px 48px; align-items: end; margin-top: clamp(16px, 3vw, 32px); overflow-wrap: break-word; }
.case-head h1 { max-width: 22ch; font-size: clamp(2rem, 4.6vw, 3.2rem); }
.case-industry { display: inline-block; margin-bottom: 14px; padding: 4px 12px; border-radius: 999px; background: var(--accent-soft); color: var(--accent); font-weight: 600; font-size: .85rem; }
.case-lead { max-width: 58ch; margin-top: 16px; font-size: clamp(1.02rem, 2vw, 1.2rem); }
.case-actions { display: flex; flex-wrap: wrap; gap: 12px; }
.case-actions .btn .icon { width: 18px; height: 18px; background: none; color: inherit; }
.case-actions .btn .icon svg { width: 18px; height: 18px; }
.case-meta { display: flex; flex-wrap: wrap; margin-top: clamp(28px, 4vw, 40px); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
.case-meta > div { flex: 1 1 160px; padding: 16px 24px 16px 0; }
.case-meta > div + div { padding-left: 24px; border-left: 1px solid var(--line); }
.case-meta dt { font-size: .78rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); }
.case-meta dd { margin: 4px 0 0; color: var(--ink); font-weight: 600; overflow-wrap: anywhere; }
.case-meta a { color: var(--accent); }
.case-showcase { margin-top: clamp(28px, 4vw, 40px); border: 1px solid var(--line); border-radius: var(--radius); overflow: hidden; background: var(--paper); box-shadow: var(--shadow-lg); }
.case-bar { display: flex; align-items: center; gap: 6px; padding: 10px 14px; background: #F1F5FB; border-bottom: 1px solid var(--line); }
.case-bar i { width: 10px; height: 10px; border-radius: 50%; background: #CBD6E8; }
.case-bar span { margin-left: 10px; flex: 0 1 320px; font-size: .78rem; color: var(--muted); background: var(--white); border-radius: 6px; padding: 3px 10px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.case-showcase .project-preview-image { width: 100%; height: auto; max-height: 720px; object-fit: cover; object-position: top; }
.case-showcase .project-preview-empty { padding: 48px 24px; text-align: center; color: var(--muted); }
.case-showcase [hidden] { display: none; }

.case-body { padding: clamp(8px, 2vw, 24px) 0 clamp(56px, 8vw, 96px); }
.case-block { display: grid; grid-template-columns: 260px minmax(0, 1fr); gap: 16px 48px; padding: clamp(28px, 4vw, 44px) 0; border-top: 1px solid var(--line); }
.case-block:first-child { border-top: 0; }
.case-label { display: flex; align-items: baseline; gap: 14px; font-size: clamp(1.25rem, 2.4vw, 1.5rem); }
.case-label span { font-size: .9rem; color: var(--accent); letter-spacing: 0; }
.case-content { max-width: 64ch; overflow-wrap: anywhere; }
.case-content > p { font-size: 1.08rem; line-height: 1.75; white-space: pre-line; color: var(--text); }
.case-features { margin-top: 24px; }
.case-features h3 { font-size: .8rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); margin-bottom: 12px; font-family: var(--body); }
.case-features ul { list-style: none; padding: 0; display: flex; flex-wrap: wrap; gap: 8px; }
.case-features li { padding: 7px 14px; border-radius: 999px; background: var(--paper); border: 1px solid var(--line); color: var(--ink); font-size: .93rem; font-weight: 600; }
.case-results { list-style: none; padding: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); gap: 14px; }
.case-results li { display: flex; flex-direction: column; gap: 6px; padding: 22px; border-radius: 18px; background: var(--accent-soft); color: var(--ink); font-weight: 600; line-height: 1.45; }
.case-results strong { color: var(--accent); font: 600 clamp(1.8rem, 3.4vw, 2.4rem)/1.1 var(--head); letter-spacing: -.02em; }
.case-results li > span { font-size: 1rem; }
.case-results li:not(:has(strong))::before { content: ''; width: 28px; height: 28px; margin-bottom: 6px; border-radius: 50%; background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232454A5' stroke-width='3'%3E%3Cpath d='M6 12l4 4 8-8'/%3E%3C/svg%3E") center/15px no-repeat; }
.case-quote { position: relative; margin: clamp(16px, 3vw, 28px) 0 0; padding: clamp(28px, 5vw, 56px); border-radius: 24px; background: var(--navy); color: #C9D7EF; }
.case-quote::before { content: '“'; display: block; font-family: var(--head); font-size: 4rem; line-height: .7; color: #5B8DEF; margin-bottom: 8px; }
.case-quote blockquote { max-width: 40ch; font-family: var(--head); font-weight: 600; font-size: clamp(1.3rem, 3vw, 1.9rem); line-height: 1.35; letter-spacing: -.015em; color: #fff; }
.case-quote figcaption { margin-top: 18px; font-size: .98rem; }
@media (max-width: 860px) {
    .case-head { grid-template-columns: 1fr; align-items: start; }
    .case-block { grid-template-columns: 1fr; }
}
@media (max-width: 560px) {
    .case-actions .btn { width: 100%; }
    .case-meta > div { flex-basis: 50%; padding: 14px 12px 14px 0; }
    .case-meta > div + div { padding-left: 0; border-left: 0; }
    .case-meta > div:nth-child(even) { padding-left: 14px; border-left: 1px solid var(--line); }
    .case-meta > div:nth-child(n+3) { border-top: 1px solid var(--line); }
}

/* Satu proyek lain saja: tampilkan melebar agar tidak menyisakan ruang kosong */
@media (min-width: 761px) {
    .works > .work:only-child { grid-column: 1 / -1; display: grid; grid-template-columns: 1.3fr 1fr; gap: 32px; align-items: center; }
    .works > .work:only-child > .work-meta { padding: 0; }
}
