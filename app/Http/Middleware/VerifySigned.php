<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class VerifySigned
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->hasValidSignature()) {
            abort(403, 'This link is expired.');
        }

        return $next($request);
    }
}
