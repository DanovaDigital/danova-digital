{{-- Shared FAQ. $items = [[question, answer], ...] --}}
@if (count($items))
<section id="faq" class="section {{ $alt ?? false ? 'section-alt' : '' }}">
    <div class="wrap faq-grid">
        <div class="faq-side">
            <span class="kicker">FAQ</span>
            <h2>Pertanyaan yang sering ditanyakan</h2>
            <p>Pertanyaan lain? Tanya langsung saja, <mark class="free">gratis</mark>.</p>
            @include('partials.wa-button', ['label' => 'Tanya via WhatsApp', 'context' => ($context ?? 'faq'), 'message' => ($message ?? 'Halo Danova, saya mau tanya soal pembuatan website.'), 'class' => 'btn btn-ghost'])
        </div>
        <div class="faq">
            @foreach ($items as [$q, $a])
                <details @if ($loop->first) open @endif><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
            @endforeach
        </div>
    </div>
</section>
@endif
