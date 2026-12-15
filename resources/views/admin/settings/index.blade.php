@extends('admin.layout')

@section('title', 'Pengaturan | Danova Admin')

@section('header-title', 'Pengaturan')
@section('header-subtitle', 'Kontak dan pelacakan yang dipakai website')

@section('header-actions')
<button class="btn btn-primary" type="submit" form="settings-form">
    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
    </svg>
    Simpan pengaturan
</button>
@endsection

@section('content')
@include('admin.partials.errors')
@if (session('success'))
    <p class="pill" role="status" style="margin-bottom: 16px;">{{ session('success') }}</p>
@endif

@php
    $oldSettings = old('settings');
    $getValue = fn ($key, $default = '') => is_array($oldSettings) && array_key_exists($key, $oldSettings)
        ? $oldSettings[$key]
        : ($settings[$key] ?? $default);
@endphp

<form id="settings-form" style="max-width: 860px;" method="POST" action="{{ route('admin.settings.bulk-update') }}">
    @csrf

    <div class="card" style="margin-bottom: 24px;">
        <div style="padding: 24px; border-bottom: 1px solid var(--light-gray);">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 4px;">Kontak</h3>
            <p class="muted" style="font-size: 13px;">Tampil di footer, blok kontak, halaman Tentang, dan data Google (schema).</p>
        </div>
        <div style="padding: 24px; display: grid; gap: 20px;">
            <div class="field" style="margin-bottom: 0;">
                <label for="contact-whatsapp">Nomor WhatsApp</label>
                <input type="text" id="contact-whatsapp" inputmode="tel" name="settings[contact.whatsapp]" value="{{ $getValue('contact.whatsapp', '6285111044812') }}" placeholder="6285111044812" />
                <small class="muted" style="font-size: 12px; display: block; margin-top: 4px;">Nomor tujuan untuk tombol dan formulir WhatsApp di website.</small>
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="contact-whatsapp_prefill">Pesan WhatsApp bawaan</label>
                <textarea id="contact-whatsapp_prefill" name="settings[contact.whatsapp_prefill]" rows="2">{{ $getValue('contact.whatsapp_prefill', 'Halo Danova, saya mau tanya soal pembuatan website.') }}</textarea>
                <small class="muted" style="font-size: 12px; display: block; margin-top: 4px;">Dipakai jika tombol tidak punya pesan khusus.</small>
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="contact-email">Email</label>
                <input type="email" id="contact-email" name="settings[contact.email]" value="{{ $getValue('contact.email', 'tanya@danovadigital.com') }}" placeholder="nama@domain.com" />
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="contact-hours">Jam respons</label>
                <input type="text" id="contact-hours" name="settings[contact.hours]" value="{{ $getValue('contact.hours', '') }}" placeholder="Senin–Sabtu, 09.00–18.00 WIB" />
                <small class="muted" style="font-size: 12px; display: block; margin-top: 4px;">Kosongkan jika belum pasti. Bagian ini tidak tampil kalau kosong.</small>
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="contact-city">Kota</label>
                <input type="text" id="contact-city" name="settings[contact.city]" value="{{ $getValue('contact.city', '') }}" placeholder="Contoh: Jakarta" />
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="contact-address">Alamat lengkap</label>
                <textarea id="contact-address" name="settings[contact.address]" rows="2" placeholder="Opsional">{{ $getValue('contact.address', '') }}</textarea>
                <small class="muted" style="font-size: 12px; display: block; margin-top: 4px;">Isi hanya jika alamat kantor boleh dipublikasikan.</small>
            </div>
        </div>
    </div>
    <div class="card" style="margin-bottom: 24px;">
        <div style="padding: 24px; border-bottom: 1px solid var(--light-gray);">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 4px;">Profil sosial</h3>
            <p class="muted" style="font-size: 13px;">Opsional. Tautan lengkap (https://) ke akun resmi. Dipakai di data Google (schema) agar mesin pencari dan agen AI tahu akun mana yang milik Danova.</p>
        </div>
        <div style="padding: 24px; display: grid; gap: 20px;">
            <div class="field" style="margin-bottom: 0;">
                <label for="social-instagram">Instagram</label>
                <input type="url" id="social-instagram" name="settings[social.instagram]" value="{{ $getValue('social.instagram', '') }}" placeholder="https://www.instagram.com/akun-anda" />
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="social-facebook">Facebook</label>
                <input type="url" id="social-facebook" name="settings[social.facebook]" value="{{ $getValue('social.facebook', '') }}" placeholder="https://www.facebook.com/halaman-anda" />
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="social-linkedin">LinkedIn</label>
                <input type="url" id="social-linkedin" name="settings[social.linkedin]" value="{{ $getValue('social.linkedin', '') }}" placeholder="https://www.linkedin.com/company/nama-anda" />
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="social-tiktok">TikTok</label>
                <input type="url" id="social-tiktok" name="settings[social.tiktok]" value="{{ $getValue('social.tiktok', '') }}" placeholder="https://www.tiktok.com/@akun-anda" />
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="social-youtube">YouTube</label>
                <input type="url" id="social-youtube" name="settings[social.youtube]" value="{{ $getValue('social.youtube', '') }}" placeholder="https://www.youtube.com/@channel-anda" />
            </div>
        </div>
    </div>
    <div class="card" style="margin-bottom: 24px;">
        <div style="padding: 24px; border-bottom: 1px solid var(--light-gray);">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 4px;">Tim</h3>
            <p class="muted" style="font-size: 13px;">Tampil di halaman Tentang. Kalau kosong, bagian Tim disembunyikan.</p>
        </div>
        <div style="padding: 24px;">
            <div class="field" style="margin-bottom: 0;">
                <label for="team-members">Anggota tim</label>
                <textarea id="team-members" name="settings[team.members]" rows="4" placeholder="Nama | Peran | Deskripsi singkat">{{ $getValue('team.members', '') }}</textarea>
                <small class="muted" style="font-size: 12px; display: block; margin-top: 4px;">Satu orang per baris: Nama | Peran | Deskripsi singkat</small>
            </div>
        </div>
    </div>
    <div class="card" style="margin-bottom: 24px;">
        <div style="padding: 24px; border-bottom: 1px solid var(--light-gray);">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 4px;">Pelacakan website</h3>
            <p class="muted" style="font-size: 13px;">Opsional. Isi jika website terhubung ke Google Analytics atau Meta Pixel.</p>
        </div>
        <div style="padding: 24px; display: grid; gap: 20px;">
            <div class="field" style="margin-bottom: 0;">
                <label for="tracking-ga4_id">Google Analytics 4 (Measurement ID)</label>
                <input type="text" id="tracking-ga4_id" name="settings[tracking.ga4_id]" value="{{ $getValue('tracking.ga4_id', '') }}" placeholder="G-XXXXXXXXXX" />
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="tracking-meta_pixel_id">Meta Pixel ID</label>
                <input type="text" id="tracking-meta_pixel_id" name="settings[tracking.meta_pixel_id]" value="{{ $getValue('tracking.meta_pixel_id', '') }}" placeholder="1234567890" />
            </div>
        </div>
    </div>
</form>
@endsection
