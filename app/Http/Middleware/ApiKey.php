<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class ApiKey
{
    public function handle(Request $r, Closure $next)
    {
        $key = (string) config('stok.api_key');
        if ($key === '' || ! hash_equals($key, (string) $r->header('X-API-KEY'))) {
            return response()->json(['error' => 'API key salah'], 401);
        }
        return $next($r);
    }
}
