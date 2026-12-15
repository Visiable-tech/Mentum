<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Support\WebsiteGlobal;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer([
            'site.common.header',
            'site.common.footer',
            'site.common.msat_header',
            'site.common.msat_footer',
        ], function ($view) {
            $view->with('globalSite', WebsiteGlobal::settings());
        });
    }
}