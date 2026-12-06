<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminSessionAuth
{
    public const SESSION_KEY = 'admin_authed';
    public const INTENDED_URL_KEY = 'admin.intended_url';
    private const LAST_SEEN_KEY = 'admin.last_seen';
    private const STARTED_KEY = 'admin.started_at';
    private const AGENT_KEY = 'admin.agent';

    /** Log out after this many minutes without activity. */
    private const IDLE_MINUTES = 60;

    /** Log out after this many hours regardless of activity. */
    private const MAX_HOURS = 12;

    public static function start(Request $request): void
    {
        $request->session()->put([
            self::SESSION_KEY => true,
            self::STARTED_KEY => time(),
            self::LAST_SEEN_KEY => time(),
            self::AGENT_KEY => self::agentHash($request),
        ]);
    }

    public static function isAuthenticated(Request $request): bool
    {
        return $request->session()->get(self::SESSION_KEY) === true;
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! self::isAuthenticated($request)) {
            if ($request->isMethod('GET')) {
                $request->session()->put(self::INTENDED_URL_KEY, $request->fullUrl());
            }

            return redirect()->route('admin.login');
        }

        $session = $request->session();
        $now = time();
        $lastSeen = (int) $session->get(self::LAST_SEEN_KEY, $now);
        $started = (int) $session->get(self::STARTED_KEY, $now);
        $agent = $session->get(self::AGENT_KEY);

        $expired = ($now - $lastSeen) > self::IDLE_MINUTES * 60 || ($now - $started) > self::MAX_HOURS * 3600;
        $hijacked = $agent !== null && ! hash_equals($agent, self::agentHash($request));

        if ($expired || $hijacked) {
            $session->invalidate();
            $session->regenerateToken();

            return redirect()->route('admin.login')->withErrors([
                'login' => $expired ? 'Sesi berakhir karena tidak aktif. Silakan masuk lagi.' : 'Sesi tidak valid. Silakan masuk lagi.',
            ]);
        }

        $session->put([
            self::LAST_SEEN_KEY => $now,
            self::STARTED_KEY => $started,
            self::AGENT_KEY => $agent ?? self::agentHash($request),
        ]);

        return $next($request);
    }

    private static function agentHash(Request $request): string
    {
        return hash('sha256', (string) $request->userAgent());
    }
}
