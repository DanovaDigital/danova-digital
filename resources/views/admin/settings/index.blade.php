@extends('admin.layout')

@section('title', 'Settings — Admin')

@section('header-title', 'Settings')
@section('header-subtitle', 'Kontak, logo, dan tracking yang dipakai website')

@section('header-actions')
<button class="btn btn-primary" type="submit" form="settings-form">
    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
    </svg>
    Simpan Semua
</button>
@endsection

@section('content')
@php
$getValue = function($key, $default = '') use ($settings) {
return optional($settings->firstWhere('key', $key))->value ?? $default;
};
@endphp

<form id="settings-form" method="POST" action="{{ route('admin.settings.bulk-update') }}" enctype="multipart/form-data">
    @csrf

    <div class="card" style="margin-bottom: 24px;">
        <div style="padding: 24px; border-bottom: 1px solid var(--light-gray);">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 4px;">Kontak</h3>
            <p class="muted" style="font-size: 13px;">Tampil di footer, blok kontak, halaman Tentang, dan data Google (schema).</p>
        </div>
        <div style="padding: 24px; display: grid; gap: 20px;">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Nomor WhatsApp</label>
                <input type="text" name="settings[contact.whatsapp]" value="{{ $getValue('contact.whatsapp', '6281234567890') }}" placeholder="6281234567890" />
                <small class="muted" style="font-size: 12px; display: block; margin-top: 4px;">Format 62xxx tanpa tanda +. Dipakai semua tombol WhatsApp.</small>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Pesan WhatsApp bawaan</label>
                <textarea name="settings[contact.whatsapp_prefill]" rows="2" placeholder="">{{ $getValue('contact.whatsapp_prefill', 'Halo Danova, saya mau tanya soal pembuatan website.') }}</textarea>
                <small class="muted" style="font-size: 12px; display: block; margin-top: 4px;">Dipakai jika tombol tidak punya pesan khusus.</small>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Email</label>
                <input type="email" name="settings[contact.email]" value="{{ $getValue('contact.email', 'danovaagency@gmail.com') }}" placeholder="nama@domain.com" />
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Jam respons</label>
                <input type="text" name="settings[contact.hours]" value="{{ $getValue('contact.hours', '') }}" placeholder="Senin–Sabtu, 09.00–18.00 WIB" />
                <small class="muted" style="font-size: 12px; display: block; margin-top: 4px;">Kosongkan jika belum pasti. Bagian ini tidak tampil kalau kosong.</small>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Kota</label>
                <input type="text" name="settings[contact.city]" value="{{ $getValue('contact.city', '') }}" placeholder="Contoh: Jakarta" />
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Alamat lengkap</label>
                <textarea name="settings[contact.address]" rows="2" placeholder="Opsional">{{ $getValue('contact.address', '') }}</textarea>
                <small class="muted" style="font-size: 12px; display: block; margin-top: 4px;">Isi hanya jika alamat kantor boleh dipublikasikan.</small>
            </div>
        </div>
    </div>
    <div class="card" style="margin-bottom: 24px;">
        <div style="padding: 24px; border-bottom: 1px solid var(--light-gray);">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 4px;">Branding</h3>
            <p class="muted" style="font-size: 13px;">Logo website.</p>
        </div>
        <div style="padding: 24px; display: grid; gap: 20px;">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Header Logo (Optional)</label>
                <small class="muted" style="font-size: 12px; display: block; margin-bottom: 8px;">Tampil di menu atas dan footer (tinggi 24px). Pakai PNG/SVG transparan yang sudah dipotong rapat tanpa ruang kosong, supaya tidak terlihat terlalu besar atau terlalu kecil. Kosongkan untuk memakai logo bawaan.</small>

                <div class="upload-zone" id="headerLogoZone">
                    <input type="file" name="branding_header_logo" id="headerLogoInput" accept="image/*" style="display: none;" />
                    <div class="upload-placeholder" @if($getValue('branding.header_logo')) style="display: none;" @endif>
                        <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <div class="upload-text">
                            <strong>Click to upload</strong> or drag and drop
                        </div>
                        <div class="upload-hint">PNG, SVG with transparent background</div>
                    </div>
                    <div class="upload-preview" @if($getValue('branding.header_logo')) style="display: block;" @else style="display: none;" @endif>
                        <img src="@if($getValue('branding.header_logo')){{ asset('storage/' . $getValue('branding.header_logo')) }}@endif" alt="Preview" />
                        <button type="button" class="upload-remove">×</button>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
    <div class="card" style="margin-bottom: 24px;">
        <div style="padding: 24px; border-bottom: 1px solid var(--light-gray);">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 4px;">Tracking iklan</h3>
            <p class="muted" style="font-size: 13px;">Opsional. Kosongkan jika tidak memakai iklan.</p>
        </div>
        <div style="padding: 24px; display: grid; gap: 20px;">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Google Analytics 4 (Measurement ID)</label>
                <input type="text" name="settings[tracking.ga4_id]" value="{{ $getValue('tracking.ga4_id', '') }}" placeholder="G-XXXXXXXXXX" />
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Meta Pixel ID</label>
                <input type="text" name="settings[tracking.meta_pixel_id]" value="{{ $getValue('tracking.meta_pixel_id', '') }}" placeholder="1234567890" />
            </div>
        </div>
    </div>


    <!-- Advanced Settings -->
    <div class="card">
        <div style="padding: 24px; border-bottom: 1px solid var(--light-gray); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px; display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" fill="none" stroke="var(--primary)" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Advanced Settings
                </h3>
                <p class="muted" style="font-size: 13px;">Manage custom key-value pairs</p>
            </div>
            <a class="btn btn-sm" href="{{ route('admin.settings.create') }}">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Custom Setting
            </a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Group</th>
                    <th>Key</th>
                    <th>Value</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @php
                $excludedKeys = ['stats.projects', 'stats.rating', 'stats.on_time', 'hero.feature1_title', 'hero.feature1_description', 'hero.feature2_title', 'hero.feature2_description', 'hero.main_image', 'hero.mobile_image', 'hero.showcase_logo', 'hero.badge_avatar1', 'hero.badge_avatar2', 'hero.badge_avatar3', 'branding.header_logo', 'contact.whatsapp_label', 'contact.email_label', 'contact.whatsapp', 'contact.whatsapp_prefill', 'contact.email', 'contact.email_subject', 'contact.email_body'];
                $customSettings = $settings->whereNotIn('key', $excludedKeys);
                @endphp
                @forelse ($customSettings as $s)
                <tr>
                    <td>{{ $s->group }}</td>
                    <td><span class="pill">{{ $s->key }}</span></td>
                    <td class="muted" style="font-size: 13px;">{{ \Illuminate\Support\Str::limit((string) $s->value, 80) }}</td>
                    <td>
                        <div class="row-actions" style="justify-content: flex-end;">
                            <a class="btn btn-sm" href="{{ route('admin.settings.edit', $s) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.settings.destroy', $s) }}" onsubmit="return confirm('Hapus setting ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="muted" style="text-align: center; padding: 32px 24px; font-size: 13px;">
                        Tidak ada custom settings. Klik "Add Custom Setting" untuk menambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</form>

