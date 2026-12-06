    .mobile-whatsapp {
        position: fixed;
        z-index: 900;
        right: max(24px, env(safe-area-inset-right));
        bottom: max(24px, env(safe-area-inset-bottom));
        display: grid;
        place-items: center;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #16A34A;
        color: #fff;
        box-shadow: 0 6px 20px -4px rgba(22, 163, 74, .55);
        transition: transform .2s;
    }
    .mobile-whatsapp:hover { transform: scale(1.06); }
    .mobile-whatsapp svg { width: 30px; height: 30px; }
    .mobile-whatsapp:focus-visible { outline: 3px solid #2454a5; outline-offset: 3px; }
    @media (max-width: 767px) {
        .mobile-whatsapp { width: 56px; height: 56px; right: max(16px, env(safe-area-inset-right)); bottom: max(16px, env(safe-area-inset-bottom)); }
        body:has(.quick-brief :focus) .mobile-whatsapp,
        body:has(.nav.is-open) .mobile-whatsapp { display: none; }
        footer { padding-bottom: max(5rem, calc(4.5rem + env(safe-area-inset-bottom))); }
    }
