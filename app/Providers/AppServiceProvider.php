<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // تنظیمات سایت (فوتر، نام کافه، ...) در ویوهای منو به‌صورت $s در دسترس است
        View::composer(['layouts.menu', 'partials.header', 'partials.footer'], function ($view) {
            $view->with('s', Setting::allCached());
        });
    }
}
