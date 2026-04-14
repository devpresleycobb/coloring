<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCurrentSettingsUser
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $settingsUser = $request->route('user');

        if (
            ! $settingsUser instanceof User
            || ! $request->user()
            || ! $request->user()->is($settingsUser)
        ) {
            abort(404);
        }

        return $next($request);
    }
}
