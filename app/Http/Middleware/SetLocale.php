<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** The website is English only. */
class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        app()->setLocale('en');
        return $next($request);
    }
}