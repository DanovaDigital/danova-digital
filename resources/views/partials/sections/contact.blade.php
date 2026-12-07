{{-- Shared contact block: WhatsApp + short form. --}}
@php
    $email = optional($settings->get('contact.email'))->value ?? 'tanya@danovadigital.com';
    $waDigits = \App\Models\SiteSetting::normalizeWhatsappNumber((string) (optional($settings->get('contact.whatsapp'))->value ?? '6285111044812'));
@endphp
<section id="{{ $id ?? 'kontak' }}" class="section">
    <div class="wrap">
        <div class="contact-panel">
            <div class="contact-copy">
                <span class="kicker">{{ $kicker ?? 'Kontak' }}</span>
                <h2>{{ $title ?? 'Ceritakan usaha Anda' }}</h2>
                {{-- $text is always a string written in these templates, never user input. --}}
                <p>{!! $text ?? 'Kirim pesan lewat WhatsApp, atau tinggalkan nomor dan kami yang menghubungi. Konsultasi pertama <mark class="free">gratis</mark>, tanpa komitmen.' !!}</p>
                <div class="btn-row">
                    @include('partials.wa-button', ['label' => $waLabel ?? 'Chat WhatsApp', 'context' => $context, 'message' => $message, 'class' => 'btn btn-white'])
                </div>
                <ul class="contact-list">
                    <li>@include('partials.icon', ['name' => 'whatsapp'])<a href="{{ route('out.whatsapp', ['context' => $context . '_number', 'message' => $message]) }}" rel="nofollow" data-track-wa="{{ $context }}_number">+{{ $waDigits }}</a></li>
                    <li>@include('partials.icon', ['name' => 'mail'])<a href="mailto:{{ $email }}">{{ $email }}</a></li>
                </ul>
            </div>
            @include('partials.quick-brief', array_merge(['service' => $service, 'context' => $context . '_form'], $form ?? []))
        </div>
    </div>
</section>
