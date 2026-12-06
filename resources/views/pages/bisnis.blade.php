@extends('layouts.site')

@php
    $setting = fn (string $key, $default = null) => optional($settings->get($key))->value ?? $default;
    $waDigits = \App\Models\SiteSetting::normalizeWhatsappNumber((string) $setting('contact.whatsapp', '6281234567890'));
    $waMessage = 'Halo Danova, saya mau konsultasi website untuk bisnis/perusahaan saya.';
    $auditMessage = 'Halo Danova, saya mau minta audit website. Link website saya: ';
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

@section('nav')
    <a href="#layanan">Layanan</a>
    <a href="#portofolio">Portofolio</a>
    <a href="#harga">Harga</a>
    <a href="#audit">Kontak</a>
@endsection

@section('content')
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                <span class="eyebrow">Untuk bisnis dan profesional</span>
                <h1>Website yang membuat calon klien <span class="hl">percaya</span> dan menghubungi Anda.</h1>
                <p class="lead">Penawaran jelas, kredibel di Google, dan setiap prospek tercatat.</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => 'Konsultasi via WhatsApp', 'context' => 'bisnis_hero', 'message' => $waMessage])
                    <a href="#audit" class="btn btn-ghost">Minta Audit Website</a>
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

    <section id="portofolio" class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Portofolio</span>
                <h2>Studi kasus</h2>
                <p>Masalah, solusi, dan hasilnya.</p>
            </div>
            <div class="grid grid-2 scroll-x">
                @forelse ($projects as $project)
                    @php
                        $img = $project->hero_image ? asset('storage/' . $project->hero_image) : $project->hero_image_url;
                        $results = collect($project->results)->map($resultText)->filter()->take(3);
                    @endphp
                    <article class="card case">
                        @if ($img)<img src="{{ $img }}" alt="Tampilan website {{ $project->title }}" loading="lazy" decoding="async" width="640" height="400">@endif
                        @if ($project->industry)<p class="small muted">{{ $project->industry }}</p>@endif
                        <h3>{{ $project->title }}</h3>
                        <dl>
                            @if ($project->challenge)<div><dt>Masalah</dt><dd>{{ \Illuminate\Support\Str::limit($project->challenge, 90) }}</dd></div>@endif
                            @if ($project->solution)<div><dt>Solusi</dt><dd>{{ \Illuminate\Support\Str::limit($project->solution, 90) }}</dd></div>@endif
                            @if ($results->isNotEmpty())<div><dt>Hasil</dt><dd>{{ $results->implode(' · ') }}</dd></div>@endif
                        </dl>
                        @if ($results->isNotEmpty())<p class="case-note">Angka di atas adalah hasil bisnis klien.</p>@endif
                        <a href="{{ route('work.detail', $project->slug) }}" class="text-link" data-track-portfolio="bisnis" data-project-id="{{ $project->id }}">Baca studi kasus <span class="sr-only">{{ $project->title }}</span> →</a>
                    </article>
                @empty
                    <div class="card placeholder"><p>[ISI: studi kasus Masalah → Solusi → Hasil. Isi lewat admin → Proyek.]</p></div>
                @endforelse
            </div>
            <p class="swipe-hint">Geser untuk lihat lainnya →</p>
            <div class="card placeholder" style="margin-top:16px">
                <p>[ISI: logo/nama klien (dengan izin).]</p>
            </div>
            @if ($testimonials->isNotEmpty())
                <div class="grid grid-3 scroll-x" style="margin-top:16px">
                    @foreach ($testimonials->take(3) as $t)
                        <figure class="card quote">
                            <blockquote>“{{ $t->quote }}”</blockquote>
                            <figcaption><strong>{{ $t->name }}</strong>@if ($t->title), {{ $t->title }}@endif</figcaption>
                        </figure>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section section-alt">
        <div class="wrap">
            <div class="section-head"><span class="kicker">Cara kerja</span><h2>Proses kerja</h2></div>
            <ol class="steps">
                <li><h3>Konsultasi</h3><p>Kami pelajari tujuan dan target klien Anda.</p></li>
                <li><h3>Penawaran</h3><p>Lingkup, biaya, dan jadwal tertulis. DP 50%.</p></li>
                <li><h3>Pengerjaan</h3><p>Anda cek dan revisi lewat link pratinjau.</p></li>
                <li><h3>Serah terima</h3><p>Pelunasan 50%, website online, akses diserahkan.</p></li>
            </ol>
        </div>
    </section>

    <section id="harga" class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Harga</span>
                <h2>Harga disesuaikan kebutuhan</h2>
                <p>Konsultasi dulu, gratis, lalu Anda terima penawaran tertulis. [ISI: kisaran harga, tentukan dengan pemilik]</p>
            </div>
            <div class="grid grid-2">
                <div class="card">
                    <h3>Ringkasan syarat</h3>
                    <ul class="checklist">
                        <li><span><strong>Pembayaran:</strong> 50% DP, 50% setelah Anda menyetujui pratinjau.</span></li>
                        <li><span><strong>Garansi 30 hari:</strong> perbaikan bug dan error tanpa biaya. Perubahan di luar brief dihitung terpisah.</span></li>
                        <li><span><strong>Waktu respons:</strong> [ISI: mis. maksimal 1×24 jam kerja].</span></li>
                        <li><span><strong>Revisi:</strong> [ISI: jumlah revisi yang termasuk].</span></li>
                    </ul>
                </div>
                <div class="card">
                    <h3>Kenapa dibuatkan Danova</h3>
                    <ul class="checklist">
                        <li><span><strong>Hemat waktu.</strong> Anda tetap fokus ke bisnis.</span></li>
                        <li><span><strong>Hasil rapi.</strong> Dirancang agar pengunjung menghubungi.</span></li>
                        <li><span><strong>Ada yang bantu.</strong> Kendala setelah online kami tangani.</span></li>
                    </ul>
                    @include('partials.wa-button', ['label' => 'Konsultasi via WhatsApp', 'context' => 'bisnis_pricing', 'message' => $waMessage, 'class' => 'btn btn-primary btn-block'])
                </div>
            </div>
        </div>
    </section>

    <section id="audit" class="section section-alt">
        <div class="wrap contact-grid">
            <div class="section-head">
                <span class="eyebrow">Gratis</span>
                <h2>Audit website gratis</h2>
                <p>Website sepi pertanyaan? Kirim link-nya. Kami cek dan kirim catatan perbaikan. Tanpa kewajiban.</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => 'Kirim link via WhatsApp', 'context' => 'bisnis_audit', 'message' => $auditMessage])
                </div>
            </div>
            @include('partials.quick-brief', [
                'service' => 'audit',
                'context' => 'bisnis_audit_form',
                'brandLabel' => 'Nama atau perusahaan',
                'brandPlaceholder' => 'Contoh: PT Maju Bersama',
                'notesLabel' => 'Link website dan kebutuhan',
                'notesPlaceholder' => 'Contoh: majubersama.co.id, ingin lebih banyak leads',
            ])
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="section">
            <div class="wrap narrow">
                <div class="section-head"><h2>Pertanyaan umum</h2></div>
                <div class="faq">
                    @foreach ($faqs as $faq)
                        <details><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
