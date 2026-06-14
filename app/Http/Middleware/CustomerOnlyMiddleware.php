<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerOnlyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !($user instanceof \App\Models\Customer)) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Please verify your WhatsApp number to continue.',
            ], 403);
        }

        return $next($request);
    }
}
