@extends('layouts.site')

@section('title', 'Danova Digital — Jasa Pembuatan Website UMKM & Bisnis')
@section('description', 'Jasa pembuatan website untuk UMKM mulai Rp500 ribu dan website bisnis atau company profile. Lihat hasilnya dulu sebelum lunas. Konsultasi gratis via WhatsApp.')

@section('content')
    {{-- 1. Hero --}}
    <section class="hero">
        <div class="wrap">
            <span class="eyebrow">Jasa pembuatan website</span>
            <h1>Website rapi untuk usaha Anda, kami buatkan sampai online.</h1>
            <p class="lead">Cukup ceritakan usahanya. Desain, domain, dan hosting kami yang urus.</p>
            <div class="btn-row">
                @include('partials.wa-button', ['label' => 'Chat WhatsApp', 'context' => 'home_hero', 'message' => 'Halo Danova, saya mau tanya soal pembuatan website.'])
            </div>
        </div>
    </section>

    {{-- 2. Two doors --}}
    <section id="layanan" class="section section-alt">
        <div class="wrap">
            <div class="section-head">
                <h2>Pilih yang paling sesuai</h2>
            </div>
            <div class="grid grid-2">
                <a href="{{ route('umkm') }}" class="card card-door">
                    @include('partials.icon', ['name' => 'store'])
                    <h3>Saya UMKM</h3>
                    <p>Website usaha mulai Rp500 ribu. Produk dan harga bisa kamu ubah sendiri dari HP.</p>
                    <span class="text-link">Lihat paket UMKM →</span>
                </a>
                <a href="{{ route('bisnis') }}" class="card card-door">
                    @include('partials.icon', ['name' => 'building'])
                    <h3>Bisnis, company, atau profesional</h3>
                    <p>Company profile, landing page iklan, dan sistem kustom yang membuat calon klien percaya.</p>
                    <span class="text-link">Lihat layanan bisnis →</span>
                </a>
            </div>
        </div>
    </section>

    {{-- 3. Real work (only shown when projects exist) --}}
    @if ($projects->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="section-head"><h2>Hasil karya</h2></div>
                <div class="grid grid-3 scroll-x">
                    @foreach ($projects as $project)
                        @php($img = $project->hero_image ? asset('storage/' . $project->hero_image) : $project->hero_image_url)
                        <a href="{{ route('work.detail', $project->slug) }}" class="card case" style="text-decoration:none;color:inherit" data-track-portfolio="home" data-project-id="{{ $project->id }}">
                            @if ($img)<img src="{{ $img }}" alt="Tampilan website {{ $project->title }}" loading="lazy" decoding="async" width="640" height="400">@endif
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
                <h2>Aman dan jelas sejak awal</h2>
            </div>
            <div class="grid grid-3">
                <div class="card feature">
                    @include('partials.icon', ['name' => 'eye'])
                    <div>
                        <h3>Lihat dulu, baru lunas</h3>
                        <p>Bayar 50% di awal. Sisanya setelah Anda cek dan setuju dengan hasilnya.</p>
                    </div>
                </div>
                <div class="card feature">
                    @include('partials.icon', ['name' => 'shield'])
                    <div>
                        <h3>Garansi 30 hari</h3>
                        <p>Ada error setelah online? Kami perbaiki tanpa biaya.</p>
                    </div>
                </div>
                <div class="card feature">
                    @include('partials.icon', ['name' => 'chat'])
                    <div>
                        <h3>Ada yang bisa dihubungi</h3>
                        <p>Chat dibalas langsung oleh tim kami. <a href="{{ route('tentang') }}">Kenalan dengan kami</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Closing CTA --}}
    <section class="section">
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
