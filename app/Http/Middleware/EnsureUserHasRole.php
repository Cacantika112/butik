<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request and check if user has required role(s).
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if (! in_array($request->user()->role, $roles)) {
            return redirect()->route('products.index')
                ->with('error', 'Akses ditolak! Tindakan ini membutuhkan hak akses: ' . strtoupper(implode(', ', $roles)) . '. Anda saat ini masuk sebagai ' . strtoupper($request->user()->role) . '.');
        }

        return $next($request);
    }
}