<style>
    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--dark-gray);
    }

    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--light-gray);
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        transition: border-color 0.2s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--primary);
    }

    .form-group textarea {
        resize: vertical;
        font-family: inherit;
        line-height: 1.5;
    }

    /* Upload Zone Styles */
    .upload-zone {
        border: 2px dashed #e5e7eb;
        border-radius: 16px;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #ffffff;
        position: relative;
        min-height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .upload-zone.upload-zone-small {
        min-height: 120px;
        padding: 1rem;
    }

    .upload-zone:hover {
        border-color: #2563eb;
        background: #f0f4ff;
    }

    .upload-zone.dragover {
        border-color: #2563eb;
        background: #e0edff;
        transform: scale(1.02);
    }

    .upload-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
        width: 100%;
    }

    .upload-placeholder svg {
        color: #6b7280;
        opacity: 0.6;
        transition: all 0.3s ease;
    }

    .upload-zone:hover .upload-placeholder svg {
        color: #2563eb;
        opacity: 0.8;
        transform: translateY(-2px);
    }

    .upload-text {
        font-size: 16px;
        color: #1f2937;
        margin: 0;
    }

    .upload-text-small {
        font-size: 14px;
        color: #1f2937;
        margin: 0;
    }

    .upload-text strong,
    .upload-text-small strong {
        color: #2563eb;
        font-weight: 600;
    }

    .upload-hint {
        font-size: 14px;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    .upload-preview {
        position: relative;
        max-width: 300px;
        margin: 0 auto;
        border-radius: 12px;
        overflow: hidden;
    }

    .upload-preview.upload-preview-small {
        max-width: 120px;
    }

    .upload-preview img {
        width: 100%;
        height: 180px;
        object-fit: contain;
        display: block;
        background: #f9fafb;
    }

    .upload-preview-small img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #ffffff;
    }

    .upload-remove {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(239, 68, 68, 0.9);
        color: white;
        border: none;
        font-size: 20px;
        font-weight: bold;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        backdrop-filter: blur(8px);
    }

    .upload-remove:hover {
        background: #dc2626;
        transform: scale(1.1);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize upload zones
        const uploadZones = [{
                zoneId: 'heroMainImageZone',
                inputId: 'heroMainImageInput'
            },
            {
                zoneId: 'heroMobileImageZone',
                inputId: 'heroMobileImageInput'
            },
            {
                zoneId: 'heroShowcaseLogoZone',
                inputId: 'heroShowcaseLogoInput'
            },
            {
                zoneId: 'badgeAvatar1Zone',
                inputId: 'badgeAvatar1Input'
            },
            {
                zoneId: 'badgeAvatar2Zone',
                inputId: 'badgeAvatar2Input'
            },
            {
                zoneId: 'badgeAvatar3Zone',
                inputId: 'badgeAvatar3Input'
            },
            {
                zoneId: 'headerLogoZone',
                inputId: 'headerLogoInput'
            }
        ];

        uploadZones.forEach(config => {
            const zone = document.getElementById(config.zoneId);
            const input = document.getElementById(config.inputId);

            if (!zone || !input) return;

            const placeholder = zone.querySelector('.upload-placeholder');
            const preview = zone.querySelector('.upload-preview');
            const removeBtn = zone.querySelector('.upload-remove');
            const previewImg = preview.querySelector('img');

            // Click to upload
            zone.addEventListener('click', function(e) {
                if (e.target !== removeBtn && !removeBtn.contains(e.target)) {
                    input.click();
                }
            });

            // File input change
            input.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    showPreview(this.files[0]);
                }
            });

            // Drag and drop
            zone.addEventListener('dragover', function(e) {
                e.preventDefault();
                zone.classList.add('dragover');
            });

            zone.addEventListener('dragleave', function(e) {
                e.preventDefault();
                zone.classList.remove('dragover');
            });

            zone.addEventListener('drop', function(e) {
                e.preventDefault();
                zone.classList.remove('dragover');

                const files = e.dataTransfer.files;
                if (files.length > 0 && files[0].type.startsWith('image/')) {
                    input.files = files;
                    showPreview(files[0]);
                }
            });

            // Remove image
            if (removeBtn) {
                removeBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    input.value = '';
                    placeholder.style.display = 'flex';
                    preview.style.display = 'none';
                    previewImg.src = '';
                });
            }

            function showPreview(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    placeholder.style.display = 'none';
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection