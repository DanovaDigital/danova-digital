{{-- Shared 4-step process + payment/guarantee strip. Same on every page. --}}
<section id="proses" class="section {{ $alt ?? false ? 'section-alt' : '' }}">
    <div class="wrap">
        <div class="section-head">
            <span class="kicker">Proses</span>
            <h2>Cara kerja kami</h2>
        </div>
        <ol class="steps">
            <li><h3>Konsultasi gratis</h3><p>Ceritakan usaha dan kebutuhan lewat WhatsApp.</p></li>
            <li><h3>Kami kerjakan</h3><p>Bayar 50% di awal, kami mulai susun website.</p></li>
            <li><h3>Cek dan revisi</h3><p>Lihat hasilnya dulu, minta perubahan bila perlu.</p></li>
            <li><h3>Online</h3><p>Lunasi 50%, website tayang dan akses diserahkan.</p></li>
        </ol>
        <ul class="assure">
            <li>@include('partials.icon', ['name' => 'eye'])<span><strong>Lihat dulu, baru lunas</strong>Pelunasan setelah Anda setuju.</span></li>
            <li>@include('partials.icon', ['name' => 'shield'])<span><strong>Garansi 30 hari</strong>Error setelah online kami perbaiki gratis.</span></li>
            <li>@include('partials.icon', ['name' => 'chat'])<span><strong>Ada yang dihubungi</strong>Chat dibalas langsung oleh tim kami.</span></li>
        </ul>
    </div>
</section>
