@php
    $setting = fn (string $key, $default = null) => optional($settings->get($key))->value ?? $default;
    $waDigits = \App\Models\SiteSetting::normalizeWhatsappNumber((string) $setting('contact.whatsapp', '6285111044812'));
    $defaultWaMessage = $setting('contact.whatsapp_prefill') ?: 'Halo Danova, saya mau tanya soal pembuatan website.';
    $hasTeam = filled($setting('team.members'));
    $hasFaq = \App\Models\Faq::query()->where('is_published', true)->exists();
    $ga4Id = $setting('tracking.ga4_id');
    $metaPixelId = $setting('tracking.meta_pixel_id');
    $pageTitle = trim($__env->yieldContent('title', 'Danova Digital'));
    $pageDescription = trim($__env->yieldContent('description', 'Studio pembuatan website untuk UMKM, bisnis, dan profesional di Indonesia. Lihat hasil karya kami dan ceritakan usaha Anda.'));
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @unless ($preview ?? false)
        <link rel="canonical" href="{{ url()->current() }}">
    @endunless
    <meta name="robots" content="{{ ($preview ?? false) ? 'noindex,nofollow' : 'index,follow' }}">
    <meta name="theme-color" content="#2454A5">
    <link rel="icon" type="image/png" href="/images/DanovaFavicon-192.png">
    <link rel="apple-touch-icon" href="/images/DanovaFavicon-192.png">
    @include('partials.social-meta', ['socialTitle' => $pageTitle, 'socialDescription' => $pageDescription, 'socialImage' => null])
    @include('partials.organization-schema', [
        'organizationEmail' => $setting('contact.email'),
        'organizationPhone' => $waDigits ? '+' . $waDigits : null,
        'organizationCity' => $setting('contact.city'),
        'organizationAddress' => $setting('contact.address'),
        'organizationSameAs' => \App\Support\SiteProfile::sameAs($settings->pluck('value')->all()),
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&family=Instrument+Sans:wght@400;600&display=optional">

    <style>
        @include('partials.site-styles')
        @include('partials.floating-whatsapp-styles')
    </style>
</head>

<body>
    <a href="#content" class="skip-link">Langsung ke isi</a>

    <header class="site-header" id="header">
        <div class="wrap header-row">
            <a href="{{ route('landing') }}" class="brand" aria-label="Danova Digital, ke beranda">
                @include('partials.danova-logo')
            </a>

            <nav class="nav" id="site-nav" aria-label="Navigasi utama">
                <a href="{{ route('landing') }}#layanan">Layanan</a>
                <a href="{{ route('landing') }}#portofolio">Karya</a>
                <a href="{{ route('landing') }}#proses">Cara kerja</a>
                <a href="{{ route('tentang') }}">Tentang</a>
            </nav>

            <div class="header-actions">
                @include('partials.wa-button', [
                    'label' => 'Chat WhatsApp',
                    'context' => 'header',
                    'message' => trim($__env->yieldContent('wa_message', $defaultWaMessage)),
                    'class' => 'btn btn-wa btn-sm',
                ])
                <button type="button" class="menu-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="site-nav">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>
    </header>

    <main id="content">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap footer-grid">
            <div class="footer-brand">
                <a href="{{ route('landing') }}" class="brand" aria-label="Danova Digital, ke beranda">
                    @include('partials.danova-logo')
                </a>
                <p>Studio pembuatan website untuk UMKM, bisnis, dan profesional di Indonesia. Rapi di layar, jelas bagi pelanggan, mudah diurus pemiliknya.</p>
                @include('partials.wa-button', ['label' => 'Chat WhatsApp', 'context' => 'footer', 'message' => $defaultWaMessage, 'class' => 'btn btn-white btn-sm'])
            </div>
            <nav class="footer-col" aria-label="Jelajahi">
                <h2>Jelajahi</h2>
                <a href="{{ route('landing') }}#layanan">Layanan</a>
                <a href="{{ route('landing') }}#portofolio">Hasil karya</a>
                <a href="{{ route('landing') }}#proses">Cara kerja</a>
                @if ($hasFaq)<a href="{{ route('landing') }}#faq">Tanya jawab</a>@endif
            </nav>
            <nav class="footer-col" aria-label="Danova">
                <h2>Danova</h2>
                <a href="{{ route('tentang') }}">Tentang kami</a>
                <a href="{{ route('tentang') }}#cerita">Cerita kami</a>
                @if ($hasTeam)<a href="{{ route('tentang') }}#tim">Tim</a>@endif
                <a href="{{ url('/contact') }}">Kontak (Contact)</a>
                <a href="{{ url('/terms') }}">Syarat layanan (Terms)</a>
            </nav>
            <div class="footer-col">
                <h2>Hubungi</h2>
                <a href="{{ route('out.whatsapp', ['context' => 'footer_number']) }}" rel="nofollow" data-track-wa="footer_number">+{{ $waDigits }}</a>
                @if ($setting('contact.email'))<a href="mailto:{{ $setting('contact.email') }}">{{ $setting('contact.email') }}</a>@endif
                @if ($setting('contact.hours'))<span>{{ $setting('contact.hours') }}</span>@endif
                @if ($setting('contact.city'))<span>{{ $setting('contact.city') }}</span>@endif
            </div>
        </div>
        <div class="wrap footer-bottom">
            <span>© {{ date('Y') }} Danova Digital. Semua hak dilindungi.</span>
            <span>Dirancang dan dibangun di Indonesia.</span>
        </div>
    </footer>

    @include('partials.floating-whatsapp', ['whatsappContext' => [
        'context' => 'mobile_floating',
        'message' => trim($__env->yieldContent('wa_message', $defaultWaMessage)),
    ]])

    @unless ($preview ?? false)
        <script>window.DANOVA = { track: @json(route('track', [], false)), gid: @json($ga4Id), mid: @json($metaPixelId) };</script>
    @endunless
    <script defer src="{{ asset('js/site.js') }}?v=7"></script>
</body>

</html>
