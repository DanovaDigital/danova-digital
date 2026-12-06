<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\SiteSetting;

class WorkController extends Controller
{
    public function show(string $slug)
    {
        $project = Project::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $others = Project::query()
            ->where('is_published', true)
            ->whereKeyNot($project->id)
            ->orderBy('sort_order')->orderBy('id')
            ->take(3)
            ->get();

        return view('work-detail', [
            'project' => $project,
            'others' => $others,
            'settings' => SiteSetting::query()->get()->keyBy('key'),
        ]);
    }
}
