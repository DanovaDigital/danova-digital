<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PricingPlanController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\OutboundController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\WorkController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingPageController::class, 'home'])->name('landing');
Route::get('/umkm', [LandingPageController::class, 'umkm'])->name('umkm');
Route::get('/bisnis', [LandingPageController::class, 'bisnis'])->name('bisnis');
Route::get('/tentang', [LandingPageController::class, 'tentang'])->name('tentang');
Route::post('/track', [TrackController::class, 'store'])->middleware('throttle:60,1')->name('track');
Route::post('/brief', [LeadController::class, 'store'])->middleware('throttle:12,1')->name('brief.store');

Route::get('/work/{slug}', [WorkController::class, 'show'])->name('work.detail');

Route::get('/sitemap.xml', function () {
    $baseUrl = rtrim(config('app.url'), '/');
    $now = now()->toAtomString();

    $urls = [];
    foreach (['/' => '1.0', '/umkm' => '0.9', '/bisnis' => '0.9', '/tentang' => '0.6'] as $path => $priority) {
        $urls[] = [
            'loc' => $baseUrl . $path,
            'lastmod' => $now,
            'changefreq' => 'weekly',
            'priority' => $priority,
        ];
    }

    foreach (Project::query()->select(['slug', 'updated_at'])->orderBy('id')->get() as $project) {
        $urls[] = [
            'loc' => $baseUrl . route('work.detail', ['slug' => $project->slug], false),
            'lastmod' => optional($project->updated_at)->toAtomString() ?: $now,
            'changefreq' => 'monthly',
            'priority' => '0.7',
        ];
    }

    $xml = view('sitemap', ['urls' => $urls])->render();

    return response($xml, 200)
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::get('/out/whatsapp', [OutboundController::class, 'whatsapp'])->name('out.whatsapp');
Route::get('/out/email', [OutboundController::class, 'email'])->name('out.email');
Route::get('/out/pricing', [OutboundController::class, 'pricing'])->name('out.pricing');

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');

        Route::middleware('admin.auth')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads.index');
            Route::get('/leads/export', [AdminLeadController::class, 'export'])->name('leads.export');
            Route::patch('/leads/{lead}', [AdminLeadController::class, 'update'])->name('leads.update');

            Route::resource('documents', DocumentController::class)->except(['show']);
            Route::get('/documents/{document}/preview', [DocumentController::class, 'preview'])->name('documents.preview');
            Route::get('/documents/{document}/pdf', [DocumentController::class, 'pdf'])->name('documents.pdf');
            Route::post('/documents/{document}/convert', [DocumentController::class, 'convert'])->name('documents.convert');

            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

            Route::resource('pricing-plans', PricingPlanController::class);
            Route::resource('projects', ProjectController::class);
            Route::resource('testimonials', TestimonialController::class);
            Route::resource('faqs', FaqController::class);
            Route::resource('settings', SiteSettingController::class)->except(['show']);
            Route::post('/settings/bulk-update', [SiteSettingController::class, 'bulkUpdate'])->name('settings.bulk-update');
            Route::resource('media', MediaController::class)->except(['show']);
        });
    });
