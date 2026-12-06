@php($defaultLogo = asset('images/DanovaBlue-480.webp'))
<img
    class="danova-logo"
    src="{{ $customLogo ? asset('storage/' . $customLogo) : $defaultLogo }}"
    alt="Danova Digital"
    @if ($customLogo)
        data-fallback="{{ $defaultLogo }}"
        onerror="this.onerror = null; this.src = this.dataset.fallback;"
    @else
        width="480" height="97"
    @endif
>
