<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class apoteker
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        date_default_timezone_set('Asia/Jakarta'); // Ganti dengan zona waktu yang sesuai
        if(Auth::user()->level == 'apoteker'){
            return $next($request);
        }
            Auth::logout();
            return redirect('/login')->with('status', 'Maaf akun anda tidak terdaftar! Silahkan hubungi admin!');
        
    }
}
