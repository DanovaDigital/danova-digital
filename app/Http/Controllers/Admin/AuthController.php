<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\AdminSessionAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /** Failed attempts allowed per IP + username before a lockout. */
    private const MAX_ATTEMPTS = 5;

    /** Lockout length in seconds. */
    private const DECAY_SECONDS = 900;

    /** Failed attempts allowed per IP across all usernames. */
    private const MAX_IP_ATTEMPTS = 20;

    public function showLogin(Request $request)
    {
        if (AdminSessionAuth::isAuthenticated($request)) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login', [
            'isConfigured' => $this->isConfigured(),
        ]);
    }

    public function login(Request $request)
    {
        if (! $this->isConfigured()) {
            return back()->withErrors([
                'login' => 'Login admin belum disiapkan. Isi ADMIN_USER dan ADMIN_PASSWORD di file .env server.',
            ]);
        }

        $data = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:200'],
        ]);

        $key = $this->throttleKey($request, $data['username']);
        $ipKey = 'admin-login-ip:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS) || RateLimiter::tooManyAttempts($ipKey, self::MAX_IP_ATTEMPTS)) {
            $seconds = max(RateLimiter::availableIn($key), RateLimiter::availableIn($ipKey));

            return back()
                ->withErrors(['login' => 'Terlalu banyak percobaan gagal. Coba lagi dalam ' . (int) ceil($seconds / 60) . ' menit.'])
                ->withInput($request->only('username'));
        }

        $userOk = hash_equals((string) config('services.admin.username'), (string) $data['username']);
        $passOk = $this->passwordMatches((string) $data['password']);

        if (! ($userOk && $passOk)) {
            RateLimiter::hit($key, self::DECAY_SECONDS);
            RateLimiter::hit($ipKey, self::DECAY_SECONDS);
            Log::warning('Admin login failed', ['ip' => $request->ip(), 'username' => Str::limit($data['username'], 50)]);

            $left = RateLimiter::remaining($key, self::MAX_ATTEMPTS);

            return back()
                ->withErrors(['login' => 'Username atau password salah.' . ($left > 0 && $left <= 2 ? " Sisa {$left} percobaan." : '')])
                ->withInput($request->only('username'));
        }

        RateLimiter::clear($key);

        $intended = (string) $request->session()->pull(AdminSessionAuth::INTENDED_URL_KEY, '');

        // New session id on privilege change (prevents session fixation).
        $request->session()->regenerate();
        AdminSessionAuth::start($request);
        Log::info('Admin login', ['ip' => $request->ip()]);

        return redirect()->to($this->safeIntended($intended));
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'Anda sudah keluar.');
    }

    private function isConfigured(): bool
    {
        return (string) config('services.admin.username') !== '' && (string) config('services.admin.password') !== '';
    }

    /** ADMIN_PASSWORD may be a bcrypt/argon hash (recommended) or plain text (legacy). */
    private function passwordMatches(string $given): bool
    {
        $expected = (string) config('services.admin.password');

        if (Str::startsWith($expected, ['$2y$', '$2b$', '$argon2'])) {
            return Hash::check($given, $expected);
        }

        return hash_equals($expected, $given);
    }

    private function throttleKey(Request $request, string $username): string
    {
        return 'admin-login:' . Str::lower(Str::limit($username, 100, '')) . '|' . $request->ip();
    }

    /** Only redirect back into the admin area on this host. */
    private function safeIntended(string $url): string
    {
        $fallback = route('admin.dashboard');
        if ($url === '') {
            return $fallback;
        }

        $host = parse_url($url, PHP_URL_HOST);
        $path = (string) parse_url($url, PHP_URL_PATH);

        return ($host === null || $host === request()->getHost()) && Str::startsWith($path, '/admin') ? $url : $fallback;
    }
}
