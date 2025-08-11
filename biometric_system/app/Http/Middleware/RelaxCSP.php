<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RelaxCSP
{
    public function handle(Request $request, Closure $next): Response
{
    $response = $next($request);

    // if ($request->is('test-fingerprint') || $request->is('test-dp.html')) {
    //     $response->headers->set(
    //         'Content-Security-Policy',
    //         "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; connect-src *;"
    //     );
    // }

    // // Debug header
    // $response->headers->set(
    //     'X-Debug-Middleware',
    //     'RelaxCSP loaded'
    // );

    return $response;
}

}
