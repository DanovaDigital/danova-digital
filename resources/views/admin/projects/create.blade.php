@extends('admin.layout')

@section('title', 'Tambah Project — Admin')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h1>Tambah Project</h1>
            <div class="muted">Data untuk kartu Work dan halaman detail</div>
        </div>
        <a class="btn" href="{{ route('admin.projects.index') }}">Kembali</a>
    </div>

    @include('admin.partials.errors')

    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            <div class="field">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" />
            </div>

            <div class="field">
                <label>Slug</label>
                <input type="text" name="slug" value="{{ old('slug') }}" />
                <div class="help">Contoh: ecommerce-brand-redesign</div>
            </div>

            <div class="field">
                <label>Title</label>
                <input type="text" name="title" value="{{ old('title') }}" />
            </div>

            <div class="field">
                <label>Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle') }}" />
            </div>

            <div class="field">
                <label>Client</label>
                <input type="text" name="client" value="{{ old('client') }}" />
            </div>

            <div class="field">
                <label>Industry</label>
                <input type="text" name="industry" value="{{ old('industry') }}" />
            </div>

            <div class="field">
                <label>Kategori</label>
                <select name="segment">
                    <option value="">Umum (tampil di beranda saja)</option>
                    <option value="umkm" @selected(old('segment') === 'umkm')>UMKM (tampil juga di halaman UMKM)</option>
                    <option value="bisnis" @selected(old('segment') === 'bisnis')>Bisnis (tampil juga di halaman Bisnis)</option>
                </select>
            </div>

            <div class="field">
                <label>Alamat website (live)</label>
                <input type="url" name="live_url" value="{{ old('live_url') }}" placeholder="https://namausaha.com" />
                <div class="help">Opsional. Isi hanya jika website masih online dan masih sesuai hasil kerja kita. Domainnya tampil di kartu portofolio.</div>
            </div>

            <div class="field">
                <label>Year</label>
                <input type="text" name="year" value="{{ old('year') }}" />
            </div>

            <div class="field">
                <label>Duration</label>
                <input type="text" name="duration" value="{{ old('duration') }}" />
            </div>
        </div>

        <div class="field">
            <label>Hero Image</label>
            <div class="upload-zone" id="heroImageZone">
                <input type="file" name="hero_image" id="heroImageInput" accept="image/*" style="display: none;" />
                <div class="upload-placeholder">
                    <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <div class="upload-text">
                        <strong>Click to upload</strong> or drag and drop
                    </div>
                    <div class="upload-hint">PNG, JPG, GIF up to 10MB</div>
                </div>
                <div class="upload-preview" style="display: none;">
                    <img src="" alt="Preview" />
                    <button type="button" class="upload-remove">×</button>
                </div>
            </div>
            <div class="help">Gambar untuk kartu Work showcase. Ukuran rekomendasi: 1200x800px</div>
        </div>

        <div class="field">
            <label>Hero Image URL</label>
            <input type="text" name="hero_image_url" value="{{ old('hero_image_url') }}" />
            <div class="help">Fallback jika tidak upload gambar. URL eksternal (contoh: https://...)</div>
        </div>

        <div class="field">
            <label>Challenge</label>
            <textarea name="challenge">{{ old('challenge') }}</textarea>
        </div>

        <div class="field">
            <label>Solution</label>
            <textarea name="solution">{{ old('solution') }}</textarea>
        </div>

        <div class="form-grid">
            <div class="field">
                <label>Results JSON</label>
                <textarea name="results_json">{{ old('results_json') }}</textarea>
                <div class="help">Format: [{"metric":"78% → 42%","label":"Bounce Rate"}]</div>
            </div>

            <div class="field">
                <label>Features JSON</label>
                <textarea name="features_json">{{ old('features_json') }}</textarea>
                <div class="help">Format: ["Feature 1","Feature 2"]</div>
            </div>

            <div class="field">
                <label>Tech JSON</label>
                <textarea name="tech_json">{{ old('tech_json') }}</textarea>
                <div class="help">Format: ["Laravel","Tailwind"]</div>
            </div>

            <div class="field">
                <label>Testimonial JSON</label>
                <textarea name="testimonial_json">{{ old('testimonial_json') }}</textarea>
                <div class="help">Format: {"text":"...","author":"...","role":"..."}</div>
            </div>
        </div>

        <div class="field">
            <label class="checkbox">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', 1) ? 'checked' : '' }} />
                Published
            </label>
        </div>

        <div class="row-actions">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn" href="{{ route('admin.projects.index') }}">Batal</a>
        </div>
    </form>
</div>

@include('admin.projects._hero-upload')

@endsection