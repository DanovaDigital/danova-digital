@extends('layouts.site')

@section('title', 'Danova Digital — Jasa Pembuatan Website UMKM & Bisnis')
@section('description', 'Jasa pembuatan website untuk UMKM mulai Rp500 ribu dan website bisnis atau company profile. Lihat hasilnya dulu sebelum lunas. Konsultasi gratis via WhatsApp.')

@section('content')
    {{-- 1. Hero --}}
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                <span class="eyebrow">Jasa pembuatan website</span>
                <h1>Website rapi untuk usaha Anda, <span class="hl">kami buatkan</span> sampai online.</h1>
                <p class="lead">Cukup ceritakan usahanya. Desain, domain, dan hosting kami yang urus.</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => 'Chat WhatsApp', 'context' => 'home_hero', 'message' => 'Halo Danova, saya mau tanya soal pembuatan website.'])
                    <a href="#layanan" class="btn btn-ghost">Lihat pilihan</a>
                </div>
                <ul class="trust-row">
                    <li>Konsultasi gratis</li>
                    <li>Lihat dulu, baru lunas</li>
                    <li>Garansi 30 hari</li>
                </ul>
            </div>
            @include('partials.hero-mockup', ['variant' => 'home'])
        </div>
    </section>

    {{-- 2. Two doors --}}
    <section id="layanan" class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Layanan</span>
                <h2>Pilih yang paling sesuai</h2>
            </div>
            <div class="doors">
                <a href="{{ route('umkm') }}" class="door door-umkm">
                    <span class="door-tag">Rp500rb</span>
                    @include('partials.icon', ['name' => 'store'])
                    <h3>Saya UMKM</h3>
                    <p>Website usaha dengan hosting dan domain. Produk dan harga bisa kamu ubah sendiri dari HP.</p>
                    <span class="door-go">Lihat paket UMKM <span aria-hidden="true">→</span></span>
                </a>
                <a href="{{ route('bisnis') }}" class="door door-bisnis">
                    @include('partials.icon', ['name' => 'building'])
                    <h3>Bisnis, company, atau profesional</h3>
                    <p>Company profile, landing page iklan, dan sistem kustom yang membuat calon klien percaya.</p>
                    <span class="door-go">Lihat layanan bisnis <span aria-hidden="true">→</span></span>
                </a>
            </div>
        </div>
    </section>

    {{-- 3. Real work (only shown when projects exist) --}}
    @if ($projects->isNotEmpty())
        <section class="section section-alt">
            <div class="wrap">
                <div class="section-head">
                    <span class="kicker">Portofolio</span>
                    <h2>Hasil karya</h2>
                </div>
                <div class="grid grid-3 scroll-x">
                    @foreach ($projects as $project)
                        @php($img = $project->hero_image ? asset('storage/' . $project->hero_image) : $project->hero_image_url)
                        <a href="{{ route('work.detail', $project->slug) }}" class="card case" style="text-decoration:none;color:inherit" data-track-portfolio="home" data-project-id="{{ $project->id }}">
                            @if ($img)<img src="{{ $img }}" alt="Tampilan website {{ $project->title }}" loading="lazy" decoding="async" width="640" height="400">@endif
                            @if ($project->industry)<p class="small muted">{{ $project->industry }}</p>@endif
                            <h3>{{ $project->title }}</h3>
                        </a>
                    @endforeach
                </div>
                <p class="swipe-hint">Geser untuk lihat lainnya →</p>
            </div>
        </section>
    @endif

    {{-- 4. Trust --}}
    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Kenapa aman</span>
                <h2>Jelas sejak awal, tanpa was-was</h2>
            </div>
            <div class="grid grid-3">
                <div class="card feature-stack">
                    @include('partials.icon', ['name' => 'eye'])
                    <h3>Lihat dulu, baru lunas</h3>
                    <p>Bayar 50% di awal. Sisanya setelah Anda cek dan setuju dengan hasilnya.</p>
                </div>
                <div class="card feature-stack">
                    @include('partials.icon', ['name' => 'shield'])
                    <h3>Garansi 30 hari</h3>
                    <p>Ada error setelah online? Kami perbaiki tanpa biaya.</p>
                </div>
                <div class="card feature-stack">
                    @include('partials.icon', ['name' => 'chat'])
                    <h3>Ada yang bisa dihubungi</h3>
                    <p>Chat dibalas langsung oleh tim kami. <a href="{{ route('tentang') }}">Kenalan dengan kami</a>.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Closing CTA --}}
    <section class="section" style="padding-top:0">
        <div class="wrap">
            <div class="cta-band">
                <h2>Masih bingung mulai dari mana?</h2>
                <p>Ceritakan usaha Anda. Kami bantu sarankan yang paling pas. Konsultasi gratis.</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => 'Chat WhatsApp', 'context' => 'home_cta', 'message' => 'Halo Danova, saya mau konsultasi soal website untuk usaha saya.'])
                </div>
            </div>
        </div>
    </section>
@endsection
