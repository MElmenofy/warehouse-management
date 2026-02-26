<?php

namespace App\Providers;

use App\Models\Languages;
use App\Models\Notification;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Paginator::useBootstrap(); // for Bootstrap 4

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
//        $this->app->afterResolving(EncryptCookies::class, function ($middleware) {
//            $middleware->disableFor('my_lang');
//        });

        View::composer('*', function($view){
            //** Language Dir **//
            $getLangDir = Languages::getCurrentLangDir();
            $notifications = Notification::where('type', 'admin')->where('is_read', false)
                ->orderBy('id', 'desc')
                ->get();
//            View::share('langDir', $getLangDir);
            $view->with('langDir', $getLangDir)
                ->with('notifications', $notifications);
            //** Language Dir **//

        });
    }
}
