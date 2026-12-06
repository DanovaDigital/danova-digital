{{-- Decorative CSS-only device mockups (no images). $variant: home | umkm | bisnis --}}
@php($variant = $variant ?? 'home')
<div class="mock mock-{{ $variant }}" aria-hidden="true">
    @if ($variant !== 'umkm')
        <div class="mock-browser">
            <div class="mock-bar"><i></i><i></i><i></i><span>usahaanda.com</span></div>
            <div class="mock-page">
                <div class="mock-nav"><b></b><span></span><span></span><span></span></div>
                <div class="mock-hero-row">
                    <div>
                        <div class="mock-line w80 thick"></div>
                        <div class="mock-line w60 thick"></div>
                        <div class="mock-line w90"></div>
                        <div class="mock-line w70"></div>
                        <div class="mock-btn">Hubungi kami</div>
                    </div>
                    <div class="mock-chart"><i style="height:40%"></i><i style="height:62%"></i><i style="height:48%"></i><i style="height:80%"></i><i style="height:95%"></i></div>
                </div>
                <div class="mock-cards"><span></span><span></span><span></span></div>
            </div>
        </div>
    @endif
    @if ($variant !== 'bisnis')
        <div class="mock-phone">
            <div class="mock-notch"></div>
            <div class="mock-store">
                <div class="mock-store-head"><b>Nama Usahamu</b><small>Buka · 08.00–21.00</small></div>
                <div class="mock-products">
                    @foreach (['#FFD9B8', '#C9E4FF', '#D6F5E3', '#F9D0DD'] as $tone)
                        <div class="mock-product"><span style="background: {{ $tone }}"></span><div class="mock-line w80"></div><div class="mock-line w50 mock-price"></div></div>
                    @endforeach
                </div>
                <div class="mock-wa">Pesan via WhatsApp</div>
            </div>
        </div>
    @endif
    @if ($variant === 'bisnis')
        <div class="mock-chip mock-chip-a"><span>↗</span> Leads tercatat</div>
        <div class="mock-chip mock-chip-b"><span>✓</span> Tampil di Google</div>
    @else
        <div class="mock-chip mock-chip-a"><span>✓</span> Online 24 jam</div>
        <div class="mock-chip mock-chip-b"><span>✎</span> Update dari HP</div>
    @endif
</div>
