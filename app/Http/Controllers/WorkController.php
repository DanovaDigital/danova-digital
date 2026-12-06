<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class WorkController extends Controller
{
    public function show(string $slug): View
    {
        $project = Project::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return $this->detail($project);
    }

    public function preview(Project $project): View
    {
        return $this->detail($project, preview: true);
    }

    private function detail(Project $project, bool $preview = false): View
    {
        $others = Project::query()
            ->where('is_published', true)
            ->whereKeyNot($project->id)
            ->orderBy('sort_order')->orderBy('id')
            ->take(3)
            ->get();

        return view('work-detail', [
            'project' => $project,
            'preview' => $preview,
            'others' => $others,
            'settings' => SiteSetting::query()->get()->keyBy('key'),
        ]);
    }
}
