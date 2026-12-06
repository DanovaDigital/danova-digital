<?php

namespace Tests\Feature;

use App\Http\Middleware\AdminSessionAuth;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProjectTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): static
    {
        return $this->withSession([AdminSessionAuth::SESSION_KEY => true]);
    }

    public function test_create_form_renders_each_field_once(): void
    {
        $html = $this->admin()->get(route('admin.projects.create'))->assertOk()->getContent();

        foreach (['challenge', 'solution', 'results_text', 'features_text', 'testimonial_text', 'is_published'] as $field) {
            $this->assertSame(1, substr_count($html, 'name="'.$field.'"'), "{$field} duplicated");
        }
        $this->assertSame(1, substr_count($html, 'action="'.route('admin.projects.store').'"'));
        $this->assertStringNotContainsString('name="tech_text"', $html);
    }

    public function test_project_can_be_created_and_updated(): void
    {
        $payload = [
            'slug' => 'demo',
            'title' => 'Demo',
            'results_json' => '[{"metric":"3","label":"paket"}]',
            'features_json' => '["A","B"]',
            'is_published' => 1,
        ];

        $this->admin()->post(route('admin.projects.store'), $payload)->assertRedirect(route('admin.projects.index'));

        $project = Project::firstWhere('slug', 'demo');
        $project->update(['tech' => ['Catatan lama']]);
        $this->assertSame([['metric' => '3', 'label' => 'paket']], $project->results);

        $this->admin()->put(route('admin.projects.update', $project), $payload + ['subtitle' => 'Baru'])
            ->assertRedirect(route('admin.projects.index'));
        $project->refresh();
        $this->assertSame('Baru', $project->subtitle);
        $this->assertSame(['Catatan lama'], $project->tech);
    }

    public function test_invalid_json_is_rejected_instead_of_silently_dropped(): void
    {
        $this->admin()->post(route('admin.projects.store'), [
            'slug' => 'bad', 'title' => 'Bad', 'results_json' => '[{oops',
        ])->assertSessionHasErrors('results_json');

        $this->assertDatabaseMissing('projects', ['slug' => 'bad']);
    }

    public function test_portfolio_preview_shares_public_details_without_showing_internal_technology(): void
    {
        $project = Project::create([
            'slug' => 'katalog-umkm',
            'title' => 'Katalog UMKM',
            'is_published' => false,
            'results' => [['metric' => '+25%', 'label' => 'pesanan masuk'], 'Katalog lebih mudah dibagikan'],
            'tech' => ['Stack internal proyek'],
        ]);

        $publicUrl = route('work.detail', $project->slug);
        $previewUrl = route('admin.projects.show', $project);

        $this->get($previewUrl)->assertRedirect(route('admin.login'));
        $this->get($publicUrl)->assertNotFound();
        $this->get(route('sitemap'))->assertDontSee($publicUrl);

        $this->admin()->get($previewUrl)
            ->assertOk()
            ->assertSee('noindex,nofollow')
            ->assertSeeInOrder(['Hasil untuk klien', '+25%', 'pesanan masuk', 'Katalog lebih mudah dibagikan'])
            ->assertDontSee('Stack internal proyek');

        $project->update(['is_published' => true]);

        $this->get($publicUrl)
            ->assertOk()
            ->assertSee('Hasil untuk klien')
            ->assertDontSee('Stack internal proyek');
        $this->get(route('sitemap'))->assertSee($publicUrl);
    }
}
