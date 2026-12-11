<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * When the site is shared through a public tunnel link (cloudflared / ngrok / localtunnel), visitors can only see the PUBLIC
 * website. Login, the admin panel and account pages answer 404 on those addresses. The owner uses http://localhost:8000/admin.
 */
class PublicTunnelGuard
{
    private const TUNNEL_HOSTS = ['.trycloudflare.com', '.ngrok-free.app', '.ngrok.io', '.ngrok.app', '.loca.lt'];
    private const PRIVATE_PATHS = ['admin', 'admin/*', 'login', 'register', 'forgot-password', 'reset-password', 'reset-password/*', 'confirm-password',
        'verify-email', 'verify-email/*', 'email/*', 'profile', 'dashboard', 'logout', 'password'];

    public function handle(Request $request, Closure $next)
    {
        $host = strtolower($request->getHost());
        foreach (self::TUNNEL_HOSTS as $suffix) {
            if (str_ends_with($host, $suffix) && $request->is(...self::PRIVATE_PATHS)) abort(404);
        }
        return $next($request);
    }
}
