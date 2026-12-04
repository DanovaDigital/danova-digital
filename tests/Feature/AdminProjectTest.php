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

        foreach (['challenge', 'solution', 'results_json', 'features_json', 'tech_json', 'testimonial_json', 'is_published'] as $field) {
            $this->assertSame(1, substr_count($html, 'name="'.$field.'"'), "{$field} duplicated");
        }
        $this->assertSame(1, substr_count($html, 'action="'.route('admin.projects.store').'"'));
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
        $this->assertSame([['metric' => '3', 'label' => 'paket']], $project->results);

        $this->admin()->put(route('admin.projects.update', $project), $payload + ['subtitle' => 'Baru'])
            ->assertRedirect(route('admin.projects.index'));
        $this->assertSame('Baru', $project->fresh()->subtitle);
    }

    public function test_invalid_json_is_rejected_instead_of_silently_dropped(): void
    {
        $this->admin()->post(route('admin.projects.store'), [
            'slug' => 'bad', 'title' => 'Bad', 'results_json' => '[{oops',
        ])->assertSessionHasErrors('results_json');

        $this->assertDatabaseMissing('projects', ['slug' => 'bad']);
    }
}
