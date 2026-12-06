<a class="mobile-whatsapp" href="{{ route('out.whatsapp', $whatsappContext) }}" aria-label="Chat WhatsApp" data-track-wa="{{ $whatsappContext['context'] ?? 'floating' }}" rel="nofollow">
    @include('partials.whatsapp-icon')
</a>
