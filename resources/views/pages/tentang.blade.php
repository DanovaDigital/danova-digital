@extends('layouts.site')

@php
    $setting = fn (string $key, $default = null) => optional($settings->get($key))->value ?? $default;
    $email = $setting('contact.email', 'danovaagency@gmail.com');
    $waDigits = \App\Models\SiteSetting::normalizeWhatsappNumber((string) $setting('contact.whatsapp', '6281234567890'));
@endphp

@section('title', 'Tentang Danova Digital — Tim, Kontak, dan Garansi')
@section('description', 'Kenali tim Danova Digital: siapa kami, cara menghubungi, jam respons, cara pembayaran, dan garansi 30 hari untuk setiap website.')

@section('content')
    <section class="hero">
        <div class="wrap narrow">
            <span class="eyebrow">Tentang kami</span>
            <h1>Orang di balik Danova Digital</h1>
            <p class="lead">Kami membuatkan website untuk UMKM dan bisnis supaya lebih mudah ditemukan dan dipercaya pelanggan.</p>
        </div>
    </section>

    <section class="section section-alt">
        <div class="wrap narrow">
            <div class="card placeholder feature">
                <div>
                    <h2 style="font-size:1.3rem">[ISI: Nama pemilik / tim]</h2>
                    <p>[ISI: foto tim, peran masing-masing, dan cerita singkat sejak kapan membuat website.]</p>
                    <p>[ISI: legalitas jika ada, mis. NIB atau badan usaha.]</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap narrow">
            <div class="section-head"><h2>Cara kerja yang jelas</h2></div>
            <ul class="checklist">
                <li><span><strong>Pembayaran 50% + 50%.</strong> DP setelah kesepakatan. Pelunasan setelah Anda melihat pratinjau dan setuju.</span></li>
                <li><span><strong>Garansi 30 hari.</strong> Perbaikan bug dan error tanpa biaya. Perubahan desain atau konten di luar brief dihitung terpisah. [ISI: konfirmasi detail garansi]</span></li>
            </ul>
        </div>
    </section>

    <section id="kontak" class="section section-alt">
        <div class="wrap narrow">
            <div class="section-head"><h2>Kontak</h2></div>
            <div class="grid grid-2">
                <div class="card feature">
                    @include('partials.icon', ['name' => 'chat'])
                    <div><h3>WhatsApp</h3><p>+{{ $waDigits }}</p></div>
                </div>
                <div class="card feature">
                    @include('partials.icon', ['name' => 'mail'])
                    <div><h3>Email</h3><p><a href="mailto:{{ $email }}">{{ $email }}</a></p></div>
                </div>
                <div class="card feature">
                    @include('partials.icon', ['name' => 'clock'])
                    <div><h3>Jam respons</h3><p>{{ $setting('contact.hours', '[ISI: mis. Senin–Sabtu, 09.00–18.00 WIB]') }}</p></div>
                </div>
                <div class="card feature">
                    @include('partials.icon', ['name' => 'building'])
                    <div><h3>Kota</h3><p>{{ $setting('contact.city', '[ISI: kota / alamat]') }}</p></div>
                </div>
            </div>
            <div class="btn-row">
                @include('partials.wa-button', ['label' => 'Chat WhatsApp', 'context' => 'tentang_contact', 'message' => 'Halo Danova, saya mau tanya soal pembuatan website.'])
            </div>
        </div>
    </section>
@endsection
