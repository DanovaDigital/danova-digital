<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    private const WEBSITE_KEYS = [
        'contact.whatsapp',
        'contact.whatsapp_prefill',
        'contact.email',
        'contact.hours',
        'contact.city',
        'contact.address',
        'social.instagram',
        'social.facebook',
        'social.linkedin',
        'social.tiktok',
        'social.youtube',
        'team.members',
        'tracking.ga4_id',
        'tracking.meta_pixel_id',
    ];

    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => SiteSetting::query()->whereIn('key', self::WEBSITE_KEYS)->pluck('value', 'key'),
        ]);
    }

    public function bulkUpdate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'settings' => [
                'bail',
                'required',
                'array',
                function (string $attribute, array $value, \Closure $fail): void {
                    if (array_diff(array_keys($value), self::WEBSITE_KEYS)) {
                        $fail('Ada pengaturan yang tidak dipakai website.');
                    }
                },
            ],
            'settings.*' => ['nullable', 'string', 'max:1500'],
            'settings.contact\.email' => ['nullable', 'email'],
            'settings.social\.instagram' => ['nullable', 'url:https'],
            'settings.social\.facebook' => ['nullable', 'url:https'],
            'settings.social\.linkedin' => ['nullable', 'url:https'],
            'settings.social\.tiktok' => ['nullable', 'url:https'],
            'settings.social\.youtube' => ['nullable', 'url:https'],
        ]);

        $rows = [];
        foreach ($data['settings'] as $key => $value) {
            if ($key === 'contact.whatsapp') {
                $value = SiteSetting::normalizeWhatsappNumber($value) ?: null;
            }

            $rows[] = [
                'key' => $key,
                'value' => $value,
                'type' => 'text',
                'group' => explode('.', $key, 2)[0],
            ];
        }

        SiteSetting::query()->upsert($rows, ['key'], ['value', 'type', 'group']);

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan website disimpan.');
    }
}
