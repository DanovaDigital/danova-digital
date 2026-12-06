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
        'priceRange' => 'Rp500.000+',
    ];
    if (!empty($organizationEmail)) {
        $organization['email'] = $organizationEmail;
    }
    if (!empty($organizationPhone)) {
        $organization['telephone'] = $organizationPhone;
    }
    // Address is only published once the owner fills it in (site settings: contact.address / contact.city).
    if (!empty($organizationAddress) || !empty($organizationCity)) {
        $organization['address'] = array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $organizationAddress ?? null,
            'addressLocality' => $organizationCity ?? null,
            'addressCountry' => 'ID',
        ]);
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
