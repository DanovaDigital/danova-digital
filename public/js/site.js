(() => {
    const cfg = window.DANOVA || {};
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    // Optional analytics tags. IDs come from admin settings (tracking.ga4_id / tracking.meta_pixel_id);
    // they load after the page is interactive so they never block first paint.
    function loadTags() {
        if (cfg.gid) {
            const s = document.createElement('script');
            s.async = true;
            s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(cfg.gid);
            document.head.appendChild(s);
            window.dataLayer = window.dataLayer || [];
            window.gtag = function () { window.dataLayer.push(arguments); };
            window.gtag('js', new Date());
            window.gtag('config', cfg.gid);
        }
        if (cfg.mid && !window.fbq) {
            /* eslint-disable */
            !function (f, b, e, v, n, t, s) { if (f.fbq) return; n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments) }; if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0'; n.queue = []; t = b.createElement(e); t.async = !0; t.src = v; s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t, s) }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            /* eslint-enable */
            window.fbq('init', cfg.mid);
            window.fbq('track', 'PageView');
        }
    }
    if (document.readyState === 'complete') setTimeout(loadTags, 1500);
    else window.addEventListener('load', () => setTimeout(loadTags, 1500));

    // One place to fire an event: dataLayer (GTM), gtag (GA4), fbq (Meta) and our own dashboard.
    const fbEvents = { whatsapp_click: 'Contact', form_submit: 'Lead', portfolio_click: 'ViewContent' };
    function track(event, params = {}, { server = true } = {}) {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event, ...params });
        if (typeof window.gtag === 'function') window.gtag('event', event === 'form_submit' ? 'generate_lead' : event, params);
        if (typeof window.fbq === 'function' && fbEvents[event]) window.fbq('track', fbEvents[event], params);
        if (!server || !cfg.track) return;
        const body = new FormData();
        body.set('event', event);
        if (params.context) body.set('context', String(params.context).slice(0, 60));
        if (params.project_id) body.set('project_id', params.project_id);
        fetch(cfg.track, { method: 'POST', body, keepalive: true, headers: { 'X-CSRF-TOKEN': csrf || '', Accept: 'application/json' } }).catch(() => {});
    }
    window.danovaTrack = track;

    document.addEventListener('click', e => {
        const wa = e.target.closest('[data-track-wa]');
        if (wa) {
            // /out/whatsapp links are already logged server-side; only direct wa.me links need a server event.
            track('whatsapp_click', { context: wa.dataset.trackWa }, { server: !wa.href.includes('/out/whatsapp') });
        }
        const work = e.target.closest('[data-track-portfolio]');
        if (work) track('portfolio_click', { context: work.dataset.trackPortfolio, project_id: work.dataset.projectId || '' });
    });

    // Bounce on click
    const bouncy = '.btn, .nav a, .menu-toggle, .work, .service, .mobile-whatsapp, .contact-card, .faq summary, .live-chip, .text-link';
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)');
    document.addEventListener('click', e => {
        const el = e.target.closest(bouncy);
        if (!el || calm.matches || !el.animate) return;
        el.animate(
            [{ scale: 1 }, { scale: .93 }, { scale: 1.04 }, { scale: .985 }, { scale: 1 }],
            { duration: 420, easing: 'ease-out' }
        );
    });

    // Mobile menu
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.getElementById('site-nav');
    const setMenu = open => {
        toggle?.setAttribute('aria-expanded', String(open));
        toggle?.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        nav?.classList.toggle('is-open', open);
    };
    toggle?.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
    nav?.addEventListener('click', e => { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') setMenu(false); });

    // Long card lists: show the first few on phones, the rest behind one tap.
    document.querySelectorAll('[data-collapse]').forEach(list => {
        if (list.children.length <= Number(list.dataset.collapse)) return;
        list.classList.add('is-collapsed');
        const more = document.createElement('button');
        more.type = 'button';
        more.className = 'btn btn-ghost btn-block show-more';
        more.textContent = 'Lihat semua ' + list.children.length + ' layanan';
        more.addEventListener('click', () => { list.classList.remove('is-collapsed'); more.remove(); });
        list.after(more);
    });

    // Short brief forms
    document.querySelectorAll('.quick-brief').forEach(box => {
        const form = box.querySelector('form');
        const done = box.querySelector('.form-done');
        const status = box.querySelector('.form-status');
        const button = form.querySelector('button[type="submit"]');
        let busy = false;
        const say = msg => { status.textContent = msg; status.hidden = !msg; };

        form.addEventListener('submit', async e => {
            e.preventDefault();
            if (busy) return;
            const brand = form.brand.value.trim();
            const phone = form.phone.value.trim();
            if (!brand) { say('Isi nama usaha dulu, ya.'); form.brand.focus(); return; }
            if (phone.replace(/\D/g, '').length < 9) { say('Periksa lagi nomor WhatsApp-nya.'); form.phone.focus(); return; }

            busy = true;
            button.disabled = true;
            say('Mengirim…');
            try {
                const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
                if (res.status === 422) {
                    const { errors } = await res.json();
                    say(errors?.phone ? 'Periksa lagi nomor WhatsApp-nya.' : 'Periksa isian, lalu coba lagi.');
                    return;
                }
                if (!res.ok) throw new Error('save failed');
            } catch {
                say('Belum terkirim. Coba lagi atau langsung chat WhatsApp.');
                return;
            } finally {
                busy = false;
                button.disabled = false;
            }

            track('form_submit', { context: box.dataset.context });
            const notes = form.notes.value.trim();
            const text = ['Halo Danova, saya baru isi form di website.', 'Nama: ' + brand, notes ? 'Kebutuhan: ' + notes : ''].filter(Boolean).join('\n');
            const link = done.querySelector('a');
            link.href = box.dataset.wa + '?text=' + encodeURIComponent(text);
            form.hidden = true;
            box.querySelector('.form-title')?.setAttribute('hidden', '');
            done.hidden = false;
            done.querySelector('h3')?.focus();
        });
    });
})();

