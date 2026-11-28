<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    private const ALLOWED_ROUTES = [
        'api.v1.me',
        'api.v1.me.password',
        'api.v1.logout',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && $user->must_change_password) {
            $routeName = (string) $request->route()?->getName();

            if (! in_array($routeName, self::ALLOWED_ROUTES, true)) {
                return ApiResponse::error(
                    'Anda wajib mengganti password awal terlebih dahulu.',
                    'PASSWORD_CHANGE_REQUIRED',
                    403,
                );
            }
        }

        return $next($request);
    }
}
