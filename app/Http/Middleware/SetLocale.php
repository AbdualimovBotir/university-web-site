<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Session ichidagi 'locale' qiymatini olamiz,
        // agar mavjud bo‘lmasa, default (config/app.php'dagi) tilni ishlatamiz
        $locale = Session::get('locale', config('app.locale'));

        // Laravelga hozirgi tilni o‘rnatamiz
        App::setLocale($locale);

        // So‘rovni davom ettiramiz
        return $next($request);
    }
}
