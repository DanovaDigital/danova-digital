@extends('layouts.site')

@php
    $setting = fn (string $key, $default = null) => optional($settings->get($key))->value ?? $default;
    $waDigits = \App\Models\SiteSetting::normalizeWhatsappNumber((string) $setting('contact.whatsapp', '6281234567890'));
    $waMessage = 'Halo Danova, saya mau tanya paket website UMKM';
@endphp

@section('title', 'Website UMKM Rp500 Ribu, Hosting & Domain Termasuk | Danova Digital')
@section('description', 'Website usaha mulai Rp500.000: hosting, domain .my.id, dan produk bisa kamu update sendiri dari HP. Tanpa biaya bulanan. Chat WhatsApp untuk tanya dulu.')
@section('wa_message', $waMessage)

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

    @include('partials.sections.portfolio', ['context' => 'umkm', 'title' => 'Contoh website buatan kami', 'alt' => true])
    @include('partials.sections.process')
    @include('partials.sections.faq', ['alt' => true, 'context' => 'umkm_faq', 'message' => $waMessage, 'items' => [
        ['Ada biaya bulanan?', 'Tidak ada. Yang ada hanya perpanjangan hosting dan domain per tahun, dan biayanya kami jelaskan di awal sebelum kamu bayar.'],
        ['Kalau saya tidak cocok dengan hasilnya?', 'Kamu lihat hasilnya dulu sebelum pelunasan, dan bisa minta revisi sampai sesuai.'],
        ['Saya bisa ubah sendiri?', 'Bisa. Produk, harga, dan foto bisa kamu ubah dari HP. Kami ajari caranya.'],
        ['Bayarnya bagaimana?', '50% di awal, 50% setelah kamu cek hasilnya dan setuju.'],
        ['Saya belum punya foto produk yang bagus, bagaimana?', 'Foto dari HP sudah cukup. Kami bantu rapikan tampilannya di website.'],
    ]])
    @include('partials.sections.contact', ['service' => 'umkm', 'context' => 'umkm_contact', 'message' => $waMessage, 'title' => 'Mau tanya dulu?'])
@endsection
