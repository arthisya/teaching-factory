<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthCheck
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            // Redirect ke route login yang ada
            return redirect()->route('auth')->with('error', 'Silakan login dulu!');
        }

        return $next($request);
    }

}
