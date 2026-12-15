{{-- Short 3-field brief. Saves to the existing leads table (POST /brief), then offers a prefilled WhatsApp link. --}}
<div class="card form-card quick-brief" data-wa="https://wa.me/{{ $waDigits }}" data-context="{{ $context }}">
    <p class="form-title">Atau isi form singkat</p>
    <form toolname="kirim_brief" tooldescription="Kirim brief singkat ke Danova Digital: nama usaha, nomor WhatsApp, dan kebutuhan website. Danova akan menghubungi balik." method="post" action="{{ route('brief.store', [], false) }}" novalidate>
        @csrf
        <input type="hidden" name="draft_id" value="{{ \Illuminate\Support\Str::uuid() }}">
        <input type="hidden" name="service" value="{{ $service }}">
        <div class="field">
            <label for="{{ $context }}-brand">{{ $brandLabel ?? 'Nama usaha atau perusahaan' }}</label>
            <input id="{{ $context }}-brand" name="brand" maxlength="100" autocomplete="organization" required placeholder="{{ $brandPlaceholder ?? 'Contoh: Toko Sari, CV Maju, Klinik Sehat' }}">
        </div>
        <div class="field">
            <label for="{{ $context }}-phone">Nomor WhatsApp</label>
            <input id="{{ $context }}-phone" name="phone" type="tel" inputmode="tel" maxlength="32" autocomplete="tel" required placeholder="0812 3456 7890">
        </div>
        <div class="field">
            <label for="{{ $context }}-notes">{{ $notesLabel ?? 'Kebutuhan singkat' }}</label>
            <textarea id="{{ $context }}-notes" name="notes" maxlength="600" rows="3" placeholder="{{ $notesPlaceholder ?? 'Contoh: mau website untuk katalog produk dan lokasi' }}"></textarea>
        </div>
        <button type="submit" class="btn btn-ghost btn-block">Kirim</button>
        <p class="form-hint">Kami balas lewat WhatsApp.</p>
        <p class="form-status" role="status" hidden></p>
    </form>
    <div class="form-done" hidden>
        <h3 tabindex="-1">Terima kasih, data sudah kami terima.</h3>
        <p class="muted" style="margin:8px 0 16px">Kami akan menghubungi lewat WhatsApp. Mau lebih cepat? Lanjutkan chat sekarang.</p>
        <a href="https://wa.me/{{ $waDigits }}" class="btn btn-primary btn-block" target="_blank" rel="noopener nofollow" data-track-wa="{{ $context }}_after_form">Lanjut chat WhatsApp</a>
    </div>
</div>
