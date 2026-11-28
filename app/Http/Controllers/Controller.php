<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

abstract class Controller
{
    protected function perPage(Request $request): int
    {
        return min(50, max(1, (int) $request->integer('per_page', 15)));
    }

    protected function authorizeOwnerOrPengelola(Request $request, int $ownerUserId): void
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user === null) {
            abort(401);
        }

        if ($user->isPenghuni() && $user->id !== $ownerUserId) {
            abort(404);
        }
    }
}
