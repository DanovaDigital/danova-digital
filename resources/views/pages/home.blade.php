@extends('layouts.site')

@section('title', 'Danova Digital — Jasa Pembuatan Website UMKM & Bisnis')
@section('description', 'Jasa pembuatan website untuk UMKM dan bisnis atau company profile. Lihat hasilnya dulu sebelum lunas, garansi 30 hari. Konsultasi gratis via WhatsApp.')

@section('content')
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                <span class="eyebrow">Jasa pembuatan website</span>
                <h1>Website rapi untuk usaha Anda, <span class="hl">kami buatkan</span> sampai online.</h1>
                <p class="lead">Cukup ceritakan usahanya. Desain, domain, dan hosting kami yang urus.</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => 'Chat WhatsApp', 'context' => 'home_hero', 'message' => 'Halo Danova, saya mau tanya soal pembuatan website.'])
                    <a href="#portofolio" class="btn btn-ghost">Lihat portofolio</a>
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

    <section id="layanan" class="section section-alt">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Layanan</span>
                <h2>Pilih yang paling sesuai</h2>
            </div>
            <div class="doors">
                <a href="{{ route('umkm') }}" class="door door-umkm">
                    @include('partials.icon', ['name' => 'store'])
                    <h3>Website UMKM</h3>
                    <p>Untuk warung, toko, dan jasa lokal. Produk dan foto bisa diubah sendiri dari HP.</p>
                    <span class="door-go">Lihat detail <span aria-hidden="true">→</span></span>
                </a>
                <a href="{{ route('bisnis') }}" class="door door-bisnis">
                    @include('partials.icon', ['name' => 'building'])
                    <h3>Website Bisnis</h3>
                    <p>Company profile, landing page iklan, dan sistem kustom untuk perusahaan dan profesional.</p>
                    <span class="door-go">Lihat detail <span aria-hidden="true">→</span></span>
                </a>
            </div>
        </div>
    </section>

    @include('partials.sections.portfolio', ['context' => 'home', 'title' => 'Hasil karya kami'])
    @include('partials.sections.process', ['alt' => true])
    @include('partials.sections.contact', ['service' => 'konsultasi', 'context' => 'home_contact', 'message' => 'Halo Danova, saya mau konsultasi soal website untuk usaha saya.'])
@endsection
