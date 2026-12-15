@extends('layouts.site')

@php
    $setting = fn (string $key, $default = null) => optional($settings->get($key))->value ?? $default;
    $email = $setting('contact.email', 'tanya@danovadigital.com');
@endphp

@section('title', 'Syarat Layanan | Danova Digital')
@section('description', 'Ketentuan kerja sama pembuatan website dengan Danova Digital: ruang lingkup, revisi, pembayaran, hak cipta, dan tanggung jawab.')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="eyebrow">Syarat layanan</span>
            <h1>Aturan main yang jelas sejak awal.</h1>
            <p class="lead" style="max-width: 40em;">Ketentuan umum kerja sama pembuatan website dengan Danova Digital. Rincian untuk setiap proyek (biaya, jadwal, dan fitur) kami sepakati tertulis sebelum pekerjaan dimulai.</p>
        </div>
    </section>

    <section class="section">
        <div class="wrap legal">
            <p class="legal-date">Terakhir diperbarui: 15 Desember 2026</p>

            <h2>1. Ruang lingkup</h2>
            <p>Danova Digital merancang dan membangun website sesuai brief yang disepakati. Apa yang termasuk dan tidak termasuk dalam pekerjaan dicatat dalam kesepakatan tertulis, bisa lewat WhatsApp atau email. Permintaan di luar kesepakatan dibahas terpisah.</p>

            <h2>2. Brief dan bahan dari Anda</h2>
            <p>Anda menyediakan teks, foto, logo, dan data usaha yang dibutuhkan. Keterlambatan bahan dapat menggeser jadwal. Anda menjamin bahan yang diberikan adalah milik Anda atau Anda berhak memakainya.</p>

            <h2>3. Revisi</h2>
            <p>Jumlah putaran revisi disepakati di awal. Revisi berarti penyesuaian pada hal yang sudah disepakati. Perubahan arah desain atau penambahan fitur setelah disetujui dianggap pekerjaan baru.</p>

            <h2>4. Biaya dan pembayaran</h2>
            <p>Biaya dan termin pembayaran ditetapkan per proyek secara tertulis sebelum pekerjaan dimulai. Pekerjaan dimulai setelah pembayaran awal sesuai kesepakatan.</p>

            <h2>5. Hak cipta dan hak pakai</h2>
            <p>Setelah pembayaran lunas, Anda berhak memakai website dan desain yang dibuat untuk usaha Anda. Danova Digital berhak menampilkan hasil karya tersebut di portofolio, kecuali Anda meminta sebaliknya secara tertulis. Komponen pihak ketiga (misalnya font, ikon, atau foto stok) mengikuti lisensinya masing-masing.</p>

            <h2>6. Domain dan hosting</h2>
            <p>Domain dan hosting didaftarkan atas nama Anda kecuali disepakati lain. Biaya perpanjangan domain dan hosting ditanggung pemilik website.</p>

            <h2>7. Pemeliharaan</h2>
            <p>Perbaikan kesalahan yang berasal dari pekerjaan kami kami tangani sesuai masa garansi yang disepakati. Pemeliharaan rutin dan pengembangan lanjutan dibahas sebagai layanan terpisah.</p>

            <h2>8. Batas tanggung jawab</h2>
            <p>Kami berusaha agar website berjalan baik, tetapi tidak menjamin hasil bisnis tertentu seperti jumlah pengunjung, peringkat Google, atau penjualan. Kami tidak bertanggung jawab atas gangguan yang berasal dari pihak ketiga, seperti penyedia hosting, domain, atau layanan pembayaran.</p>

            <h2>9. Kerahasiaan dan data</h2>
            <p>Informasi usaha dan akses yang Anda berikan kami jaga dan hanya kami pakai untuk pekerjaan Anda. Data yang Anda kirim lewat formulir atau WhatsApp kami pakai untuk menanggapi Anda.</p>

            <h2>10. Pembatalan</h2>
            <p>Jika proyek dihentikan, pekerjaan yang sudah berjalan dihitung sesuai porsinya dan dibahas secara adil oleh kedua pihak.</p>

            <h2>11. Perubahan ketentuan</h2>
            <p>Kami dapat memperbarui syarat ini. Tanggal pembaruan tercantum di atas. Kesepakatan tertulis per proyek tetap berlaku untuk proyek yang sedang berjalan.</p>

            <h2>12. Pertanyaan</h2>
            <p>Ada yang kurang jelas? Hubungi kami lewat <a href="{{ route('kontak') }}">halaman kontak</a> atau email <a href="mailto:{{ $email }}">{{ $email }}</a>.</p>
        </div>
    </section>

    <style>
        .legal { max-width: 760px; }
        .legal-date { color: var(--muted); font-size: .9rem; margin-bottom: 8px; }
        .legal h2 { margin: 32px 0 8px; font: 600 1.25rem/1.3 var(--head); color: var(--ink); letter-spacing: -.02em; }
        .legal p { margin: 0; }
        .legal a { color: var(--accent); }
    </style>
@endsection
