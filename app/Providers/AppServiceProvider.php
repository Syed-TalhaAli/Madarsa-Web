<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['home', 'admissions.*', 'donate', 'layouts.public', 'dashboard', 'layouts.admin'], function ($view) {
    $lang = request()->query('lang', session('lang', 'en'));
    if (in_array($lang, ['en', 'ur'], true)) {
        session(['lang' => $lang]);
    }

    $view->with('isUrdu', session('lang', 'en') === 'ur');
});
    }
}