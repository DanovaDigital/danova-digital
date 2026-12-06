{{-- Shared portfolio grid. Same look on every page. Hidden when there are no published projects. --}}
@if ($projects->isNotEmpty())
<section id="portofolio" class="section {{ $alt ?? false ? 'section-alt' : '' }}">
    <div class="wrap">
        <div class="section-head split-head">
            <div>
                <span class="kicker">Portofolio</span>
                <h2>{{ $title ?? 'Hasil karya kami' }}</h2>
            </div>
            @if (($sub ?? 'x') !== '')<p class="hint">@include('partials.icon', ['name' => 'pointer']){{ $sub ?? 'Klik untuk lihat detail tiap proyek.' }}</p>@endif
        </div>
        <div class="works scroll-x">
            @foreach ($projects as $project)
                @php($img = $project->hero_image ? asset('storage/' . $project->hero_image) : $project->hero_image_url)
                <a href="{{ route('work.detail', $project->slug) }}" class="work" data-track-portfolio="{{ $context ?? 'portfolio' }}" data-project-id="{{ $project->id }}">
                    <div class="work-frame">
                        <div class="work-bar"><i></i><i></i><i></i>@if ($project->liveDomain())<span>{{ $project->liveDomain() }}</span>@endif</div>
                        @if ($img)
                            <img src="{{ $img }}" alt="Tampilan website {{ $project->title }}" loading="lazy" decoding="async" width="640" height="400">
                        @else
                            <div class="work-empty">{{ $project->title }}</div>
                        @endif
                    </div>
                    <div class="work-meta">
                        <div>
                            @if ($project->industry)<span class="work-tag">{{ $project->industry }}</span>@endif
                            <h3>{{ $project->title }}</h3>
                            @if ($project->liveDomain())<span class="work-domain">@include('partials.icon', ['name' => 'globe']){{ $project->liveDomain() }}</span>@endif
                        </div>
                        <span class="work-go" aria-hidden="true">→</span>
                    </div>
                    @if (($detailed ?? false) && $project->challenge)
                        @php($firstResult = collect($project->results)->first())
                        <p class="work-desc">{{ \Illuminate\Support\Str::limit($project->challenge, 110) }}</p>
                        @if (is_array($firstResult) && ! empty($firstResult['metric']))
                            <p class="work-result"><strong>{{ $firstResult['metric'] }}</strong> {{ $firstResult['label'] ?? '' }}</p>
                        @endif
                    @endif
                </a>
            @endforeach
        </div>
        @if ($projects->count() > 1)<p class="swipe-hint">Geser untuk lihat lainnya →</p>@endif
        @if (($testimonials ?? collect())->isNotEmpty())
            <div class="grid grid-3 scroll-x quotes">
                @foreach ($testimonials->take(3) as $t)
                    <figure class="card quote">
                        <blockquote>“{{ $t->quote }}”</blockquote>
                        <figcaption><strong>{{ $t->name }}</strong>@if ($t->title), {{ $t->title }}@endif</figcaption>
                    </figure>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endif
