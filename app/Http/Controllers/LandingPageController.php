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
        ]);
    }

    public function umkm(): View
    {
        return view('pages.umkm', $this->shared() + [
            'projects' => $this->projects()->where('segment', 'umkm')->values(),
        ]);
    }

    public function bisnis(): View
    {
        return view('pages.bisnis', $this->shared() + [
            'projects' => $this->projects()->where('segment', 'bisnis')->values(),
            'faqs' => Faq::query()->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function tentang(): View
    {
        return view('pages.tentang', $this->shared());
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
