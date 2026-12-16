<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsEvent;
use App\Models\Visitor;
use App\Support\AnalyticsInput;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/**
 * Records small client-side interaction events (form submit, portfolio click, WhatsApp click)
 * so landing page changes can be measured from the admin dashboard.
 */
class TrackController extends Controller
{
    private const EVENTS = ['whatsapp_click', 'form_submit', 'portfolio_click'];

    public function store(Request $request): Response
    {
        $data = $request->validate([
            'event' => ['required', 'string', 'in:' . implode(',', self::EVENTS)],
            'context' => ['nullable', 'string', 'max:60'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
        ]);

        if (preg_match('/bot|crawler|spider|crawling/i', (string) $request->userAgent())) {
            return response()->noContent();
        }

        $token = $request->cookie('visitor_id');
        if (!$token) {
            $token = Str::uuid()->toString();
            cookie()->queue('visitor_id', $token, 60 * 24 * 365);
        }
        $visitor = Visitor::findOrCreateByToken($token);

        $referer = $request->header('referer');

        AnalyticsEvent::create([
            'occurred_at' => now(),
            'visitor_id' => $visitor->id,
            'visitor_token' => $token,
            'session_id_hash' => $request->session()->getId() ? hash('sha256', $request->session()->getId()) : null,
            'event_type' => 'interaction',
            'event_name' => $data['event'],
            'context' => $data['context'] ?? null,
            'project_id' => $data['project_id'] ?? null,
            'referrer' => AnalyticsInput::text($referer, 500),
            'referrer_domain' => AnalyticsInput::text($referer ? parse_url($referer, PHP_URL_HOST) : null, 255),
            'ip_hash' => $request->ip() ? hash('sha256', $request->ip() . config('app.key')) : null,
            'user_agent' => AnalyticsInput::text($request->userAgent(), 500),
        ]);

        return response()->noContent();
    }
}
