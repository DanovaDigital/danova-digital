:root {
    --ink: #142746;
    --text: #3b4a63;
    --muted: #5b6880;
    --accent: #2454A5;
    --accent-dark: #193D7F;
    --accent-soft: #EAF3FF;
    --paper: #F7FAFF;
    --line: #DBE8F8;
    --white: #fff;
    --radius: 16px;
    --head: 'Poppins', ui-sans-serif, system-ui, sans-serif;
    --body: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif;
}
*, *::before, *::after { box-sizing: border-box; }
* { margin: 0; }
html { scroll-behavior: smooth; scroll-padding-top: 80px; -webkit-text-size-adjust: 100%; }
body { font-family: var(--body); font-size: 17px; line-height: 1.6; color: var(--text); background: var(--paper); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
img, svg { display: block; max-width: 100%; }
a { color: var(--accent); }
h1, h2, h3 { font-family: var(--head); color: var(--ink); line-height: 1.15; letter-spacing: -.02em; text-wrap: balance; }
h1 { font-size: clamp(2rem, 6vw, 3.25rem); }
h2 { font-size: clamp(1.6rem, 4vw, 2.25rem); }
h3 { font-size: 1.15rem; letter-spacing: -.01em; }
p { text-wrap: pretty; }
:focus-visible { outline: 3px solid var(--accent); outline-offset: 3px; }
@media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } * { transition: none !important; } }

.wrap { width: 100%; max-width: 1120px; margin: 0 auto; padding: 0 20px; }
.narrow { max-width: 760px; }
.skip-link { position: absolute; left: -999px; top: 8px; z-index: 2000; background: var(--white); padding: 10px 16px; border-radius: 8px; }
.skip-link:focus { left: 8px; }
.muted { color: var(--muted); }
.sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; border: 0; }
.small { font-size: .9rem; }
.center { text-align: center; }

/* Header */
.site-header { position: sticky; top: 0; z-index: 1000; background: rgba(255,255,255,.96); border-bottom: 1px solid var(--line); }
.header-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 68px; }
.brand { display: inline-flex; align-items: center; min-height: 44px; }
.danova-logo { width: auto; height: 28px; max-width: 150px; object-fit: contain; object-position: left center; }
.nav { display: flex; gap: 28px; }
.nav a { color: var(--ink); text-decoration: none; font-weight: 600; font-size: .95rem; display: inline-flex; align-items: center; min-height: 44px; }
.nav a:hover { color: var(--accent); }
.header-actions { display: flex; align-items: center; gap: 8px; }
.menu-toggle { display: none; width: 44px; height: 44px; place-items: center; border: 1px solid var(--line); border-radius: 12px; background: var(--white); color: var(--ink); cursor: pointer; }
@media (max-width: 860px) {
    .menu-toggle { display: grid; }
    .nav { display: none; position: absolute; top: 100%; left: 0; right: 0; flex-direction: column; gap: 0; padding: 8px 20px 16px; background: var(--white); border-bottom: 1px solid var(--line); box-shadow: 0 12px 24px rgba(20,39,70,.08); }
    .nav.is-open { display: flex; }
    .nav a { min-height: 48px; border-bottom: 1px solid var(--line); }
}
@media (max-width: 420px) { .header-actions .btn-sm span { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; } .header-actions .btn-sm { padding: 0 12px; min-width: 44px; } }