// WebMCP: expose a few read-only tools to in-browser agents. They call the same
// /mcp endpoint that serves the MCP server card, so answers match everywhere.
(() => {
    const mc = navigator.modelContext || navigator.modelContextTesting;
    if (!mc || typeof mc.registerTool !== 'function') return;

    const call = async (name, args) => {
        const res = await fetch('/mcp', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ jsonrpc: '2.0', id: 1, method: 'tools/call', params: { name, arguments: args || {} } }),
        });
        const json = await res.json();
        if (json.error) return { content: [{ type: 'text', text: json.error.message }], isError: true };
        return json.result;
    };

    const tools = [
        { name: 'get_business_info', description: 'Profil Danova Digital: deskripsi, email, WhatsApp, jam respons, kota, alamat, dan profil sosial.', inputSchema: { type: 'object', properties: {} } },
        { name: 'list_projects', description: 'Daftar hasil karya (portofolio) Danova Digital yang sudah dipublikasikan.', inputSchema: { type: 'object', properties: {} } },
        { name: 'get_project', description: 'Detail satu hasil karya: klien, bidang, tantangan, solusi, dan fitur.', inputSchema: { type: 'object', properties: { slug: { type: 'string', description: 'Slug karya dari list_projects.' } }, required: ['slug'] } },
        { name: 'get_whatsapp_link', description: 'Buat tautan WhatsApp untuk menghubungi Danova, dengan pesan awal opsional. Hanya membuat tautan, tidak mengirim pesan.', inputSchema: { type: 'object', properties: { message: { type: 'string', description: 'Pesan awal (opsional).' } } } },
    ];

    tools.forEach((tool) => {
        try {
            mc.registerTool({ ...tool, annotations: { readOnlyHint: true }, execute: (args) => call(tool.name, args) });
        } catch (e) { /* already registered or API changed: the page works without it */ }
    });
})();
