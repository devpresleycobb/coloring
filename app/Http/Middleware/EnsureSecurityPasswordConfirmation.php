<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Http\Request;
use Laravel\Fortify\Features;
use Symfony\Component\HttpFoundation\Response;

class EnsureSecurityPasswordConfirmation
{
    public function __construct(
        protected RequirePassword $requirePassword,
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            ! Features::canManageTwoFactorAuthentication()
            || ! Features::optionEnabled(
                Features::twoFactorAuthentication(),
                'confirmPassword',
            )
        ) {
            return $next($request);
        }

        return $this->requirePassword->handle($request, $next);
    }
}