/* Buttons */
.btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 52px; padding: 0 24px; border-radius: 14px; font: 600 1rem/1.2 var(--body); text-decoration: none; border: 2px solid transparent; cursor: pointer; transition: background-color .2s, border-color .2s; }
.btn-primary { background: var(--accent); color: var(--white); }
.btn-primary:hover { background: var(--accent-dark); }
.btn-ghost { background: var(--white); color: var(--accent); border-color: var(--line); }
.btn-ghost:hover { border-color: var(--accent); }
.btn-sm { min-height: 44px; padding: 0 16px; font-size: .95rem; border-radius: 12px; }
.btn-block { width: 100%; }
.btn-row { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
@media (max-width: 560px) { .btn-row .btn { width: 100%; } }
.text-link { display: inline-flex; align-items: center; min-height: 44px; font-weight: 600; text-decoration: none; }
.text-link:hover { text-decoration: underline; }

/* Sections */
.section { padding: clamp(56px, 9vw, 96px) 0; }
.section-alt { background: var(--white); border-block: 1px solid var(--line); }
.section-head { max-width: 640px; margin-bottom: 36px; }
.section-head p { margin-top: 10px; }
.eyebrow { display: inline-block; font-size: .85rem; font-weight: 600; color: var(--accent); background: var(--accent-soft); padding: 6px 12px; border-radius: 999px; margin-bottom: 16px; }
.hero { padding: clamp(48px, 9vw, 104px) 0 clamp(48px, 8vw, 88px); }
.hero h1 { max-width: 18ch; }
.hero .lead { font-size: clamp(1.05rem, 2.2vw, 1.25rem); max-width: 40rem; margin-top: 18px; }
.hero-note { margin-top: 16px; font-size: .95rem; color: var(--muted); }

/* Cards & grids */
.grid { display: grid; gap: 16px; }
.grid-2 { grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr)); }
.grid-3 { grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); }
.card { background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); padding: 24px; }
.card h3 + p { margin-top: 6px; }
.card-door { display: flex; flex-direction: column; gap: 10px; padding: 28px; text-decoration: none; color: inherit; border-width: 2px; transition: border-color .2s; }
.card-door:hover { border-color: var(--accent); }
.card-door .text-link { margin-top: auto; }
.icon { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; background: var(--accent-soft); color: var(--accent); flex: none; }
.icon svg { width: 22px; height: 22px; }
.feature { display: flex; gap: 14px; align-items: flex-start; }
.placeholder { border-style: dashed; background: #fffdf5; border-color: #e6cf7a; color: #6b5a14; }

/* Package */
.package { max-width: 640px; margin: 0 auto; background: var(--white); border: 2px solid var(--accent); border-radius: 20px; padding: clamp(24px, 5vw, 40px); }
.price { font-family: var(--head); color: var(--ink); font-size: clamp(2.2rem, 7vw, 3rem); line-height: 1.1; margin: 6px 0 4px; }
.price small { font-family: var(--body); font-size: 1rem; color: var(--muted); font-weight: 400; }
.checklist { list-style: none; padding: 0; display: grid; gap: 16px; margin: 24px 0; }
.checklist li { display: flex; gap: 12px; }
.checklist li::before { content: ''; flex: none; width: 24px; height: 24px; margin-top: 2px; border-radius: 50%; background: var(--accent-soft) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232454A5' stroke-width='3'%3E%3Cpath d='M6 12l4 4 8-8'/%3E%3C/svg%3E") center/14px no-repeat; }
.checklist strong { color: var(--ink); }
.addon { padding: 16px; border-radius: 12px; background: var(--paper); font-size: .95rem; }

/* Steps */
.steps { list-style: none; padding: 0; display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); counter-reset: step; }
.steps li { counter-increment: step; background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); padding: 24px; }
.steps li::before { content: counter(step); display: grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; background: var(--accent); color: var(--white); font-weight: 600; margin-bottom: 12px; }

/* Case study */
.case dl { display: grid; gap: 12px; margin-top: 16px; }
.case dt { font-size: .8rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--accent); }
.case dd { margin: 2px 0 0; }
.case-note { font-size: .9rem; color: var(--muted); margin-top: 14px; }
.case img { width: 100%; height: auto; aspect-ratio: 16/10; object-fit: cover; border-radius: 12px; margin-bottom: 16px; background: var(--paper); }

/* Quote */
.quote blockquote { color: var(--ink); }
.quote figcaption { margin-top: 12px; font-size: .95rem; color: var(--muted); }

