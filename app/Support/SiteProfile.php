<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\Project;
use App\Models\SiteSetting;

/** Public facts about Danova Digital, read from the admin settings, for llms.txt and the MCP server. */
final class SiteProfile
{
    public const SOCIAL_KEYS = [
        'social.instagram' => 'Instagram',
        'social.facebook' => 'Facebook',
        'social.linkedin' => 'LinkedIn',
        'social.tiktok' => 'TikTok',
        'social.youtube' => 'YouTube',
    ];

    public const DESCRIPTION = 'Studio pembuatan website untuk UMKM, bisnis, dan profesional di Indonesia.';

    public static function settings(): array
    {
        return SiteSetting::query()->pluck('value', 'key')->all();
    }

    /** @return string[] Profile URLs the owner has filled in (used for schema.org sameAs). */
    public static function sameAs(?array $settings = null): array
    {
        $settings ??= self::settings();

        return array_values(array_filter(
            array_map(fn ($key) => self::validUrl($settings[$key] ?? null), array_keys(self::SOCIAL_KEYS))
        ));
    }

    public static function business(): array
    {
        $s = self::settings();
        $wa = SiteSetting::normalizeWhatsappNumber((string) ($s['contact.whatsapp'] ?? '6285111044812'));

        return array_filter([
            'name' => 'Danova Digital',
            'description' => self::DESCRIPTION,
            'url' => route('landing'),
            'language' => 'id',
            'area_served' => 'Indonesia',
            'email' => $s['contact.email'] ?? 'tanya@danovadigital.com',
            'whatsapp' => $wa ? 'https://wa.me/' . $wa : null,
            'phone' => $wa ? '+' . $wa : null,
            'hours' => $s['contact.hours'] ?? null,
            'city' => $s['contact.city'] ?? null,
            'address' => $s['contact.address'] ?? null,
            'profiles' => self::sameAs($s),
        ], fn ($v) => filled($v));
    }

    public static function projects(): array
    {
        return Project::query()->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()
            ->map(fn (Project $p) => array_filter([
                'slug' => $p->slug,
                'title' => $p->title,
                'summary' => $p->subtitle,
                'industry' => $p->industry,
                'url' => route('work.detail', ['slug' => $p->slug]),
            ], fn ($v) => filled($v)))
            ->all();
    }

    public static function project(string $slug): ?array
    {
        $p = Project::query()->where('is_published', true)->where('slug', $slug)->first();
        if (!$p) {
            return null;
        }

        return array_filter([
            'slug' => $p->slug,
            'title' => $p->title,
            'summary' => $p->subtitle,
            'client' => $p->client,
            'industry' => $p->industry,
            'year' => $p->year,
            'challenge' => $p->challenge,
            'solution' => $p->solution,
            'features' => array_values(array_filter((array) ($p->features ?? []))),
            'url' => route('work.detail', ['slug' => $p->slug]),
        ], fn ($v) => filled($v));
    }

    public static function faqs(): array
    {
        return Faq::query()->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()
            ->map(fn (Faq $f) => ['question' => $f->question, 'answer' => $f->answer])->all();
    }

    public static function whatsappLink(?string $message = null): string
    {
        $s = self::settings();
        $wa = SiteSetting::normalizeWhatsappNumber((string) ($s['contact.whatsapp'] ?? '6285111044812'));
        $text = trim((string) $message) !== ''
            ? mb_substr(trim((string) $message), 0, 1500)
            : ($s['contact.whatsapp_prefill'] ?? 'Halo Danova, saya mau tanya soal pembuatan website.');

        return 'https://wa.me/' . $wa . '?text=' . rawurlencode($text);
    }

    public static function llmsTxt(): string
    {
        $b = self::business();
        $out = ["# Danova Digital", '', '> ' . self::DESCRIPTION . ' Kami membantu usaha tampil rapi di internet, supaya calon pelanggan yang mencari Anda langsung yakin, lalu menghubungi.', ''];

        $out[] = '## Halaman utama';
        $out[] = '- [Beranda](' . route('landing') . '): layanan, hasil karya, cara kerja, dan tanya jawab';
        $out[] = '- [Tentang kami](' . route('tentang') . '): cerita, tujuan, dan kontak Danova Digital';
        $out[] = '- [Syarat layanan](' . route('syarat') . '): ketentuan kerja sama pembuatan website';
        $out[] = '';

        $projects = self::projects();
        if ($projects) {
            $out[] = '## Hasil karya';
            foreach ($projects as $p) {
                $note = implode(', ', array_filter([$p['industry'] ?? null, $p['summary'] ?? null]));
                $out[] = '- [' . $p['title'] . '](' . $p['url'] . ')' . ($note !== '' ? ': ' . $note : '');
            }
            $out[] = '';
        }

        $out[] = '## Kontak';
        $out[] = '- Email: ' . $b['email'];
        if (!empty($b['whatsapp'])) {
            $out[] = '- WhatsApp: ' . $b['whatsapp'];
        }
        foreach (array_filter([$b['hours'] ?? null ? 'Jam respons: ' . $b['hours'] : null, $b['city'] ?? null ? 'Kota: ' . $b['city'] : null, $b['address'] ?? null ? 'Alamat: ' . $b['address'] : null]) as $line) {
            $out[] = '- ' . $line;
        }
        $out[] = '';

        $out[] = '## Untuk agen AI';
        $out[] = '- [Sitemap](' . url('/sitemap.xml') . '): daftar semua halaman publik';
        $out[] = '- [MCP Server Card](' . url('/.well-known/mcp/server-card.json') . '): server MCP baca-saja untuk info bisnis dan portofolio';
        $out[] = '- Setiap halaman tersedia dalam Markdown: kirim header `Accept: text/markdown`.';

        return implode("\n", $out) . "\n";
    }

    private static function validUrl(?string $url): ?string
    {
        $url = trim((string) $url);

        return $url !== '' && preg_match('#^https://#i', $url) && filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }
}
