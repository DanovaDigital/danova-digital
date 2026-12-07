@extends('layouts.site')

@php
    $waMessage = 'Halo Danova, saya mau cerita soal usaha saya dan rencana websitenya.';
    $liveDomains = $projects->map(fn ($p) => $p->liveDomain())->filter()->unique()->take(3);
@endphp

@section('title', 'Danova Digital')
@section('description', 'Studio pembuatan website untuk UMKM, bisnis, dan profesional di Indonesia. Website yang rapi, cepat di HP, dan membuat usaha Anda lebih dipercaya.')
@section('wa_message', $waMessage)

@section('content')
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                <span class="eyebrow">Studio pembuatan website</span>
                <h1>Website yang membuat usaha Anda <span class="hl">lebih dipercaya</span>.</h1>
                <p class="lead">Kami merancang dan membangun website untuk UMKM, bisnis, dan profesional di Indonesia. Dari obrolan pertama sampai website online, Anda didampingi orang yang sama.</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => 'Ceritakan usaha Anda', 'context' => 'home_hero', 'message' => $waMessage])
                    <a href="#portofolio" class="btn btn-ghost">Lihat hasil karya</a>
                </div>
                <p class="hero-note">Sesi konsultasi pertama <mark class="free">gratis</mark>, tanpa komitmen apa pun.</p>
                @if ($liveDomains->isNotEmpty())
                    <div class="live-strip">
                        <span>Sudah tayang:</span>
                        @foreach ($liveDomains as $domain)
                            <span class="live-chip"><i aria-hidden="true"></i>{{ $domain }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
            @include('partials.hero-mockup', ['variant' => 'home'])
        </div>
    </section>

    <section id="layanan" class="section">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">Layanan</span>
                <h2>Yang kami kerjakan</h2>
                <p>Dari warung yang baru mulai sampai perusahaan yang ingin tampil lebih rapi, ini pekerjaan yang paling sering kami tangani.</p>
            </div>
            <div class="services">
                @foreach ([
                    ['store', 'Website usaha & UMKM', 'Katalog produk, menu, harga, dan lokasi dalam satu alamat yang mudah dibagikan. Isinya bisa Anda ubah sendiri dari HP.'],
                    ['building', 'Company profile', 'Kesan pertama yang meyakinkan saat calon klien mencari nama Anda di Google, lengkap dengan portofolio dan kontak yang jelas.'],
                    ['zap', 'Landing page promosi', 'Satu halaman yang fokus pada satu tujuan: mengubah pengunjung dari iklan atau Instagram menjadi chat yang masuk.'],
                    ['cog', 'Fitur & sistem khusus', 'Formulir pendaftaran, booking, katalog, atau panel admin yang mengikuti cara kerja tim Anda, bukan sebaliknya.'],
                    ['tools', 'Redesain & perawatan', 'Website lama terasa usang atau lambat? Kami rapikan dan rawat, termasuk website yang dibuat pihak lain.'],
                ] as [$icon, $title, $copy])
                    <article class="service">
                        @include('partials.icon', ['name' => $icon])
                        <h3>{{ $title }}</h3>
                        <p>{{ $copy }}</p>
                    </article>
                @endforeach
                <a class="service service-cta" href="{{ route('out.whatsapp', ['context' => 'home_services', 'message' => 'Halo Danova, saya belum tahu butuh website seperti apa. Bisa dibantu?']) }}" rel="nofollow" data-track-wa="home_services">
                    <h3>Belum tahu butuh yang mana?</h3>
                    <p>Ceritakan saja usaha dan tujuannya. Kami bantu petakan pilihan yang paling masuk akal.</p>
                    <span class="service-go">Tanya lewat WhatsApp <span aria-hidden="true">→</span></span>
                </a>
            </div>
        </div>
    </section>

    @include('partials.sections.portfolio', ['context' => 'home', 'title' => 'Hasil karya', 'sub' => 'Website yang sudah kami bangun dan sekarang dipakai setiap hari. Klik untuk melihat ceritanya.', 'alt' => true])
    @include('partials.sections.process')

    <section id="kenapa" class="section section-alt">
        <div class="wrap why">
            <div>
                <span class="kicker">Kenapa Danova</span>
                <h2>Dikerjakan teliti, oleh orang yang sama dari awal</h2>
                <p>Kami sengaja tetap menjadi studio kecil. Orang yang Anda ajak ngobrol di hari pertama adalah orang yang merancang dan membangun website Anda.</p>
                <a href="{{ route('tentang') }}" class="text-link">Kenalan dengan kami <span aria-hidden="true">→</span></a>
            </div>
            <ul class="why-list">
                <li>@include('partials.icon', ['name' => 'chat'])<div><h3>Bicara langsung dengan pembuatnya</h3><p>Tidak dioper-oper. Masukan Anda sampai utuh ke orang yang mengerjakan.</p></div></li>
                <li>@include('partials.icon', ['name' => 'phone'])<div><h3>Dirancang untuk HP lebih dulu</h3><p>Sebagian besar pelanggan Anda membuka dari HP, jadi kami memulai dari sana.</p></div></li>
                <li>@include('partials.icon', ['name' => 'edit'])<div><h3>Mudah diurus sendiri</h3><p>Teks, foto, dan produk bisa Anda ubah tanpa harus menunggu kami.</p></div></li>
                <li>@include('partials.icon', ['name' => 'key'])<div><h3>Sepenuhnya milik Anda</h3><p>Domain, akses, dan kode diserahkan. Anda tidak terikat pada kami.</p></div></li>
            </ul>
        </div>
    </section>

    @include('partials.sections.faq', ['context' => 'home_faq', 'message' => $waMessage, 'items' => [
        ['Saya belum tahu butuh website seperti apa.', 'Tidak masalah, banyak klien kami juga memulai dari sini. Ceritakan usaha dan tujuan Anda, lalu kami bantu memetakan halaman dan fitur yang benar-benar perlu.'],
        ['Berapa lama pengerjaannya?', 'Tergantung jumlah halaman dan fitur. Perkiraan jadwalnya kami sampaikan secara tertulis sebelum pengerjaan dimulai, jadi Anda bisa merencanakan peluncurannya.'],
        ['Apakah saya bisa mengubah isi website sendiri?', 'Bisa. Teks, foto, dan produk bisa Anda ubah sendiri, dan kami ajari caranya sampai lancar.'],
        ['Bisa memperbaiki website yang sudah ada?', 'Bisa, termasuk website buatan pihak lain. Kami cek dulu kondisinya, lalu kirim catatan apa saja yang perlu dirapikan.'],
        ['Bagaimana setelah website online?', 'Kami tetap bisa dihubungi. Perbaikan, penambahan fitur, atau sekadar pertanyaan, cukup kirim pesan lewat WhatsApp.'],
    ]])
    @include('partials.sections.contact', ['service' => 'konsultasi', 'context' => 'home_contact', 'message' => $waMessage])
@endsection
