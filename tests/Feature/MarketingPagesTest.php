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
        foreach (['/', '/tentang'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            preg_match('/<title>(.*?)<\/title>/s', $html, $m);
            $titles[] = $m[1] ?? '';
            $this->assertSame(1, substr_count($html, '<h1'), "$path must have exactly one h1");
        }
        $this->assertSame('Danova Digital', $titles[0]);
        $this->assertCount(2, array_unique($titles));
    }

    public function test_public_pages_do_not_talk_about_money(): void
    {
        foreach (['/', '/tentang'] as $path) {
            $text = strip_tags(preg_replace('#<(script|style)\b.*?</\1>#s', '', $this->get($path)->getContent()));

            $this->assertDoesNotMatchRegularExpression('/Rp\s?[\d.]+/i', $text, "$path shows a price");
            $this->assertDoesNotMatchRegularExpression('/\bDP\b|50\s?%|lunas/i', $text, "$path talks about payment terms");
        }
    }

    public function test_old_segment_pages_redirect_home(): void
    {
        $this->get('/umkm')->assertStatus(301)->assertRedirect('/');
        $this->get('/bisnis')->assertStatus(301)->assertRedirect('/');
    }

    public function test_primary_ctas_go_to_whatsapp_with_prefilled_message(): void
    {
        $this->get('/')->assertSee('context=home_hero', false);

        $this->get(route('out.whatsapp', ['context' => 'home_hero', 'message' => 'Halo Danova, saya mau cerita soal usaha saya.']))
            ->assertRedirectContains('text=Halo%20Danova%2C%20saya%20mau%20cerita%20soal%20usaha%20saya.');

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_short_brief_saves_lead(): void
    {
        $this->get(route('landing'))->assertSee('Atau isi form singkat');

        $this->postJson(route('brief.store'), [
            'draft_id' => (string) Str::uuid(),
            'brand' => 'Warung Bu Sari',
            'phone' => '0812 3456 7890',
            'service' => 'konsultasi',
            'notes' => 'Menu dan lokasi',
        ])->assertCreated();

        $this->assertSame(1, Lead::query()->count());
    }

    public function test_track_endpoint_records_whitelisted_events_only(): void
    {
        $this->post(route('track'), ['event' => 'form_submit', 'context' => 'home_form'])->assertNoContent();
        $this->postJson(route('track'), ['event' => 'something_else'])->assertUnprocessable();

        $this->assertSame(1, AnalyticsEvent::query()->where('event_name', 'form_submit')->where('event_type', 'interaction')->count());
    }

    public function test_sitemap_lists_current_pages_only(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee('/tentang')->assertDontSee('/umkm')->assertDontSee('/bisnis');
    }
}
