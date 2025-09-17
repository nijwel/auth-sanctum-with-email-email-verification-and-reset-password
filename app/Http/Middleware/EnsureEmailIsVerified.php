<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsVerified {
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle( Request $request, Closure $next ): Response {
        if ( Auth::check() && Auth::user()->hasVerifiedEmail() ) {
            return $next( $request );
        }
        // If not verified, redirect or return a response
        return error_response( 'Your email address is not verified.', [], 403 );
    }
}