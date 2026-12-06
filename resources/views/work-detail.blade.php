@extends('layouts.app')

@section('title'){{ $project['title'] }} · Danova @endsection
@section('description'){{ $project['subtitle'] ?: $project['title'] }} · Portofolio Danova @endsection

@section('hide_header', '1')

@section('styles')
<style>
    @include('partials.portfolio-styles')

    :root { --primary: #2454a5; }
    .work-detail { color: #142746; overflow-wrap: anywhere; }
    .work-detail h1, .work-detail h2 {
        font-family: 'Poppins', sans-serif;
        line-height: 1.06;
        letter-spacing: -.035em;
        text-wrap: balance;
    }
    .work-detail a:focus-visible { outline: 3px solid #2454a5; outline-offset: 4px; }
    .case-wrap { width: min(calc(100% - clamp(2rem, 8vw, 7rem)), 74rem); margin-inline: auto; }
    .case-hero { background: #f1f7ff; border-bottom: 1px solid #dbe8f8; padding: clamp(1.5rem, 4vw, 3rem) 0; }
    .case-bar { position: sticky; top: 0; z-index: 20; background: rgb(255 255 255 / .92); backdrop-filter: blur(8px); border-bottom: 1px solid #dbe8f8; }
    .case-bar .case-wrap { display: flex; align-items: center; min-height: 3.5rem; }
    .case-back { text-decoration: none; display: inline-flex; align-items: center; min-height: 40px; gap: .5rem; padding: .35rem .9rem .35rem .75rem; border: 1px solid #cfe0f6; border-radius: 999px; background: #f1f7ff; color: #2454a5; font-size: .92rem; font-weight: 600; }
    .case-back:hover { background: #e2eeff; }
    .case-top { display: grid; grid-template-columns: minmax(0, 1fr); align-items: center; gap: 1.75rem 3rem; }
    .case-title { font-size: clamp(1.75rem, 3.2vw, 2.6rem); font-weight: 600; max-width: 22ch; }
    .case-subtitle { max-width: 52ch; margin-top: .85rem; color: #475569; font-size: clamp(1rem, 1.5vw, 1.15rem); line-height: 1.6; }
    .case-meta { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem 1.5rem; margin-top: 1.5rem; max-width: 26rem; }
    .case-meta > div { padding-top: .5rem; border-top: 1px solid #ccddf2; }
    .case-meta dt { color: #526071; font-size: .78rem; }
    .case-meta dd { font-size: .95rem; font-weight: 600; margin: .1rem 0 0; }
    .case-media { padding: clamp(.35rem, 1vw, .6rem); background: #dbeaff; border-radius: clamp(.9rem, 2vw, 1.4rem); }
    .case-media > * { border-radius: clamp(.6rem, 1.5vw, .95rem); }
    .case-media .project-preview-image { height: auto; aspect-ratio: 1.55; object-fit: cover; background: #eaf3ff; }
    .case-media .project-preview-empty { aspect-ratio: 1.55; min-height: 0; }
    .case-media:has(.project-preview-image[hidden]), .case-media:not(:has(img)) { background: #e5e7eb; }
    @media (min-width: 62rem) {
        .case-top { grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); }
    }
    .case-body { display: grid; gap: clamp(2rem, 5vw, 3.5rem); padding-block: clamp(2rem, 5vw, 4rem); }
    .case-section { display: grid; grid-template-columns: minmax(0, .44fr) minmax(0, 1fr); gap: 1rem 2.5rem; padding-top: 1.5rem; border-top: 1px solid #dbe8f8; }
    .work-detail h2 { font-size: clamp(1.4rem, 2.6vw, 1.9rem); font-weight: 600; }
    .case-copy { color: #475569; font-size: 1rem; line-height: 1.7; white-space: pre-line; max-width: 62ch; }
    .case-evidence h2 { margin-bottom: 1.25rem; }
    .case-evidence-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 22rem), 1fr)); gap: 1rem; }
    .case-evidence h3 { font: 600 1.08rem/1.4 Poppins, sans-serif; }
    .case-results { background: #eaf3ff; border-radius: 1.25rem; padding: clamp(1.25rem, 4vw, 2.5rem); color: #193d7f; }
    .case-results ul { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(14rem, 100%), 1fr)); gap: 1.25rem; margin-top: 1.3rem; list-style: none; }
    .case-results li { border-top: 1px solid #bed5f2; padding-top: .75rem; color: #234577; font-weight: 600; line-height: 1.45; }
    .case-results .case-result-text { font-size: 1rem; font-weight: 600; }
    .case-results strong { display: block; color: #193d7f; font: 600 clamp(1.4rem, 3vw, 2.25rem)/1.15 'Poppins', sans-serif; }
    .case-features { list-style: none; color: #475569; }
    .case-features li { padding: .65rem 0; border-bottom: 1px solid #dbe8f8; }
    .case-features li:first-child { padding-top: 0; }
    .case-tech { display: flex; flex-wrap: wrap; gap: .55rem; list-style: none; }
    .case-tech li { display: flex; align-items: center; gap: .7rem; min-height: 54px; padding: .55rem .9rem; border: 1px solid #dbe8f8; border-radius: .65rem; background: #f4f8fe; color: #234577; font-weight: 600; }
    .case-tech img { flex: none; object-fit: contain; }
    .case-quote { display: grid; align-content: start; gap: 1rem; padding: clamp(1.25rem, 4vw, 2.5rem); border-radius: 1.25rem; background: #173765; color: #fff; }
    .case-quote blockquote { font: 600 clamp(1.25rem, 3.4vw, 2rem)/1.4 Poppins, sans-serif; }
    .case-quote figcaption { color: #dceaff; font-size: .95rem; }
    .case-cta { display: flex; align-items: center; justify-content: space-between; gap: 1rem 2rem; border: 1px solid #dbe8f8; border-radius: 1.25rem; background: #f1f7ff; padding: clamp(1.25rem, 4vw, 2.5rem); }
    .case-cta p { margin-top: .5rem; color: #475569; }
    .case-cta a { flex-shrink: 0; display: inline-grid; place-items: center; min-height: 48px; padding: .65rem 1.15rem; border-radius: .75rem; background: #2454a5; color: #fff; font-weight: 600; }
    .case-cta a:hover { background: #193d7f; }
    @media (max-width: 768px) {
        .case-section { grid-template-columns: 1fr; }
        .case-cta { flex-direction: column; align-items: start; }
    }
</style>
@endsection

@section('content')
<main id="content" class="work-detail">
    <div class="case-bar">
        <div class="case-wrap">
            <a class="case-back" href="{{ route('bisnis') }}#portofolio"><span aria-hidden="true">←</span> Kembali</a>
        </div>
    </div>

    <section class="case-hero">
        <div class="case-wrap">
            @php
                $metadata = array_filter(
                    ['client' => 'Klien', 'industry' => 'Industri', 'year' => 'Tahun', 'duration' => 'Durasi'],
                    fn ($field) => filled($project[$field]),
                    ARRAY_FILTER_USE_KEY
                );
            @endphp
            <div class="case-top">
                <div class="case-head">
                    <h1 class="case-title">{{ $project['title'] }}</h1>
                    @if ($project['subtitle'])
                        <p class="case-subtitle">{{ $project['subtitle'] }}</p>
                    @endif
                    @if ($metadata)
                        <dl class="case-meta">
                            @foreach ($metadata as $field => $label)
                                <div><dt>{{ $label }}</dt><dd>{{ $project[$field] }}</dd></div>
                            @endforeach
                        </dl>
                    @endif
                </div>
                <div class="case-media">
                    @include('partials.project-preview', ['image' => $project['image'], 'title' => $project['title'], 'loading' => 'eager'])
                </div>
            </div>
        </div>
    </section>

    <div class="case-wrap case-body">
        @if ($project['results'] || !empty($project['testimonial']['text']))
            <section class="case-evidence" aria-labelledby="case-evidence-title">
                <h2 id="case-evidence-title">Dampak untuk klien</h2>
                <div class="case-evidence-grid">
                    @if ($project['results'])
                        <div class="case-results">
                            <h3>Hasil proyek</h3>
                            <ul>
                                @foreach ($project['results'] as $result)
                                    <li>
                                        @if (is_array($result))
                                            @if (filled($result['metric'] ?? null))<strong>{{ $result['metric'] }}</strong>@endif
                                            {{ $result['label'] ?? '' }}
                                        @else
                                            <span class="case-result-text">{{ $result }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (!empty($project['testimonial']['text']))
                        <figure class="case-quote">
                            <h3>Kata klien</h3>
                            <blockquote>“{{ $project['testimonial']['text'] }}”</blockquote>
                            @php
                                $attribution = array_filter([
                                    $project['testimonial']['author'] ?? null,
                                    $project['testimonial']['role'] ?? null,
                                ]);
                            @endphp
                            @if ($attribution)
                                <figcaption>{{ implode(' · ', $attribution) }}</figcaption>
                            @endif
                        </figure>
                    @endif
                </div>
            </section>
        @endif

        @foreach (['challenge' => 'Tantangan proyek', 'solution' => 'Pendekatan Danova'] as $field => $label)
            @if (filled($project[$field]))
                <section class="case-section">
                    <h2>{{ $label }}</h2>
                    <p class="case-copy">{{ $project[$field] }}</p>
                </section>
            @endif
        @endforeach

        @if ($project['features'])
            <section class="case-section">
                <h2>Fitur utama</h2>
                <ul class="case-features">
                    @foreach ($project['features'] as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($project['tech'])
            @php
                $techLogos = [
                    'laravel' => 'laravel/laravel-original.svg',
                    'blade' => 'laravel/laravel-original.svg',
                    'vite' => 'vitejs/vitejs-original.svg',
                    'vitejs' => 'vitejs/vitejs-original.svg',
                    'css' => 'css3/css3-original.svg',
                    'css3' => 'css3/css3-original.svg',
                    'html' => 'html5/html5-original.svg',
                    'html5' => 'html5/html5-original.svg',
                    'php' => 'php/php-original.svg',
                    'javascript' => 'javascript/javascript-original.svg',
                    'typescript' => 'typescript/typescript-original.svg',
                    'react' => 'react/react-original.svg',
                    'vue' => 'vuejs/vuejs-original.svg',
                    'vue.js' => 'vuejs/vuejs-original.svg',
                    'next.js' => 'nextjs/nextjs-original.svg',
                    'node.js' => 'nodejs/nodejs-original.svg',
                    'tailwind css' => 'tailwindcss/tailwindcss-original.svg',
                    'tailwindcss' => 'tailwindcss/tailwindcss-original.svg',
                    'mysql' => 'mysql/mysql-original.svg',
                    'postgresql' => 'postgresql/postgresql-original.svg',
                    'vercel' => 'vercel/vercel-original.svg',
                    'figma' => 'figma/figma-original.svg',
                ];
            @endphp
            <section class="case-section">
                <h2>Teknologi</h2>
                <ul class="case-tech">
                    @foreach ($project['tech'] as $technology)
                        <li>
                            @if ($logo = $techLogos[strtolower(trim($technology))] ?? null)
                                <img width="30" height="30" loading="lazy" alt=""
                                    src="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.17.0/icons/{{ $logo }}"
                                    onerror="this.hidden = true;">
                            @endif
                            <span>{{ $technology }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="case-cta">
            <div>
                <h2>Punya proyek serupa?</h2>
                <p>Diskusikan kebutuhan Anda dengan tim Danova.</p>
            </div>
            <a href="{{ route('out.whatsapp', ['context' => 'work_detail', 'project_id' => $project['id'], 'project_title' => $project['title']]) }}">Diskusikan via WhatsApp</a>
        </section>
    </div>
</main>
@endsection
