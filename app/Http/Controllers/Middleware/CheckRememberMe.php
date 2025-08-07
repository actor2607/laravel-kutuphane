<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;

class CheckRememberMe
{
    public function handle($request, Closure $next)
    {
        if (!session()->has('kullanici_id') && $request->hasCookie('remember_token')) {
            $token = $request->cookie('remember_token');
            $user = DB::table('kullanici')->where('remember_token', $token)->first();

            if ($user) {
                session(['kullanici_id' => $user->kullanici_id]);
            }
        }

        return $next($request);
    }
}
