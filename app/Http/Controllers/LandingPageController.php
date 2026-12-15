<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class LandingPageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', $this->shared() + [
            'projects' => $this->projects()->take(6),
            'testimonials' => $this->testimonials(),
            'faqs' => Faq::query()->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function tentang(): View
    {
        return view('pages.tentang', $this->shared());
    }

    public function syarat(): View
    {
        return view('pages.syarat', $this->shared());
    }

    private function shared(): array
    {
        return ['settings' => SiteSetting::query()->get()->keyBy('key')];
    }

    private function projects()
    {
        return Project::query()->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get();
    }

    private function testimonials()
    {
        return Testimonial::query()
            ->where('is_published', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}
