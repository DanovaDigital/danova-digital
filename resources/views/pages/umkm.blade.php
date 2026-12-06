@extends('layouts.site')

@php
    $setting = fn (string $key, $default = null) => optional($settings->get($key))->value ?? $default;
    $waDigits = \App\Models\SiteSetting::normalizeWhatsappNumber((string) $setting('contact.whatsapp', '6281234567890'));
    $waMessage = 'Halo Danova, saya mau tanya paket website UMKM';
@endphp

@section('title', 'Website UMKM Rp500 Ribu, Hosting & Domain Termasuk | Danova Digital')
@section('description', 'Website usaha mulai Rp500.000: hosting, domain .my.id, dan produk bisa kamu update sendiri dari HP. Tanpa biaya bulanan. Chat WhatsApp untuk tanya dulu.')
@section('wa_message', $waMessage)

@section('nav')
    <a href="#cocok">Layanan</a>
    <a href="#portofolio">Portofolio</a>
    <a href="#harga">Harga</a>
    <a href="#kontak">Kontak</a>
@endsection

@section('content')
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                <span class="eyebrow">Untuk UMKM</span>
                <h1>Website usaha <span class="hl">Rp500 ribu.</span> Hosting, domain, dan bisa kamu update sendiri.</h1>
                <p class="lead">Biar pelanggan gampang menemukan usahamu dan makin percaya.</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => 'Chat WhatsApp', 'context' => 'umkm_hero', 'message' => $waMessage])
                </div>
                <ul class="trust-row">
                    <li>Tanpa biaya bulanan</li>
                    <li>Lihat dulu, baru lunas</li>
                    <li>Bisa diubah dari HP</li>
                </ul>
            </div>
            @include('partials.hero-mockup', ['variant' => 'umkm'])
        </div>
    </section>

    <section id="harga" class="section section-alt">
        <div class="wrap package-wrap">
            <div class="section-head" style="margin-bottom:0">
                <span class="kicker">Harga</span>
                <h2>Satu paket, semua sudah beres</h2>
                <p>Tidak ada paket yang membingungkan. Kamu tinggal kirim foto dan info usaha, sisanya kami kerjakan.</p>
            </div>
            <div class="package">
                <div class="package-top">
                    <h2>Paket UMKM</h2>
                    <p class="price"><small>mulai</small>Rp500.000</p>
                    <p class="price-note">Bayar 50% di awal, 50% setelah kamu setuju dengan hasilnya.</p>
                </div>
                <div class="package-body">
                <ul class="checklist">
                    <li><span><strong>Hosting.</strong> Website online 24 jam, tanpa urus server dan tanpa bayar bulanan.</span></li>
                    <li><span><strong>Domain .my.id.</strong> Alamat website sendiri (namausaha.my.id), lebih dipercaya pelanggan dibanding hanya link Instagram atau WhatsApp.</span></li>
                    <li><span><strong>Update sendiri.</strong> Tambah, ubah, hapus produk, harga, dan foto sendiri dari HP, tanpa tukang web.</span></li>
                </ul>
                <p class="addon">Mau domain .com atau .id? Tampil lebih profesional untuk kartu nama, kemasan, dan Google. Biaya tambahan sesuai harga domain.</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => 'Chat WhatsApp', 'context' => 'umkm_package', 'message' => $waMessage, 'class' => 'btn btn-primary btn-block'])
                </div>
                <p class="small muted center" style="margin-top:12px">Butuh fitur lebih? Konsultasi dulu, gratis.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="cocok" class="section">
        <div class="wrap">
            <div class="section-head"><span class="kicker">Cocok untuk</span><h2>Usaha apa saja bisa</h2></div>
            <div class="grid grid-3 grid-chips">
                @foreach ([
                    ['food', 'Kuliner', 'Menu, harga, dan lokasi dalam satu link.'],
                    ['store', 'Toko & reseller', 'Katalog produk rapi, pesan langsung lewat WhatsApp.'],
                    ['shirt', 'Fashion', 'Pajang koleksi terbaru dengan foto yang jelas.'],
                    ['tools', 'Jasa lokal', 'Laundry, bengkel, salon: tampilkan layanan dan jam buka.'],
                    ['gift', 'Oleh-oleh & kerajinan', 'Kenalkan produkmu ke pembeli dari luar kota.'],
                ] as [$icon, $title, $copy])
                    <div class="card feature lift">
                        @include('partials.icon', ['name' => $icon])
                        <div><h3>{{ $title }}</h3><p>{{ $copy }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="wrap">
            <div class="section-head"><span class="kicker">Cara kerja</span><h2>Cuma 3 langkah</h2></div>
            <ol class="steps">
                <li><h3>Chat</h3><p>Ceritakan usahamu lewat WhatsApp.</p></li>
                <li><h3>Kami buatkan</h3><p>Kirim foto dan info produk, kami yang susun websitenya.</p></li>
                <li><h3>Online</h3><p>Cek hasilnya, lunasi, website langsung tayang.</p></li>
            </ol>
            <p class="muted" style="margin-top:20px">Kenapa dibuatkan? Kamu hemat waktu, hasilnya rapi, dan ada yang bantu kalau ada masalah.</p>
        </div>
    </section>

    <section id="portofolio" class="section">
        <div class="wrap">
            <div class="section-head"><span class="kicker">Portofolio</span><h2>Contoh website UMKM</h2></div>
            <div class="grid grid-3 scroll-x">
                @forelse ($projects as $project)
                    @php($img = $project->hero_image ? asset('storage/' . $project->hero_image) : $project->hero_image_url)
                    <a href="{{ route('work.detail', $project->slug) }}" class="card case" style="text-decoration:none;color:inherit" data-track-portfolio="umkm" data-project-id="{{ $project->id }}">
                        @if ($img)<img src="{{ $img }}" alt="Tampilan website {{ $project->title }}" loading="lazy" decoding="async" width="640" height="400">@endif
                        <h3>{{ $project->title }}</h3>
                        @if ($project->subtitle)<p>{{ $project->subtitle }}</p>@endif
                    </a>
                @empty
                    @foreach ([1, 2, 3] as $i)
                        <div class="card placeholder">
                            <h3>[ISI: Contoh website UMKM {{ $i }}]</h3>
                            <p>[ISI: nama usaha, jenis usaha, dan screenshot website. Tambahkan lewat admin → Proyek, isi industri dengan kata "UMKM".]</p>
                        </div>
                    @endforeach
                @endforelse
            </div>
            <p class="swipe-hint">Geser untuk lihat lainnya →</p>
        </div>
    </section>

    <section class="section section-alt">
        <div class="wrap">
            <div class="section-head"><span class="kicker">Testimoni</span><h2>Kata pelanggan</h2></div>
            <div class="grid grid-3 scroll-x">
                @forelse ($testimonials->take(3) as $t)
                    <figure class="card quote">
                        <blockquote>“{{ $t->quote }}”</blockquote>
                        <figcaption><strong>{{ $t->name }}</strong>@if ($t->title), {{ $t->title }}@endif</figcaption>
                    </figure>
                @empty
                    @foreach ([1, 2, 3] as $i)
                        <div class="card placeholder">
                            <p>[ISI: testimoni asli pelanggan UMKM {{ $i }}, boleh berupa screenshot chat (dengan izin). Tambahkan lewat admin → Testimoni.]</p>
                        </div>
                    @endforeach
                @endforelse
            </div>
            <p class="swipe-hint">Geser untuk lihat lainnya →</p>
        </div>
    </section>

    <section class="section">
        <div class="wrap narrow">
            <div class="section-head"><span class="kicker">FAQ</span><h2>Yang sering ditanyakan</h2></div>
            <div class="faq">
                @foreach ([
                    ['Ada biaya bulanan?', 'Tidak ada. Perpanjangan tahunan hosting dan domain: [ISI: biaya perpanjangan per tahun].'],
                    ['Berapa lama jadi?', '[ISI: perkiraan hari kerja] setelah foto dan info usaha kami terima.'],
                    ['Kalau saya tidak cocok bagaimana?', 'Kamu bisa lihat hasilnya sebelum pelunasan dan minta revisi [ISI: jumlah revisi].'],
                    ['Saya bisa ubah sendiri?', 'Bisa. Produk, harga, dan foto bisa kamu ubah dari HP. Kami ajari caranya.'],
                    ['Domain milik siapa?', '[ISI: konfirmasi, mis. domain didaftarkan atas nama usahamu].'],
                    ['Bayarnya bagaimana?', '50% di awal sebagai DP, 50% setelah kamu cek hasilnya dan setuju. Transfer ke [ISI: rekening atas nama].'],
                ] as [$q, $a])
                    <details><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
                @endforeach
            </div>
        </div>
    </section>

    <section id="kontak" class="section section-alt">
        <div class="wrap contact-grid">
            <div class="section-head">
                <h2>Mau tanya dulu?</h2>
                <p>Paling cepat lewat WhatsApp. Atau tinggalkan nomormu, kami yang hubungi.</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => 'Chat WhatsApp', 'context' => 'umkm_contact', 'message' => $waMessage])
                </div>
            </div>
            @include('partials.quick-brief', ['service' => 'umkm', 'context' => 'umkm_form'])
        </div>
    </section>
@endsection
