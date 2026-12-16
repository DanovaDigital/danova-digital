<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\MediaController;
use App\Http\Middleware\AdminSessionAuth;
use App\Models\AnalyticsEvent;
use App\Models\PageView;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = ['User-Agent' => 'Mozilla/5.0'];

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function admin(): static
    {
        return $this->withSession([AdminSessionAuth::SESSION_KEY => true]);
    }

    /** A file whose content sniffs as GIF but carries a script, under any client-chosen name. */
    private function polyglot(string $name): UploadedFile
    {
        // Not UploadedFile::fake(): that guesses the MIME type from the name, which would hide the bug.
        $path = tempnam(sys_get_temp_dir(), 'upload');
        file_put_contents($path, "GIF89a\x01\x00\x01\x00\x00\x00\x00;<script>alert(document.domain)</script>");
        $this->beforeApplicationDestroyed(fn () => @unlink($path));

        return new UploadedFile($path, $name, null, null, true);
    }

    public static function dangerousNames(): array
    {
        return collect(['x.html', 'x.htm', 'x.xhtml', 'x.pht', 'x.php', 'x.HTML', 'x.svg', 'x'])
            ->mapWithKeys(fn ($name) => [$name => [$name]])
            ->all();
    }

    #[DataProvider('dangerousNames')]
    public function test_project_create_rejects_dangerous_file_names(string $name): void
    {
        $this->admin()->post(route('admin.projects.store'), [
            'slug' => 'poc', 'title' => 'PoC', 'hero_image' => $this->polyglot($name),
        ])->assertSessionHasErrors('hero_image');

        $this->assertDatabaseMissing('projects', ['slug' => 'poc']);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    #[DataProvider('dangerousNames')]
    public function test_project_update_rejects_dangerous_file_names_and_keeps_old_image(string $name): void
    {
        Storage::disk('public')->put('images/projects/old.png', 'old');
        $project = Project::create(['slug' => 'aman', 'title' => 'Aman', 'hero_image' => 'images/projects/old.png']);

        $this->admin()->put(route('admin.projects.update', $project), [
            'slug' => 'aman', 'title' => 'Aman', 'hero_image' => $this->polyglot($name),
        ])->assertSessionHasErrors('hero_image');

        $this->assertSame(['images/projects/old.png'], Storage::disk('public')->allFiles());
    }

    #[DataProvider('dangerousNames')]
    public function test_testimonial_create_rejects_dangerous_file_names(string $name): void
    {
        $this->admin()->post(route('admin.testimonials.store'), [
            'name' => 'PoC', 'quote' => 'PoC', 'avatar_image' => $this->polyglot($name),
        ])->assertSessionHasErrors('avatar_image');

        $this->assertSame(0, Testimonial::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    #[DataProvider('dangerousNames')]
    public function test_testimonial_update_rejects_dangerous_file_names_and_keeps_old_image(string $name): void
    {
        Storage::disk('public')->put('images/testimonials/old.png', 'old');
        $testimonial = Testimonial::create(['name' => 'A', 'quote' => 'B', 'avatar_image' => 'images/testimonials/old.png']);

        $this->admin()->put(route('admin.testimonials.update', $testimonial), [
            'name' => 'A', 'quote' => 'B', 'avatar_image' => $this->polyglot($name),
        ])->assertSessionHasErrors('avatar_image');

        $this->assertSame(['images/testimonials/old.png'], Storage::disk('public')->allFiles());
    }

    public function test_valid_images_are_stored_under_a_random_name(): void
    {
        $this->admin()->post(route('admin.projects.store'), [
            'slug' => 'ok', 'title' => 'OK', 'hero_image' => UploadedFile::fake()->image('nama-asli.png'),
        ])->assertSessionHasNoErrors();

        $this->admin()->post(route('admin.testimonials.store'), [
            'name' => 'OK', 'quote' => 'OK', 'avatar_image' => UploadedFile::fake()->image('nama-asli.jpg'),
        ])->assertSessionHasNoErrors();

        $hero = Project::firstWhere('slug', 'ok')->hero_image;
        $avatar = Testimonial::firstWhere('name', 'OK')->avatar_image;

        $this->assertMatchesRegularExpression('#^images/projects/[A-Za-z0-9]{40}\.png$#', $hero);
        $this->assertMatchesRegularExpression('#^images/testimonials/[A-Za-z0-9]{40}\.jpg$#', $avatar);
        Storage::disk('public')->assertExists([$hero, $avatar]);
    }

    public function test_stored_extension_follows_file_content(): void
    {
        $this->admin()->post(route('admin.projects.store'), [
            'slug' => 'gif', 'title' => 'GIF', 'hero_image' => $this->polyglot('menyamar.png'),
        ])->assertSessionHasNoErrors();

        $this->assertStringEndsWith('.gif', Project::firstWhere('slug', 'gif')->hero_image);
    }

    public function test_media_controller_rejects_non_image_files(): void
    {
        // Not routed today; guards against it being wired up later.
        $request = Request::create('/', 'POST', [], [], ['file' => $this->polyglot('x.html')]);

        $this->expectException(ValidationException::class);
        (new MediaController)->store($request);
    }

    public static function outboundRoutes(): array
    {
        return [
            'whatsapp' => ['/out/whatsapp', 'https://wa.me/'],
            'email' => ['/out/email', 'https://mail.google.com/'],
            'pricing' => ['/out/pricing', 'https://wa.me/'],
        ];
    }

    #[DataProvider('outboundRoutes')]
    public function test_outbound_recording_is_capped_but_visitors_are_still_redirected(string $path, string $target): void
    {
        for ($i = 0; $i < 45; $i++) {
            $response = $this->get($path, self::BROWSER)->assertRedirect();
            $this->assertStringStartsWith($target, $response->headers->get('Location'));
        }

        $this->assertSame(30, AnalyticsEvent::count());

        $this->travel(61)->seconds();
        $this->get($path, self::BROWSER)->assertRedirect();
        $this->assertSame(31, AnalyticsEvent::count());
    }

    public function test_outbound_cap_is_shared_across_routes_and_counted_per_ip(): void
    {
        for ($i = 0; $i < 15; $i++) {
            $this->get('/out/whatsapp', self::BROWSER);
            $this->get('/out/email', self::BROWSER);
            $this->get('/out/pricing', self::BROWSER);
        }
        $this->assertSame(30, AnalyticsEvent::count());

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])->get('/out/whatsapp', self::BROWSER);
        $this->assertSame(31, AnalyticsEvent::count());
    }

    public static function malformedUrls(): array
    {
        $urls = [];
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $key) {
            $urls["home {$key} array"] = ["/?{$key}[]=x", 200];
            $urls["whatsapp {$key} array"] = ["/out/whatsapp?{$key}[]=x", 302];
        }
        foreach (['package', 'price', 'plan_id'] as $key) {
            $urls["pricing {$key} array"] = ["/out/pricing?{$key}[]=x", 302];
        }
        foreach (['message', 'project_title', 'context', 'project_id'] as $key) {
            $urls["whatsapp {$key} array"] = ["/out/whatsapp?{$key}[]=x", 302];
        }
        $urls['whatsapp unknown project'] = ['/out/whatsapp?project_id=999999', 302];
        $urls['pricing unknown plan'] = ['/out/pricing?plan_id=999999', 302];
        $urls['email subject array'] = ['/out/email?subject[]=x&body[]=y', 302];

        return $urls;
    }

    #[DataProvider('malformedUrls')]
    public function test_malformed_query_input_does_not_cause_a_server_error(string $url, int $status): void
    {
        $this->get($url, self::BROWSER)->assertStatus($status);
    }

    public function test_unknown_foreign_ids_are_recorded_as_null(): void
    {
        $this->get('/out/pricing?project_id=999999&plan_id=999999', self::BROWSER)->assertRedirect();

        $event = AnalyticsEvent::sole();
        $this->assertNull($event->project_id);
        $this->assertNull($event->pricing_plan_id);
    }

    public function test_analytics_values_are_clipped_to_their_column_sizes(): void
    {
        $long = str_repeat('a', 900);
        $headers = ['User-Agent' => 'Mozilla/5.0 '.$long, 'Referer' => 'https://example.com/'.$long];

        $this->get("/?utm_source={$long}", $headers)->assertOk();
        $view = PageView::sole();
        $this->assertSame(100, strlen($view->utm_source));
        $this->assertSame(500, strlen($view->referrer));
        $this->assertSame(500, strlen($view->user_agent));

        $this->get("/out/pricing?context={$long}&package={$long}&price={$long}&utm_term={$long}", $headers)->assertRedirect();
        $event = AnalyticsEvent::where('event_type', 'outbound')->sole();
        $this->assertSame(100, strlen($event->context));
        $this->assertSame(255, strlen($event->package_name));
        $this->assertSame(255, strlen($event->package_price));
        $this->assertSame(100, strlen($event->utm_term));
        $this->assertSame(500, strlen($event->referrer));

        $this->postJson('/track', ['event' => 'form_submit'], $headers)->assertNoContent();
        $event = AnalyticsEvent::where('event_type', 'interaction')->sole();
        $this->assertSame(500, strlen($event->referrer));
        $this->assertSame(500, strlen($event->user_agent));
    }

    public function test_pages_and_redirects_survive_an_analytics_failure(): void
    {
        Schema::drop('analytics_events');
        Schema::drop('analytics_page_views');

        $this->get('/', self::BROWSER)->assertOk();
        $this->get('/out/whatsapp', self::BROWSER)->assertRedirect();
    }

    public static function malformedMcpArguments(): array
    {
        return [
            'message array' => ['get_whatsapp_link', ['message' => ['a']]],
            'message object' => ['get_whatsapp_link', ['message' => ['a' => 'b']]],
            'slug array' => ['get_project', ['slug' => ['a']]],
        ];
    }

    #[DataProvider('malformedMcpArguments')]
    public function test_mcp_rejects_non_string_arguments(string $tool, array $arguments): void
    {
        $this->postJson('/mcp', [
            'jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/call',
            'params' => ['name' => $tool, 'arguments' => $arguments],
        ])->assertOk()->assertJsonPath('error.code', -32602);
    }
}
