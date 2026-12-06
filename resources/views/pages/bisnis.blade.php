@extends('layouts.site')

@php
    $setting = fn (string $key, $default = null) => optional($settings->get($key))->value ?? $default;
    $waDigits = \App\Models\SiteSetting::normalizeWhatsappNumber((string) $setting('contact.whatsapp', '6281234567890'));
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

    <section id="layanan" class="section section-alt">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Layanan</span>
                <h2>Layanan dan manfaatnya</h2>
            </div>
            <div class="grid grid-3" data-collapse="4">
                @foreach ([
                    ['building', 'Website company profile', 'Kredibel di Google, lolos cek vendor dan tender, menggantikan brosur PDF.'],
                    ['edit', 'Panel admin mandiri', 'Ubah layanan, artikel, dan harga tanpa developer.'],
                    ['chart', 'Landing page siap iklan', 'Dengan Meta Pixel dan GA4 (alat ukur iklan): tahu leads datang dari mana, anggaran tidak terbuang.'],
                    ['search', 'Audit dan redesain', 'Temukan penyebab pengunjung tidak menghubungi. Konversi naik tanpa tambah anggaran iklan.'],
                    ['cog', 'Sistem kustom', 'Kalkulator, booking, CRM ringan (catatan prospek), API (sambungan antarsistem), dan pembayaran: kurangi proses manual.'],
                    ['users', 'WhatsApp multi-admin', 'Chat dibagi ke beberapa admin, tidak ada yang telat dibalas.'],
                    ['globe', 'Multibahasa ID/EN', 'Siap menjangkau buyer luar negeri.'],
                    ['key', 'Kode dan akses milik Anda', 'Akses penuh diserahkan. Tidak terkunci pada satu vendor.'],
                    ['mail', 'Domain dan email profesional', 'Alamat nama@usaha.com yang lebih dipercaya.'],
                    ['shield', 'Perawatan dan pengembangan', 'Update, perbaikan, dan fitur baru, termasuk untuk website buatan vendor lain.'],
                ] as [$icon, $title, $copy])
                    <div class="card feature-stack lift">
                        @include('partials.icon', ['name' => $icon])
                        <h3>{{ $title }}</h3><p>{{ $copy }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.sections.portfolio', ['context' => 'bisnis', 'title' => 'Hasil karya kami'])
    @include('partials.sections.process', ['alt' => true])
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
