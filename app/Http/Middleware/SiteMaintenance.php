<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Enforces the maintenance toggle in Admin > Settings. Admins keep full access,
 * and login/logout and the M-Pesa callback stay reachable so admins can sign in
 * and payments still settle.
 */
class SiteMaintenance
{
    protected array $except = [
        'login', 'logout', 'admin', 'admin/*', 'api/mpesa/callback', 'up',
        'broadcasting/auth', 'forgot-password', 'reset-password/*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (Setting::get('maintenance_mode', '0') !== '1'
            || $request->user()?->isAdmin()
            || $request->is(...$this->except)) {
            return $next($request);
        }

        return response()->view('errors.503', [], 503);
    }
}
