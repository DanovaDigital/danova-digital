@extends('admin.layout')

@section('title', 'Edit Project — Admin')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h1>Edit Project</h1>
            <div class="muted"><span class="pill">{{ $project->slug }}</span> {{ $project->title }}</div>
        </div>
        <a class="btn" href="{{ route('admin.projects.index') }}">Kembali</a>
    </div>

    @include('admin.partials.errors')

    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="field">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order) }}" />
            </div>

            <div class="field">
                <label>Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $project->slug) }}" />
            </div>

            <div class="field">
                <label>Title</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" />
            </div>

            <div class="field">
                <label>Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $project->subtitle) }}" />
            </div>

            <div class="field">
                <label>Client</label>
                <input type="text" name="client" value="{{ old('client', $project->client) }}" />
            </div>

            <div class="field">
                <label>Industry</label>
                <input type="text" name="industry" value="{{ old('industry', $project->industry) }}" />
            </div>

            <div class="field">
                <label>Kategori</label>
                <select name="segment">
                    <option value="">Umum (tampil di beranda saja)</option>
                    <option value="umkm" @selected(old('segment', $project->segment) === 'umkm')>UMKM (tampil juga di halaman UMKM)</option>
                    <option value="bisnis" @selected(old('segment', $project->segment) === 'bisnis')>Bisnis (tampil juga di halaman Bisnis)</option>
                </select>
            </div>

            <div class="field">
                <label>Alamat website (live)</label>
                <input type="url" name="live_url" value="{{ old('live_url', $project->live_url) }}" placeholder="https://namausaha.com" />
                <div class="help">Opsional. Isi hanya jika website masih online dan masih sesuai hasil kerja kita. Domainnya tampil di kartu portofolio.</div>
            </div>

            <div class="field">
                <label>Year</label>
                <input type="text" name="year" value="{{ old('year', $project->year) }}" />
            </div>

            <div class="field">
                <label>Duration</label>
                <input type="text" name="duration" value="{{ old('duration', $project->duration) }}" />
            </div>
        </div>

        <div class="field">
            <label>Hero Image</label>
            @php
            $existingImage = $project->hero_image ? asset('storage/' . $project->hero_image) : null;
            @endphp
            <div class="upload-zone" id="heroImageZone">
                <input type="file" name="hero_image" id="heroImageInput" accept="image/*" style="display: none;" />
                <div class="upload-placeholder" style="display: {{ $existingImage ? 'none' : 'flex' }};">
                    <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <div class="upload-text">
                        <strong>Click to upload</strong> or drag and drop
                    </div>
                    <div class="upload-hint">PNG, JPG, GIF up to 10MB</div>
                </div>
                <div class="upload-preview" style="display: {{ $existingImage ? 'block' : 'none' }};">
                    <img src="{{ $existingImage }}" alt="Preview" />
                    <button type="button" class="upload-remove">×</button>
                </div>
            </div>
            <div class="help">Gambar untuk kartu Work showcase. Upload baru untuk mengganti.</div>
        </div>

        <div class="field">
            <label>Hero Image URL</label>
            <input type="text" name="hero_image_url" value="{{ old('hero_image_url', $project->hero_image_url) }}" />
            <div class="help">Fallback jika tidak upload gambar. URL eksternal (contoh: https://...)</div>
        </div>

        <div class="field">
            <label>Challenge</label>
            <textarea name="challenge">{{ old('challenge', $project->challenge) }}</textarea>
        </div>

        <div class="field">
            <label>Solution</label>
            <textarea name="solution">{{ old('solution', $project->solution) }}</textarea>
        </div>

        <div class="form-grid">
            <div class="field">
                <label>Results JSON</label>
                <textarea name="results_json">{{ old('results_json', $project->results ? json_encode($project->results, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) : '') }}</textarea>
            </div>

            <div class="field">
                <label>Features JSON</label>
                <textarea name="features_json">{{ old('features_json', $project->features ? json_encode($project->features, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) : '') }}</textarea>
            </div>

            <div class="field">
                <label>Tech JSON</label>
                <textarea name="tech_json">{{ old('tech_json', $project->tech ? json_encode($project->tech, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) : '') }}</textarea>
            </div>

            <div class="field">
                <label>Testimonial JSON</label>
                <textarea name="testimonial_json">{{ old('testimonial_json', $project->testimonial ? json_encode($project->testimonial, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) : '') }}</textarea>
            </div>
        </div>

        <div class="field">
            <label class="checkbox">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $project->is_published) ? 'checked' : '' }} />
                Published
            </label>
        </div>

        <div class="row-actions">
            <button class="btn btn-primary" type="submit">Update</button>
            <a class="btn" href="{{ route('admin.projects.index') }}">Batal</a>
        </div>
    </form>
</div>

@include('admin.projects._hero-upload')
@endsection