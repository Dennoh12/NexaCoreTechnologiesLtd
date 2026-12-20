<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Drops spam-bot submissions of public forms. Pairs with <x-honeypot />, a hidden
 * field real visitors never see or fill in.
 */
class Honeypot
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->filled('website_url')) {
            // Pretend it worked so bots don't adapt
            return back()->with('success', 'Thank you! Your submission has been received.');
        }

        return $next($request);
    }
}
