@extends('layouts.site')

@php
    $img = $project->hero_image ? asset('storage/' . $project->hero_image) : $project->hero_image_url;
    $results = collect($project->results ?? [])->filter();
    $features = collect($project->features ?? [])->filter();
    $tech = collect($project->tech ?? [])->filter();
    $quote = $project->testimonial ?? [];
    $waMessage = 'Halo Danova, saya lihat portofolio "' . $project->title . '". Saya mau website serupa.';
    $meta = array_filter(['Klien' => $project->client, 'Industri' => $project->industry, 'Tahun' => $project->year, 'Durasi' => $project->duration]);
@endphp

@section('title', $project->title . ' — Portofolio Danova Digital')
@section('description', $project->subtitle ?: 'Studi kasus ' . $project->title . ' oleh Danova Digital.')
@section('wa_message', $waMessage)

@section('content')
    <section class="case-head-sec">
        <div class="wrap">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="{{ route('landing') }}">Beranda</a><span aria-hidden="true">/</span>
                <a href="{{ route('landing') }}#portofolio">Portofolio</a><span aria-hidden="true">/</span>
                <span aria-current="page">{{ $project->title }}</span>
            </nav>
            <div class="case-intro">
                <div>
                    @if ($project->industry)<span class="work-tag">{{ $project->industry }}</span>@endif
                    <h1>{{ $project->title }}</h1>
                    @if ($project->subtitle)<p class="lead">{{ $project->subtitle }}</p>@endif
                    <div class="btn-row">
                        @if ($project->live_url)
                            <a href="{{ $project->live_url }}" class="btn btn-primary" target="_blank" rel="noopener nofollow" data-track-portfolio="work_live" data-project-id="{{ $project->id }}">Kunjungi website @include('partials.icon', ['name' => 'external'])</a>
                        @endif
                        @include('partials.wa-button', ['label' => 'Mau yang serupa', 'context' => 'work_detail', 'message' => $waMessage, 'class' => $project->live_url ? 'btn btn-ghost' : 'btn btn-primary'])
                    </div>
                </div>
                @if ($meta)
                    <dl class="case-facts">
                        @foreach ($meta as $label => $value)
                            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                        @endforeach
                        @if ($project->liveDomain())
                            <div><dt>Website</dt><dd><a href="{{ $project->live_url }}" target="_blank" rel="noopener nofollow">{{ $project->liveDomain() }}</a></dd></div>
                        @endif
                    </dl>
                @endif
            </div>
            <div class="case-shot">
                <div class="work-bar"><i></i><i></i><i></i><span>{{ $project->liveDomain() ?? \Illuminate\Support\Str::slug($project->title) . '.com' }}</span></div>
                @if ($img)
                    <img src="{{ $img }}" alt="Tampilan website {{ $project->title }}" width="1200" height="750" fetchpriority="high">
                @else
                    <div class="work-empty">{{ $project->title }}</div>
                @endif
            </div>
        </div>
    </section>

    @if ($results->isNotEmpty())
        <section class="section section-alt">
            <div class="wrap">
                <div class="section-head"><span class="kicker">Hasil</span><h2>Dampak untuk klien</h2></div>
                <ul class="case-metrics">
                    @foreach ($results as $r)
                        <li>
                            @if (is_array($r))
                                @if (filled($r['metric'] ?? null))<strong>{{ $r['metric'] }}</strong>@endif
                                <span>{{ $r['label'] ?? '' }}</span>
                            @else
                                <span>{{ $r }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <p class="case-note">Angka adalah hasil bisnis klien setelah website online.</p>
            </div>
        </section>
    @endif

    @if ($project->challenge || $project->solution)
        <section class="section">
            <div class="wrap case-story">
                @if ($project->challenge)
                    <div><span class="kicker">Masalah</span><h2>Tantangan klien</h2><p>{{ $project->challenge }}</p></div>
                @endif
                @if ($project->solution)
                    <div><span class="kicker">Solusi</span><h2>Yang kami kerjakan</h2><p>{{ $project->solution }}</p></div>
                @endif
            </div>
        </section>
    @endif

    @if ($features->isNotEmpty() || $tech->isNotEmpty())
        <section class="section section-alt">
            <div class="wrap case-story">
                @if ($features->isNotEmpty())
                    <div>
                        <span class="kicker">Fitur</span><h2>Fitur utama</h2>
                        <ul class="checklist">@foreach ($features as $f)<li><span>{{ $f }}</span></li>@endforeach</ul>
                    </div>
                @endif
                @if ($tech->isNotEmpty())
                    <div>
                        <span class="kicker">Teknologi</span><h2>Dibangun dengan</h2>
                        <ul class="chips">@foreach ($tech as $t)<li>{{ $t }}</li>@endforeach</ul>
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if (! empty($quote['text']))
        <section class="section">
            <div class="wrap narrow">
                <figure class="case-quote">
                    <blockquote>“{{ $quote['text'] }}”</blockquote>
                    <figcaption>{{ implode(' · ', array_filter([$quote['author'] ?? null, $quote['role'] ?? null])) }}</figcaption>
                </figure>
            </div>
        </section>
    @endif

    @include('partials.sections.portfolio', ['projects' => $others, 'context' => 'work_other', 'title' => 'Proyek lainnya', 'sub' => '', 'alt' => true])
    @include('partials.sections.contact', ['service' => 'konsultasi', 'context' => 'work_contact', 'message' => $waMessage, 'title' => 'Mau website seperti ini?'])
@endsection
