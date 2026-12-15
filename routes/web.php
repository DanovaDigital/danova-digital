<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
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
// Halaman UMKM & Bisnis digabung ke beranda; alamat lama tetap diarahkan agar link dan iklan lama tidak putus.
Route::permanentRedirect('/umkm', '/');
Route::permanentRedirect('/bisnis', '/');
Route::get('/tentang', [LandingPageController::class, 'tentang'])->name('tentang');
Route::get('/syarat', [LandingPageController::class, 'syarat'])->name('syarat');
Route::redirect('/kontak', '/tentang#kontak', 301)->name('kontak');
// English aliases so agents and crawlers that look for /contact and /terms land on the right pages.
Route::redirect('/contact', '/tentang#kontak', 301);
Route::redirect('/terms', '/syarat', 301);
Route::post('/track', [TrackController::class, 'store'])->middleware('throttle:60,1')->name('track');
Route::post('/brief', [LeadController::class, 'store'])->middleware('throttle:12,1')->name('brief.store');

Route::get('/work/{slug}', [WorkController::class, 'show'])->name('work.detail');

Route::get('/sitemap.xml', function () {
    $baseUrl = rtrim(config('app.url'), '/');
    $now = now()->toAtomString();

    $urls = [];
    foreach (['/' => '1.0', '/tentang' => '0.6', '/syarat' => '0.3'] as $path => $priority) {
        $urls[] = [
            'loc' => $baseUrl . $path,
            'lastmod' => $now,
            'changefreq' => 'weekly',
            'priority' => $priority,
        ];
    }

    foreach (Project::query()->where('is_published', true)->select(['slug', 'updated_at'])->orderBy('id')->get() as $project) {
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

// Agent-facing: llms.txt, MCP server card and a small read-only MCP endpoint.
Route::get('/llms.txt', [AgentController::class, 'llms'])->name('llms');
Route::get('/.well-known/mcp/server-card.json', [AgentController::class, 'serverCard'])->name('mcp.card');
Route::post('/mcp', [AgentController::class, 'mcp'])->middleware('throttle:60,1')->name('mcp');
Route::get('/mcp', fn () => response('', 405, ['Allow' => 'POST']));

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

            Route::resource('projects', ProjectController::class)->except(['show']);
            Route::get('/projects/{project}', [WorkController::class, 'preview'])->name('projects.show');
            Route::resource('testimonials', TestimonialController::class)->except(['show']);
            Route::resource('faqs', FaqController::class)->except(['show']);
            Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
            Route::post('/settings/bulk-update', [SiteSettingController::class, 'bulkUpdate'])->name('settings.bulk-update');
        });
    });
