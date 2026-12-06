{{-- Shared project form body. $project is null on create. --}}
@php
    $p = $project ?? null;
    $v = fn (string $k) => old($k, $p?->{$k});
    $resultsText = old('results_text', collect($p?->results ?? [])->map(fn ($r) => is_array($r) ? trim(($r['metric'] ?? '') . ' | ' . ($r['label'] ?? ''), ' |') : $r)->implode("\n"));
    $featuresText = old('features_text', collect($p?->features ?? [])->implode("\n"));
    $tm = $p?->testimonial ?? [];
    $existingImage = $p?->hero_image ? asset('storage/' . $p->hero_image) : null;
@endphp

<div class="form-section">
    <h2>Informasi dasar</h2>
    <div class="form-grid">
        <div class="field">
            <label for="f-title">Judul proyek</label>
            <input id="f-title" type="text" name="title" value="{{ $v('title') }}" required />
        </div>
        <div class="field">
            <label for="f-slug">Alamat halaman (slug)</label>
            <input id="f-slug" type="text" name="slug" value="{{ $v('slug') }}" placeholder="contoh-nama-proyek" required />
            <div class="help">Huruf kecil dan tanda hubung. Jadi alamat <code>/work/slug</code>.</div>
        </div>
        <div class="field" style="grid-column: 1 / -1;">
            <label for="f-subtitle">Ringkasan satu kalimat</label>
            <input id="f-subtitle" type="text" name="subtitle" value="{{ $v('subtitle') }}" maxlength="255" />
            <div class="help">Tampil di bawah judul pada halaman detail.</div>
        </div>
        <div class="field">
            <label for="f-segment">Kategori</label>
            <select id="f-segment" name="segment">
                <option value="">Umum (tampil di beranda saja)</option>
                <option value="umkm" @selected($v('segment') === 'umkm')>UMKM (tampil juga di halaman UMKM)</option>
                <option value="bisnis" @selected($v('segment') === 'bisnis')>Bisnis (tampil juga di halaman Bisnis)</option>
            </select>
        </div>
        <div class="field">
            <label for="f-live">Alamat website (live)</label>
            <input id="f-live" type="url" name="live_url" value="{{ $v('live_url') }}" placeholder="https://namausaha.com" />
            <div class="help">Opsional. Isi jika website masih online. Domainnya tampil di kartu portofolio.</div>
        </div>
        <div class="field">
            <label for="f-client">Nama klien</label>
            <input id="f-client" type="text" name="client" value="{{ $v('client') }}" />
        </div>
        <div class="field">
            <label for="f-industry">Jenis usaha</label>
            <input id="f-industry" type="text" name="industry" value="{{ $v('industry') }}" placeholder="Contoh: Perlengkapan umroh" />
        </div>
        <div class="field">
            <label for="f-year">Tahun</label>
            <input id="f-year" type="text" name="year" value="{{ $v('year') }}" placeholder="2026" />
        </div>
        <div class="field">
            <label for="f-duration">Lama pengerjaan</label>
            <input id="f-duration" type="text" name="duration" value="{{ $v('duration') }}" placeholder="Contoh: 2 minggu" />
        </div>
    </div>
</div>

<div class="form-section">
    <h2>Gambar</h2>
    <div class="field">
        <label>Screenshot website</label>
        <div class="upload-zone" id="heroImageZone">
            <input type="file" name="hero_image" id="heroImageInput" accept="image/*" style="display: none;" />
            <div class="upload-placeholder" style="display: {{ $existingImage ? 'none' : 'flex' }};">
                <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <div class="upload-text"><strong>Klik untuk upload</strong> atau seret gambar ke sini</div>
                <div class="upload-hint">PNG, JPG, atau WebP, maksimal 10 MB. Rekomendasi 1200×750 px.</div>
            </div>
            <div class="upload-preview" style="display: {{ $existingImage ? 'block' : 'none' }};">
                <img src="{{ $existingImage }}" alt="Pratinjau" />
                <button type="button" class="upload-remove" aria-label="Hapus pratinjau">×</button>
            </div>
        </div>
        <div class="help">Screenshot halaman depan website klien. Tampil di kartu portofolio dan halaman detail.</div>
    </div>
    <div class="field">
        <label for="f-imgurl">Atau alamat gambar (URL)</label>
        <input id="f-imgurl" type="text" name="hero_image_url" value="{{ $v('hero_image_url') }}" placeholder="https://..." />
        <div class="help">Dipakai kalau tidak upload gambar.</div>
    </div>
</div>

<div class="form-section">
    <h2>Studi kasus</h2>
    <div class="field">
        <label for="f-challenge">Masalah klien</label>
        <textarea id="f-challenge" name="challenge" rows="3">{{ $v('challenge') }}</textarea>
        <div class="help">Apa kendala klien sebelum punya website ini?</div>
    </div>
    <div class="field">
        <label for="f-solution">Solusi dari Danova</label>
        <textarea id="f-solution" name="solution" rows="3">{{ $v('solution') }}</textarea>
    </div>
    <div class="field">
        <label for="f-results">Hasil</label>
        <textarea id="f-results" name="results_text" rows="4" placeholder="+65% | konversi dalam 3 bulan&#10;120 | pesanan baru per bulan">{{ $resultsText }}</textarea>
        <div class="help">Tulis satu hasil per baris. Untuk hasil terukur, gunakan <code>angka | keterangan</code> dan masukkan angka yang sudah dikonfirmasi klien.</div>
    </div>
    <div class="field">
        <label for="f-features">Fitur utama</label>
        <textarea id="f-features" name="features_text" rows="4" placeholder="Katalog produk&#10;Tombol pesan via WhatsApp">{{ $featuresText }}</textarea>
        <div class="help">Satu fitur per baris.</div>
    </div>
</div>

<div class="form-section">
    <h2>Testimoni klien (opsional)</h2>
    <div class="field">
        <label for="f-tq">Kutipan</label>
        <textarea id="f-tq" name="testimonial_text" rows="3">{{ old('testimonial_text', $tm['text'] ?? '') }}</textarea>
        <div class="help">Hanya isi jika klien memang sudah menyampaikannya.</div>
    </div>
    <div class="form-grid">
        <div class="field">
            <label for="f-ta">Nama</label>
            <input id="f-ta" type="text" name="testimonial_author" value="{{ old('testimonial_author', $tm['author'] ?? '') }}" />
        </div>
        <div class="field">
            <label for="f-tr">Jabatan atau usaha</label>
            <input id="f-tr" type="text" name="testimonial_role" value="{{ old('testimonial_role', $tm['role'] ?? '') }}" />
        </div>
    </div>
</div>

<div class="form-section">
    <h2>Tampilan</h2>
    <div class="form-grid">
        <div class="field">
            <label for="f-sort">Urutan tampil</label>
            <input id="f-sort" type="number" name="sort_order" value="{{ old('sort_order', $p?->sort_order ?? 0) }}" />
            <div class="help">Angka kecil tampil lebih dulu.</div>
        </div>
        <div class="field">
            <label class="checkbox" style="margin-top: 28px;">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $p?->is_published ?? true) ? 'checked' : '' }} />
                Tayangkan di website
            </label>
        </div>
    </div>
</div>
