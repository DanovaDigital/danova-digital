@extends('layouts.site')

@php
    $image = $project->previewImageUrl();
    $results = collect($project->results ?? [])->map(fn ($result) => is_array($result)
        ? ['metric' => $result['metric'] ?? null, 'label' => $result['label'] ?? null]
        : ['metric' => null, 'label' => $result]
    )->filter(fn ($result) => filled($result['metric']) || filled($result['label']));
    $features = collect($project->features ?? [])->filter(fn ($feature) => filled($feature));
    $quote = $project->testimonial ?? [];
    $attribution = array_filter([$quote['author'] ?? null, $quote['role'] ?? null]);
    $waMessage = 'Halo Danova, saya lihat portofolio "' . $project->title . '". Saya mau website serupa.';
    $meta = array_filter(['Klien' => $project->client, 'Tahun' => $project->year, 'Durasi' => $project->duration]);
    // Durasi yang hanya mengulang tahun tidak memberi informasi apa pun.
    if (($meta['Durasi'] ?? null) == ($meta['Tahun'] ?? null)) {
        unset($meta['Durasi']);
    }
    $hasBody = $project->challenge || $project->solution || $results->isNotEmpty() || filled($quote['text'] ?? null);
    $hasAside = $meta || $features->isNotEmpty();
@endphp

@section('title', $project->title . ' — Portofolio Danova Digital')
@section('description', $project->subtitle ?: 'Studi kasus ' . $project->title . ' oleh Danova Digital.')
@section('wa_message', $waMessage)

@section('content')
    <header class="case-hero">
        <div class="wrap">
            @if ($preview)
                <a href="{{ route('admin.projects.edit', $project) }}" class="case-back text-link"><span aria-hidden="true">←</span> Kembali ke editor proyek</a>
            @else
                <a href="{{ route('landing') }}#portofolio" class="case-back text-link"><span aria-hidden="true">←</span> Kembali ke portofolio</a>
            @endif
            <div class="case-intro">
                @if ($project->industry)
                    <p class="case-industry">{{ $project->industry }}</p>
                @endif
                <h1>{{ $project->title }}</h1>
                @if ($project->subtitle)
                    <p class="case-lead">{{ $project->subtitle }}</p>
                @endif
                <div class="btn-row">
                    @if ($project->live_url)
                        <a href="{{ $project->live_url }}" class="btn btn-primary" target="_blank" rel="noopener nofollow" data-track-portfolio="work_live" data-project-id="{{ $project->id }}">
                            Kunjungi website @include('partials.icon', ['name' => 'external'])
                        </a>
                    @endif
                    @include('partials.wa-button', ['label' => 'Diskusikan proyek serupa', 'context' => 'work_detail', 'message' => $waMessage, 'class' => $project->live_url ? 'btn btn-ghost' : 'btn btn-primary'])
                </div>
            </div>

            @if ($image)
                <figure class="case-showcase">
                    @include('partials.project-preview', ['image' => $image, 'title' => 'website ' . $project->title, 'loading' => 'eager', 'priority' => 'high'])
                </figure>
            @endif
        </div>
    </header>

    @if ($hasBody || $hasAside)
        <section class="case-section" aria-label="Pengerjaan proyek">
            <div class="wrap case-story {{ $hasBody && $hasAside ? 'case-story-split' : '' }}">
                @if ($hasBody)
                    <div class="case-narrative">
                        @if ($project->challenge)
                            <div><h2>Tantangan klien</h2><p>{{ $project->challenge }}</p></div>
                        @endif
                        @if ($project->solution)
                            <div><h2>Yang kami kerjakan</h2><p>{{ $project->solution }}</p></div>
                        @endif
                        @if ($results->isNotEmpty())
                            <div class="case-results">
                                <h2>Hasil untuk klien</h2>
                                <ul>
                                    @foreach ($results as $result)
                                        <li>
                                            @if (filled($result['metric']))
                                                <strong>{{ $result['metric'] }}</strong>
                                            @endif
                                            @if (filled($result['label']))
                                                <span>{{ $result['label'] }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if (filled($quote['text'] ?? null))
                            <figure class="case-quote">
                                <blockquote>“{{ $quote['text'] }}”</blockquote>
                                @if ($attribution)
                                    <figcaption>{{ implode(', ', $attribution) }}</figcaption>
                                @endif
                            </figure>
                        @endif
                    </div>
                @endif
                @if ($hasAside)
                    <aside class="case-aside">
                        @if ($meta)
                            <dl class="case-facts">
                                @foreach ($meta as $label => $value)
                                    <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                                @endforeach
                            </dl>
                        @endif
                        @if ($features->isNotEmpty())
                            <div class="case-features">
                                <h2>Fitur utama</h2>
                                <ul class="checklist">
                                    @foreach ($features as $feature)
                                        <li><span>{{ $feature }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </aside>
                @endif
            </div>
        </section>
    @endif

    @include('partials.sections.portfolio', ['projects' => $others, 'context' => 'work_other', 'title' => 'Proyek lainnya', 'sub' => '', 'alt' => true])
    @include('partials.sections.contact', ['service' => 'konsultasi', 'context' => 'work_contact', 'message' => $waMessage, 'title' => 'Mau website seperti ini?'])
@endsection
