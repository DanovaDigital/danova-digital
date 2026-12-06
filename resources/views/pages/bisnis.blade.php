@extends('layouts.site')

@php
    $setting = fn (string $key, $default = null) => optional($settings->get($key))->value ?? $default;
    $waDigits = \App\Models\SiteSetting::normalizeWhatsappNumber((string) $setting('contact.whatsapp', '6285111044812'));
    $waMessage = 'Halo Danova, saya mau konsultasi website untuk bisnis/perusahaan saya.';
    $resultText = function ($result) {
        if (is_array($result)) {
            return trim(($result['metric'] ?? '') . ' ' . ($result['label'] ?? ''));
        }
        return is_string($result) ? $result : '';
    };
@endphp

@section('title', 'Jasa Website Company Profile & Landing Page Bisnis | Danova Digital')
@section('description', 'Website company profile, landing page iklan, dan sistem kustom untuk bisnis dan profesional. Kode milik Anda, garansi 30 hari, audit website gratis.')
@section('wa_message', $waMessage)

@section('content')
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                <span class="eyebrow">Untuk bisnis dan profesional</span>
                <h1>Website yang membuat calon klien <span class="hl">percaya</span> dan menghubungi Anda.</h1>
                <p class="lead">Penawaran jelas, kredibel di Google, dan setiap prospek tercatat.</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => 'Konsultasi via WhatsApp', 'context' => 'bisnis_hero', 'message' => $waMessage])
                    <a href="#kontak" class="btn btn-ghost">Minta Audit Gratis</a>
                </div>
                <ul class="trust-row">
                    <li>Kode milik Anda</li>
                    <li>Penawaran tertulis</li>
                    <li>Garansi 30 hari</li>
                </ul>
            </div>
            @include('partials.hero-mockup', ['variant' => 'bisnis'])
        </div>
    </section>

    <section id="layanan" class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Layanan</span>
                <h2>Tiga hal yang paling sering bisnis butuhkan</h2>
            </div>
            <div class="core">
                <article class="core-item core-main">
                    <span class="core-no">01</span>
                    <h3>Website company profile</h3>
                    <p>Calon klien mengecek Anda di Google sebelum menghubungi. Website yang rapi membuat Anda lolos cek vendor dan tender, dan menggantikan brosur PDF.</p>
                    <ul class="core-points"><li>Panel admin untuk ubah isi sendiri</li><li>Bahasa Indonesia dan Inggris</li><li>Email nama@perusahaan.com</li></ul>
                </article>
                <article class="core-item">
                    <span class="core-no">02</span>
                    <h3>Landing page untuk iklan</h3>
                    <p>Satu halaman fokus yang mengubah klik iklan jadi chat. Anda tahu iklan mana yang mendatangkan prospek.</p>
                </article>
                <article class="core-item">
                    <span class="core-no">03</span>
                    <h3>Sistem kustom</h3>
                    <p>Booking, kalkulator harga, catatan prospek, atau pembayaran. Kurangi pekerjaan manual tim Anda.</p>
                </article>
            </div>
            <div class="included">
                <p class="included-title">Untuk semua proyek</p>
                <ul>
                    <li>Kode dan akses milik Anda</li>
                    <li>Chat WhatsApp untuk beberapa admin</li>
                    <li>Audit dan redesain website lama</li>
                    <li>Perawatan, termasuk website buatan vendor lain</li>
                </ul>
            </div>
        </div>
    </section>

    @include('partials.sections.portfolio', ['context' => 'bisnis', 'title' => 'Studi kasus', 'sub' => 'Masalah klien, solusi kami, dan hasilnya.', 'detailed' => true, 'alt' => true])
    @include('partials.sections.faq', ['context' => 'bisnis_faq', 'message' => $waMessage, 'items' => $faqs->isNotEmpty()
        ? $faqs->map(fn ($f) => [$f->question, $f->answer])->all()
        : [
            ['Berapa biayanya?', 'Tergantung kebutuhan. Setelah konsultasi gratis, Anda menerima penawaran tertulis berisi lingkup, biaya, dan jadwal.'],
            ['Apakah kode dan akses jadi milik kami?', 'Ya. Akses penuh diserahkan setelah pelunasan, jadi Anda tidak terkunci pada satu vendor.'],
            ['Bagaimana pembayarannya?', '50% di awal, 50% setelah Anda menyetujui pratinjau.'],
            ['Bisa memperbaiki website buatan vendor lain?', 'Bisa. Kami cek dulu kondisinya, lalu kirim usulan perbaikan.'],
        ]])
    @include('partials.sections.contact', [
        'id' => 'kontak',
        'kicker' => 'Audit gratis',
        'title' => 'Website sepi pertanyaan?',
        'text' => 'Kirim link website Anda. Kami cek dan kirim catatan perbaikan, gratis dan tanpa kewajiban. Belum punya website? Konsultasi saja.',
        'waLabel' => 'Konsultasi via WhatsApp',
        'service' => 'audit',
        'context' => 'bisnis_audit',
        'message' => $waMessage,
        'form' => [
            'notesLabel' => 'Link website atau kebutuhan',
            'notesPlaceholder' => 'Contoh: tokosari.com, ingin lebih banyak yang menghubungi',
        ],
    ])
@endsection
