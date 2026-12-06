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
        return view('pages.home', $this->shared() + ['projects' => $this->projects()->take(3)]);
    }

    public function umkm(): View
    {
        return view('pages.umkm', $this->shared() + [
            'testimonials' => $this->testimonials(),
            'projects' => $this->projects()->filter(fn (Project $p) => str_contains(mb_strtolower((string) $p->industry), 'umkm'))->values(),
        ]);
    }

    public function bisnis(): View
    {
        return view('pages.bisnis', $this->shared() + [
            'testimonials' => $this->testimonials(),
            'projects' => $this->projects(),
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