/* FAQ */
.faq { display: grid; gap: 10px; }
.faq details { background: var(--white); border: 1px solid var(--line); border-radius: 14px; }
.faq summary { cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 12px; min-height: 56px; padding: 12px 20px; font-weight: 600; color: var(--ink); }
.faq summary::-webkit-details-marker { display: none; }
.faq summary::after { content: '+'; font-size: 1.4rem; color: var(--accent); }
.faq details[open] summary::after { content: '–'; }
.faq details p { padding: 0 20px 18px; }

/* Form */
.form-card { max-width: 560px; }
.field { display: grid; gap: 6px; margin-bottom: 16px; }
.field label { font-weight: 600; color: var(--ink); }
.field input, .field textarea { width: 100%; min-height: 48px; padding: 12px 14px; font: 16px/1.4 var(--body); color: var(--ink); background: var(--white); border: 1px solid #b9c9e2; border-radius: 12px; }
.field textarea { min-height: 96px; resize: vertical; }
.field input:focus, .field textarea:focus { outline: 3px solid var(--accent-soft); border-color: var(--accent); }
.form-status { margin-top: 12px; font-size: .95rem; }
.form-done { text-align: left; }

/* CTA band */
.cta-band { background: var(--ink); color: #d7e2f4; border-radius: 24px; padding: clamp(32px, 6vw, 56px); text-align: center; }
.cta-band h2 { color: var(--white); }
.cta-band p { margin: 12px auto 0; max-width: 34rem; }
.cta-band .btn-row { justify-content: center; }
.cta-band .btn-primary { background: var(--white); color: var(--ink); }

/* Footer */
.site-footer { border-top: 1px solid var(--line); background: var(--white); padding: 40px 0 24px; }
.footer-row { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 24px; margin-bottom: 20px; }
.footer-row p { margin-top: 8px; }
.footer-links { display: flex; flex-wrap: wrap; gap: 4px 24px; }
.footer-links a { color: var(--ink); text-decoration: none; display: inline-flex; align-items: center; min-height: 44px; }
.footer-links a:hover { color: var(--accent); }
.mobile-whatsapp { color: #fff; }

/* Mobile-first density: shorter pages on phones */
@media (max-width: 640px) {
    body { font-size: 16px; }
    .section { padding: 44px 0; }
    .section-head { margin-bottom: 20px; }
    .hero { padding: 32px 0 40px; }
    .hero .lead { margin-top: 12px; }
    .btn-row { margin-top: 20px; }
    .grid { gap: 12px; }
    .card { padding: 16px; border-radius: 14px; }
    .card-door { padding: 20px; }
    .feature { gap: 12px; }
    .icon { width: 40px; height: 40px; }
    .package { padding: 20px; }
    .checklist { gap: 12px; margin: 16px 0; }
    .placeholder { padding: 12px 14px; font-size: .9rem; }

    /* Short tiles in 2 columns */
    .grid-chips { grid-template-columns: 1fr 1fr; }
    .grid-chips .feature { flex-direction: column; gap: 8px; }
    .grid-chips p { font-size: .9rem; line-height: 1.45; }

    /* Swipeable rows for portfolio and testimonials */
    .scroll-x { display: grid; grid-auto-flow: column; grid-auto-columns: 82%; grid-template-columns: none; overflow-x: auto; scroll-snap-type: x mandatory; margin: 0 -20px; padding: 0 20px 8px; scrollbar-width: none; }
    .scroll-x::-webkit-scrollbar { display: none; }
    .scroll-x > * { scroll-snap-align: start; }
    .swipe-hint { display: block; font-size: .85rem; color: var(--muted); margin-top: 8px; }

    /* Steps: number beside text */
    .steps { gap: 8px; }
    .steps li { display: grid; grid-template-columns: 32px 1fr; column-gap: 12px; padding: 14px 16px; }
    .steps li::before { grid-row: span 2; width: 32px; height: 32px; margin: 0; }

    /* Collapsible long lists */
    .is-collapsed > :nth-child(n+5) { display: none; }
    .show-more { margin-top: 12px; }
}
.swipe-hint { display: none; }
@media (min-width: 641px) { .show-more { display: none !important; } }
