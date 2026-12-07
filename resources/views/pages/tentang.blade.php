@extends('layouts.site')

@php
    $setting = fn (string $key, $default = null) => optional($settings->get($key))->value ?? $default;
    $email = $setting('contact.email', 'tanya@danovadigital.com');
    $waDigits = \App\Models\SiteSetting::normalizeWhatsappNumber((string) $setting('contact.whatsapp', '6285111044812'));
    $waMessage = 'Halo Danova, saya mau kenalan dan cerita soal usaha saya.';

    // Orang di balik Danova. Ganti dengan nama, peran, dan foto asli (taruh foto di public/images/team/).
    // Kartu dengan 'placeholder' => true diberi tanda kuning agar mudah dikenali sebelum diisi.
    $team = [
        ['name' => 'Nama Pendiri', 'role' => 'Founder & Lead Developer', 'bio' => 'Memegang setiap proyek dari obrolan pertama sampai website tayang.', 'photo' => null, 'placeholder' => true],
        ['name' => 'Nama Anggota', 'role' => 'UI/UX Designer', 'bio' => 'Memastikan setiap halaman enak dilihat dan mudah dipakai di HP.', 'photo' => null, 'placeholder' => true],
    ];
    $initials = fn (string $name) => collect(preg_split('/\s+/', trim($name)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp

@section('title', 'Tentang Kami — Danova Digital')
@section('description', 'Cerita di balik Danova Digital: kenapa kami ada, apa yang ingin kami capai, dan siapa orang yang mengerjakan website Anda.')
@section('wa_message', $waMessage)

@section('content')
    <section class="hero">
        <div class="wrap about-hero">
            <div>
                <span class="eyebrow">Tentang Danova</span>
                <h1>Setiap usaha yang baik layak <span class="hl">ditemukan</span> dan dipercaya.</h1>
            </div>
            <div class="about-intro">
                <p class="lead">Danova Digital adalah studio pembuatan website untuk UMKM, bisnis, dan profesional di Indonesia.</p>
                <p>Kami membantu usaha tampil rapi di internet, supaya calon pelanggan yang mencari Anda langsung yakin, lalu menghubungi.</p>
            </div>
        </div>
    </section>

    <section id="cerita" class="section">
        <div class="wrap story">
            <div class="story-side">
                <span class="kicker">Cerita kami</span>
                <h2>Kenapa Danova ada</h2>
            </div>
            <div class="story-body">
                <p class="story-lead">Banyak usaha bagus di sekitar kita yang hanya bisa ditemukan lewat Instagram atau pesan berantai di WhatsApp.</p>
                <p>Produknya bagus dan pelayanannya ramah. Tetapi saat calon pelanggan mencari namanya di Google, yang muncul justru pesaing, atau tidak muncul apa-apa. Pelanggan baru ragu, lalu pergi sebelum sempat bertanya.</p>
                <p>Di sisi lain, membuat website sering terdengar rumit: istilah teknis yang membingungkan, proses yang tidak jelas, dan hasil yang sulit diurus sendiri setelah jadi.</p>
                <p>Danova hadir untuk menjembatani keduanya. Kami mengerjakan bagian teknisnya, menjelaskan setiap langkah dengan bahasa sehari-hari, dan menyerahkan website yang bisa Anda urus sendiri.</p>
            </div>
        </div>
    </section>

    <section id="tujuan" class="section section-alt">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Tujuan</span>
                <h2>Yang ingin kami capai</h2>
            </div>
            <div class="goals">
                <article class="goal goal-main">
                    <span class="goal-label">Visi</span>
                    <p>Menjadi studio website yang paling dipercaya usaha di Indonesia untuk tampil meyakinkan di internet.</p>
                </article>
                <article class="goal">
                    <span class="goal-label">Misi</span>
                    <ul>
                        <li>Membuat website yang mudah dipahami pelanggan dan mudah diurus pemiliknya.</li>
                        <li>Menjelaskan setiap langkah dengan bahasa yang jelas, tanpa istilah yang membingungkan.</li>
                        <li>Tetap mendampingi setelah website tayang, bukan menghilang begitu proyek selesai.</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <section id="tim" class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Tim</span>
                <h2>Orang di balik Danova</h2>
                <p>Kami sengaja tetap kecil. Orang yang Anda ajak ngobrol di hari pertama adalah orang yang merancang dan membangun website Anda.</p>
            </div>
            <div class="team">
                @foreach ($team as $member)
                    <figure class="member {{ ($member['placeholder'] ?? false) ? 'placeholder' : '' }}">
                        @if ($member['photo'])
                            <img src="{{ asset($member['photo']) }}" alt="Foto {{ $member['name'] }}" width="96" height="96" loading="lazy">
                        @else
                            <span class="member-initials" aria-hidden="true">{{ $initials($member['name']) }}</span>
                        @endif
                        <figcaption>
                            <strong>{{ $member['name'] }}</strong>
                            <span>{{ $member['role'] }}</span>
                            <p>{{ $member['bio'] }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Prinsip kerja</span>
                <h2>Yang selalu kami pegang</h2>
            </div>
            <div class="values">
                <div>@include('partials.icon', ['name' => 'chat'])<h3>Satu kontak, langsung</h3><p>Tidak dioper-oper. Yang Anda ajak chat adalah yang mengerjakan.</p></div>
                <div>@include('partials.icon', ['name' => 'eye'])<h3>Jelas sejak awal</h3><p>Isi halaman, fitur, dan jadwal disepakati secara tertulis sebelum mulai.</p></div>
                <div>@include('partials.icon', ['name' => 'phone'])<h3>HP lebih dulu</h3><p>Setiap halaman dirancang agar nyaman dibuka dari layar kecil.</p></div>
                <div>@include('partials.icon', ['name' => 'key'])<h3>Milik Anda sepenuhnya</h3><p>Domain, akses, dan kode diserahkan. Anda tidak terikat pada kami.</p></div>
            </div>
        </div>
    </section>

    <section id="kontak" class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Kontak</span>
                <h2>Mari berkenalan</h2>
                <p>Sapa kami lewat WhatsApp atau email. Obrolan pertama selalu <mark class="free">gratis</mark>.</p>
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
