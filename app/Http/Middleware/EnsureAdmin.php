<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== Role::Admin->value) {
            abort(403, 'Akun Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
