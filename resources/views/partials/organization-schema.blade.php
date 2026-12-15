@php
    $siteUrl = route('landing');
    $organization = [
        '@type' => ['Organization', 'ProfessionalService'],
        '@id' => $siteUrl . '#organization',
        'name' => 'Danova Digital',
        'url' => $siteUrl,
        'logo' => asset('images/DanovaFavicon-192.png'),
        'image' => asset('images/DanovaBlue-480.png'),
        'description' => 'Jasa pembuatan website untuk UMKM dan bisnis di Indonesia.',
        'areaServed' => ['@type' => 'Country', 'name' => 'Indonesia'],
    ];
    if (!empty($organizationEmail)) {
        $organization['email'] = $organizationEmail;
    }
    if (!empty($organizationPhone)) {
        $organization['telephone'] = $organizationPhone;
    }
    // Street and city are published only once the owner fills them in (site settings: contact.address / contact.city).
    // Country is always known, so the address node is never empty.
    $organization['address'] = array_filter([
        '@type' => 'PostalAddress',
        'streetAddress' => $organizationAddress ?? null,
        'addressLocality' => $organizationCity ?? null,
        'addressCountry' => 'ID',
    ]);
    if (!empty($organizationEmail) || !empty($organizationPhone)) {
        $organization['contactPoint'] = array_filter([
            '@type' => 'ContactPoint',
            'contactType' => 'customer support',
            'email' => $organizationEmail ?? null,
            'telephone' => $organizationPhone ?? null,
            'availableLanguage' => ['id', 'en'],
        ]);
    }
    // Social/directory profiles from admin settings (social.*); omitted until at least one is filled in.
    if (!empty($organizationSameAs)) {
        $organization['sameAs'] = array_values($organizationSameAs);
    }
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            $organization,
            [
                '@type' => 'WebSite',
                '@id' => $siteUrl . '#website',
                'name' => 'Danova Digital',
                'url' => $siteUrl,
                'inLanguage' => 'id-ID',
                'publisher' => ['@id' => $organization['@id']],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
