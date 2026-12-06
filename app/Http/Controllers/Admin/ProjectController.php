<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.projects.index', ['projects' => $projects]);
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Project::create($this->payload($data, $this->storeHeroImage($request)));

        return redirect()->route('admin.projects.index');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', ['project' => $project]);
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate($this->rules($project));

        $heroImage = $project->hero_image;
        if ($request->hasFile('hero_image')) {
            $this->deleteHeroImage($project);
            $heroImage = $this->storeHeroImage($request);
        }

        $project->update($this->payload($data, $heroImage));

        return redirect()->route('admin.projects.index');
    }

    public function destroy(Project $project)
    {
        $this->deleteHeroImage($project);

        $project->delete();

        return redirect()->route('admin.projects.index');
    }

    private function rules(?Project $project = null): array
    {
        return [
            'sort_order' => ['nullable', 'integer'],
            'is_published' => ['nullable', 'boolean'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('projects', 'slug')->ignore($project?->id)],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'client' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'segment' => ['nullable', Rule::in(['umkm', 'bisnis'])],
            'live_url' => ['nullable', 'url', 'max:255'],
            'year' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:255'],
            'hero_image' => ['nullable', 'file', 'image', 'max:10240'],
            'hero_image_url' => ['nullable', 'string'],
            'challenge' => ['nullable', 'string'],
            'solution' => ['nullable', 'string'],
            'results_text' => ['nullable', 'string', 'max:2000'],
            'features_text' => ['nullable', 'string', 'max:3000'],
            'testimonial_text' => ['nullable', 'string', 'max:1000'],
            'testimonial_author' => ['nullable', 'string', 'max:120'],
            'testimonial_role' => ['nullable', 'string', 'max:160'],
            'results_json' => ['nullable', 'json'],
            'features_json' => ['nullable', 'json'],
            'testimonial_json' => ['nullable', 'json'],
        ];
    }

    private function payload(array $data, ?string $heroImage): array
    {
        return [
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_published' => (bool) ($data['is_published'] ?? false),
            'slug' => $data['slug'],
            'hero_image' => $heroImage,
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'client' => $data['client'] ?? null,
            'industry' => $data['industry'] ?? null,
            'segment' => $data['segment'] ?? null,
            'live_url' => $data['live_url'] ?? null,
            'year' => $data['year'] ?? null,
            'duration' => $data['duration'] ?? null,
            'hero_image_url' => $data['hero_image_url'] ?? null,
            'challenge' => $data['challenge'] ?? null,
            'solution' => $data['solution'] ?? null,
            'results' => array_key_exists('results_text', $data)
                ? $this->parseResults($data['results_text'])
                : $this->decodeJsonOrNull($data['results_json'] ?? null),
            'features' => array_key_exists('features_text', $data)
                ? $this->parseLines($data['features_text'])
                : $this->decodeJsonOrNull($data['features_json'] ?? null),
            'testimonial' => array_key_exists('testimonial_text', $data)
                ? $this->parseTestimonial($data)
                : $this->decodeJsonOrNull($data['testimonial_json'] ?? null),
        ];
    }

    private function storeHeroImage(Request $request): ?string
    {
        if (! $request->hasFile('hero_image')) {
            return null;
        }

        $file = $request->file('hero_image');

        return $file->storeAs('images/projects', time() . '_' . $file->getClientOriginalName(), 'public');
    }

    private function deleteHeroImage(Project $project): void
    {
        if ($project->hero_image && Storage::disk('public')->exists($project->hero_image)) {
            Storage::disk('public')->delete($project->hero_image);
        }
    }

    private function decodeJsonOrNull(?string $json): mixed
    {
        $json = trim((string) $json);
        if ($json === '') {
            return null;
        }

        $decoded = json_decode($json, true);

        return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
    }

    /** "angka | keterangan" per line. */
    private function parseResults(?string $text): ?array
    {
        $rows = [];
        foreach ($this->parseLines($text) ?? [] as $line) {
            [$metric, $label] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            $rows[] = $label === '' ? ['metric' => '', 'label' => $metric] : ['metric' => $metric, 'label' => $label];
        }

        return $rows ?: null;
    }

    private function parseLines(?string $text): ?array
    {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text) ?: [])));

        return $lines ?: null;
    }

    private function parseTestimonial(array $data): ?array
    {
        $text = trim((string) ($data['testimonial_text'] ?? ''));
        if ($text === '') {
            return null;
        }

        return [
            'text' => $text,
            'author' => trim((string) ($data['testimonial_author'] ?? '')) ?: null,
            'role' => trim((string) ($data['testimonial_role'] ?? '')) ?: null,
        ];
    }
}
