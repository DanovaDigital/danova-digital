<?php

namespace Tests\Feature;

use App\Models\AnalyticsEvent;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class MarketingPagesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_public_pages_render_with_unique_titles(): void
    {
        $titles = [];
        foreach (['/', '/umkm', '/bisnis', '/tentang'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            preg_match('/<title>(.*?)<\/title>/s', $html, $m);
            $titles[] = $m[1] ?? '';
            $this->assertSame(1, substr_count($html, '<h1'), "$path must have exactly one h1");
        }
        $this->assertCount(4, array_unique($titles));
    }

    public function test_umkm_page_has_no_jargon_and_one_price(): void
    {
        $text = strip_tags(preg_replace('#<(script|style)\b.*?</\1>#s', '', $this->get('/umkm')->getContent()));

        foreach (['CRUD', 'Pixel', 'GA4', 'CRM', 'API', 'SSL'] as $word) {
            $this->assertDoesNotMatchRegularExpression('/\b' . $word . '\b/i', $text, "/umkm contains $word");
        }
        preg_match_all('/Rp\s?[\d.]+(\s?(ribu|juta))?/i', $text, $prices);
        $this->assertSame(['500'], array_values(array_unique(array_map(fn ($p) => preg_replace('/\D/', '', $p) === '500000' ? '500' : preg_replace('/\D/', '', $p), $prices[0]))));
        $this->assertStringNotContainsString('juta', mb_strtolower($text));
    }

    public function test_primary_ctas_go_to_whatsapp_with_prefilled_message(): void
    {
        $this->get('/umkm')->assertSee('message=Halo%20Danova%2C%20saya%20mau%20tanya%20paket%20website%20UMKM', false);

        $this->get(route('out.whatsapp', ['context' => 'umkm_hero', 'message' => 'Halo Danova, saya mau tanya paket website UMKM']))
            ->assertRedirectContains('text=Halo%20Danova%2C%20saya%20mau%20tanya%20paket%20website%20UMKM');

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_short_brief_saves_umkm_lead(): void
    {
        $this->get(route('landing'))->assertSee('Atau isi form singkat');
        $this->get(route('umkm'))->assertSee('Atau isi form singkat');

        $this->postJson(route('brief.store'), [
            'draft_id' => (string) Str::uuid(),
            'brand' => 'Warung Bu Sari',
            'phone' => '0812 3456 7890',
            'service' => 'umkm',
            'notes' => 'Menu dan lokasi',
        ])->assertCreated();

        $this->assertSame('Website UMKM (mulai Rp500.000)', Lead::query()->sole()->service);
    }

    public function test_track_endpoint_records_whitelisted_events_only(): void
    {
        $this->post(route('track'), ['event' => 'form_submit', 'context' => 'umkm_form'])->assertNoContent();
        $this->postJson(route('track'), ['event' => 'something_else'])->assertUnprocessable();

        $this->assertSame(1, AnalyticsEvent::query()->where('event_name', 'form_submit')->where('event_type', 'interaction')->count());
    }

    public function test_sitemap_lists_new_pages(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee('/umkm')->assertSee('/bisnis')->assertSee('/tentang');
    }
}
