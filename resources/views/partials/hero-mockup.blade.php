{{-- Hero showcase built from real client screenshots (public/images/showcase). $variant: home | umkm | bisnis --}}
@php
    $variant = $variant ?? 'home';
    $img = fn ($n) => asset('images/showcase/' . $n . '.webp');
@endphp
<div class="mock mock-{{ $variant }}" aria-hidden="true">
    @if ($variant === 'umkm')
        <div class="mock-browser">
            <div class="mock-bar"><i></i><i></i><i></i><span>bilaastore.my.id</span></div>
            <img src="{{ $img('bilaastore-d') }}" alt="" width="1000" height="625" fetchpriority="high">
        </div>
        <div class="mock-phone"><img src="{{ $img('bilaastore-m') }}" alt="" width="420" height="907"></div>
    @elseif ($variant === 'bisnis')
        <div class="mock-browser">
            <div class="mock-bar"><i></i><i></i><i></i><span>kopergrosir.com</span></div>
            <img src="{{ $img('kopergrosir-d') }}" alt="" width="1000" height="625" fetchpriority="high">
        </div>
        @if (file_exists(public_path('images/showcase/alineasstudio-d.webp')))
            <div class="mock-browser mock-back">
                <div class="mock-bar"><i></i><i></i><i></i><span>alineasstudio.web.id</span></div>
                <img src="{{ $img('alineasstudio-d') }}" alt="" width="1000" height="625">
            </div>
        @endif
    @else
        <div class="mock-browser">
            <div class="mock-bar"><i></i><i></i><i></i><span>kopergrosir.com</span></div>
            <img src="{{ $img('kopergrosir-d') }}" alt="" width="1000" height="625" fetchpriority="high">
        </div>
        <div class="mock-phone"><img src="{{ $img('bilaastore-m') }}" alt="" width="420" height="907"></div>
    @endif
    @if ($variant === 'bisnis')
        <div class="mock-chip mock-chip-a"><span>↗</span> Leads tercatat</div>
        <div class="mock-chip mock-chip-b"><span>✓</span> Tampil di Google</div>
    @else
        <div class="mock-chip mock-chip-a"><span>✓</span> Online 24 jam</div>
        <div class="mock-chip mock-chip-b"><span>✎</span> Update dari HP</div>
    @endif
</div>
