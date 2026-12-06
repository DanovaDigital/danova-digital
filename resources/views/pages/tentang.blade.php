@extends('layouts.site')

@php
    $setting = fn (string $key, $default = null) => optional($settings->get($key))->value ?? $default;
    $email = $setting('contact.email', 'tanya@danovadigital.com');
    $waDigits = \App\Models\SiteSetting::normalizeWhatsappNumber((string) $setting('contact.whatsapp', '6285111044812'));
    $waMessage = 'Halo Danova, saya mau tanya soal pembuatan website.';
@endphp

@section('title', 'Tentang Danova Digital — Tim, Kontak, dan Garansi')
@section('description', 'Kenali Danova Digital: cara kami bekerja, cara pembayaran, garansi 30 hari, dan kontak yang bisa dihubungi.')

@section('content')
    <section class="hero">
        <div class="wrap about-hero">
            <div>
                <span class="eyebrow">Tentang kami</span>
                <h1>Kami membuatkan website supaya usaha Anda <span class="hl">mudah dipercaya</span>.</h1>
            </div>
            <div class="about-intro">
                <p class="lead">Danova Digital membantu UMKM dan bisnis di Indonesia punya website yang rapi, mudah ditemukan di Google, dan membuat calon pelanggan menghubungi.</p>
                <p>Anda bicara langsung dengan orang yang mengerjakan website Anda, dari konsultasi pertama sampai website online.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Prinsip kerja</span>
                <h2>Yang selalu kami pegang</h2>
            </div>
            <div class="values">
                <div>@include('partials.icon', ['name' => 'eye'])<h3>Lihat dulu, baru lunas</h3><p>DP 50% setelah kesepakatan. Pelunasan setelah Anda melihat pratinjau dan setuju.</p></div>
                <div>@include('partials.icon', ['name' => 'shield'])<h3>Garansi 30 hari</h3><p>Perbaikan bug dan error tanpa biaya. Perubahan di luar kesepakatan dihitung terpisah.</p></div>
                <div>@include('partials.icon', ['name' => 'key'])<h3>Website milik Anda</h3><p>Domain, akses, dan kode diserahkan. Anda tidak terkunci pada kami.</p></div>
                <div>@include('partials.icon', ['name' => 'users'])<h3>Satu kontak, langsung</h3><p>Tidak dioper-oper. Yang Anda ajak chat adalah yang mengerjakan.</p></div>
            </div>
        </div>
    </section>

    @include('partials.sections.process', ['alt' => true])

    <section id="kontak" class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Kontak</span>
                <h2>Hubungi kami</h2>
            </div>
            <div class="contact-cards">
                <a class="contact-card" href="{{ route('out.whatsapp', ['context' => 'tentang_contact', 'message' => $waMessage]) }}" rel="nofollow" data-track-wa="tentang_contact">
                    @include('partials.icon', ['name' => 'whatsapp'])
                    <span class="cc-label">WhatsApp</span>
                    <span class="cc-value">+{{ $waDigits }}</span>
                </a>
                <a class="contact-card" href="mailto:{{ $email }}">
                    @include('partials.icon', ['name' => 'mail'])
                    <span class="cc-label">Email</span>
                    <span class="cc-value">{{ $email }}</span>
                </a>
                @if ($setting('contact.hours'))
                    <div class="contact-card">
                        @include('partials.icon', ['name' => 'clock'])
                        <span class="cc-label">Jam respons</span>
                        <span class="cc-value">{{ $setting('contact.hours') }}</span>
                    </div>
                @endif
                @if ($setting('contact.address') || $setting('contact.city'))
                    <div class="contact-card">
                        @include('partials.icon', ['name' => 'pin'])
                        <span class="cc-label">Lokasi</span>
                        <span class="cc-value">{{ $setting('contact.address') ?: $setting('contact.city') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
