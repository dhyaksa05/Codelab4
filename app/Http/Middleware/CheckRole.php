<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Pakai: ->middleware('role:admin') atau ->middleware('role:admin,user')
     * Parameter ...$roles menampung semua role yang diizinkan.
     *
     * Middleware ini harus dijalankan SETELAH auth:api, karena user
     * harus dikenali dulu sebelum role-nya bisa diperiksa.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth('api')->user();

        if (!$user || !in_array($user->role, $roles, true)) {
            return response()->json([
                'message' => 'Forbidden',
            ], 403);
        }

        return $next($request);
    }
}
