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

    <section id="kenapa" class="section">
        <div class="wrap why">
            <div>
                <span class="kicker">Kenapa Danova</span>
                <h2>Jelas sejak awal, tanpa was-was</h2>
                <p>Kami tim kecil yang fokus membuat website untuk usaha di Indonesia. Anda bicara langsung dengan orang yang mengerjakan website Anda.</p>
                <a href="{{ route('tentang') }}" class="text-link">Kenalan dengan kami <span aria-hidden="true">→</span></a>
            </div>
            <ul class="why-list">
                <li>@include('partials.icon', ['name' => 'eye'])<div><h3>Lihat dulu, baru lunas</h3><p>Bayar 50% di awal. Sisanya setelah Anda cek dan setuju.</p></div></li>
                <li>@include('partials.icon', ['name' => 'shield'])<div><h3>Garansi 30 hari</h3><p>Ada error setelah online? Kami perbaiki tanpa biaya.</p></div></li>
                <li>@include('partials.icon', ['name' => 'key'])<div><h3>Website milik Anda</h3><p>Akses penuh diserahkan. Tidak terkunci pada kami.</p></div></li>
            </ul>
        </div>
    </section>

    @include('partials.sections.faq', ['alt' => true, 'context' => 'home_faq', 'items' => [
        ['Berapa biaya pembuatan website?', 'Website UMKM mulai dari paket hemat yang sudah termasuk hosting dan domain. Untuk website bisnis, biaya disesuaikan kebutuhan dan Anda terima penawaran tertulis setelah konsultasi gratis.'],
        ['Berapa lama pengerjaannya?', 'Tergantung jumlah halaman dan fitur. Perkiraan waktunya kami sampaikan di awal, sebelum Anda membayar.'],
        ['Saya belum tahu butuh website seperti apa.', 'Tidak masalah. Ceritakan usaha Anda lewat WhatsApp, kami bantu sarankan yang paling pas.'],
        ['Bagaimana sistem pembayarannya?', '50% di awal, 50% setelah Anda melihat hasilnya dan setuju.'],
        ['Kalau ada masalah setelah website online?', 'Ada garansi 30 hari untuk perbaikan error tanpa biaya. Setelah itu kami tetap bisa bantu perawatan.'],
    ]])
    @include('partials.sections.contact', ['service' => 'konsultasi', 'context' => 'home_contact', 'message' => 'Halo Danova, saya mau konsultasi soal website untuk usaha saya.'])
@endsection
