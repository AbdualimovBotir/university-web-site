<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Sessiondan tilni o‘qish
        $locale = Session::get('locale', config('app.locale'));
        App::setLocale($locale);

        // 🟢 Debug maqsadida log yozish (sinov uchun)
        \Log::info('Til tanlandi: ' . $locale);
    }
}
