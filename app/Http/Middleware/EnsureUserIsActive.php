<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->is_active) {
            // Cabut token aktif jika user dinonaktifkan di tengah sesi
            $user->currentAccessToken()?->delete();

            return response()->json([
                'message' => 'Akun Anda telah dinonaktifkan oleh Super Admin.',
            ], 403);
        }

        return $next($request);
    }
}