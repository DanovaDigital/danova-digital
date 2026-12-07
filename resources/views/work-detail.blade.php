@extends('layouts.site')

@php
    $image = $project->previewImageUrl();
    $results = collect($project->results ?? [])->map(fn ($result) => is_array($result)
        ? ['metric' => $result['metric'] ?? null, 'label' => $result['label'] ?? null]
        : ['metric' => null, 'label' => $result]
    )->filter(fn ($result) => filled($result['metric']) || filled($result['label']))->values();
    $features = collect($project->features ?? [])->filter(fn ($feature) => filled($feature))->values();
    $quote = $project->testimonial ?? [];
    $attribution = array_filter([$quote['author'] ?? null, $quote['role'] ?? null]);
    $waMessage = 'Halo Danova, saya lihat karya "' . $project->title . '". Saya mau website serupa untuk usaha saya.';

    $meta = array_filter(['Klien' => $project->client, 'Bidang' => $project->industry, 'Tahun' => $project->year, 'Durasi' => $project->duration]);
    // Durasi yang hanya mengulang tahun tidak memberi informasi apa pun.
    if (($meta['Durasi'] ?? null) == ($meta['Tahun'] ?? null)) {
        unset($meta['Durasi']);
    }
    $domain = $project->liveDomain();

    // Setiap bagian cerita diberi nomor urut sesuai yang benar-benar terisi.
    $blocks = collect([
        $project->challenge ? 'challenge' : null,
        ($project->solution || $features->isNotEmpty()) ? 'solution' : null,
        $results->isNotEmpty() ? 'results' : null,
    ])->filter()->values();
    $no = fn (string $key) => str_pad((string) ($blocks->search($key) + 1), 2, '0', STR_PAD_LEFT);
@endphp

@section('title', $project->title . ' | Danova Digital')
@section('description', $project->subtitle ?: 'Cerita di balik website ' . $project->title . ', dirancang dan dibangun oleh Danova Digital.')
@section('wa_message', $waMessage)

@section('content')
    <header class="case-hero">
        <div class="wrap">
            @if ($preview)
                <a href="{{ route('admin.projects.edit', $project) }}" class="case-back text-link"><span aria-hidden="true">←</span> Kembali ke editor proyek</a>
            @else
                <a href="{{ route('landing') }}#portofolio" class="case-back text-link"><span aria-hidden="true">←</span> Semua karya</a>
            @endif

            <div class="case-head">
                <div>
                    @if ($project->industry)
                        <p class="case-industry">{{ $project->industry }}</p>
                    @endif
                    <h1>{{ $project->title }}</h1>
                    @if ($project->subtitle)
                        <p class="case-lead">{{ $project->subtitle }}</p>
                    @endif
                </div>
                <div class="case-actions">
                    @if ($project->live_url)
                        <a href="{{ $project->live_url }}" class="btn btn-primary" target="_blank" rel="noopener nofollow" data-track-portfolio="work_live" data-project-id="{{ $project->id }}">
                            Kunjungi website @include('partials.icon', ['name' => 'external'])
                        </a>
                    @endif
                    @include('partials.wa-button', ['label' => 'Buat yang serupa', 'context' => 'work_detail', 'message' => $waMessage, 'class' => $project->live_url ? 'btn btn-ghost' : 'btn btn-primary'])
                </div>
            </div>

            @if ($meta || $domain)
                <dl class="case-meta">
                    @foreach ($meta as $label => $value)
                        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                    @endforeach
                    @if ($domain)
                        <div><dt>Website</dt><dd><a href="{{ $project->live_url }}" target="_blank" rel="noopener nofollow">{{ $domain }}</a></dd></div>
                    @endif
                </dl>
            @endif

            @if ($image)
                <figure class="case-showcase">
                    <div class="case-bar" aria-hidden="true"><i></i><i></i><i></i>@if ($domain)<span>{{ $domain }}</span>@endif</div>
                    @include('partials.project-preview', ['image' => $image, 'title' => 'website ' . $project->title, 'loading' => 'eager', 'priority' => 'high'])
                </figure>
            @endif
        </div>
    </header>

    @if ($blocks->isNotEmpty() || filled($quote['text'] ?? null))
        <section class="case-body" aria-label="Cerita proyek">
            <div class="wrap">
                @if ($project->challenge)
                    <div class="case-block">
                        <h2 class="case-label"><span>{{ $no('challenge') }}</span>Tantangan</h2>
                        <div class="case-content">
                            <p>{{ $project->challenge }}</p>
                        </div>
                    </div>
                @endif

                @if ($blocks->contains('solution'))
                    <div class="case-block">
                        <h2 class="case-label"><span>{{ $no('solution') }}</span>Yang kami kerjakan</h2>
                        <div class="case-content">
                            @if ($project->solution)
                                <p>{{ $project->solution }}</p>
                            @endif
                            @if ($features->isNotEmpty())
                                <div class="case-features">
                                    <h3>Fitur utama</h3>
                                    <ul>
                                        @foreach ($features as $feature)
                                            <li>{{ $feature }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($results->isNotEmpty())
                    <div class="case-block">
                        <h2 class="case-label"><span>{{ $no('results') }}</span>Hasilnya</h2>
                        <div class="case-content">
                            <ul class="case-results">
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
                    </div>
                @endif

                @if (filled($quote['text'] ?? null))
                    <figure class="case-quote">
                        <blockquote>{{ $quote['text'] }}</blockquote>
                        @if ($attribution)
                            <figcaption>{{ implode(', ', $attribution) }}</figcaption>
                        @endif
                    </figure>
                @endif
            </div>
        </section>
    @endif

    @include('partials.sections.portfolio', ['projects' => $others, 'context' => 'work_other', 'title' => 'Karya lainnya', 'sub' => '', 'alt' => true])
    @include('partials.sections.contact', ['service' => 'konsultasi', 'context' => 'work_contact', 'message' => $waMessage, 'title' => 'Mau website seperti ini?'])
@endsection
