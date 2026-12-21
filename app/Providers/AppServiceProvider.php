<?php

namespace App\Providers;

use Awais69735\Recommendation\Engines\ItemBasedEngine;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // مكتبة التوصيات ناسية تعمل import لـ ItemBasedEngine فبتدور عليه بمكان غلط
        // هون بنوجّهها للكلاس الصحيح (بدون ما نعدل على vendor)
        $this->app->bind('Awais69735\Recommendation\Providers\ItemBasedEngine', ItemBasedEngine::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
