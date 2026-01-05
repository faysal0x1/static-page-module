<?php

namespace App\Modules\StaticPage\Providers;

use App\Modules\StaticPage\Repositories\StaticPageRepository;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class StaticPageModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(StaticPageRepository::class, function ($app) {
            return new StaticPageRepository(new \App\Modules\StaticPage\Models\StaticPage());
        });
        $this->app->alias(StaticPageRepository::class, 'modules.static-page.repository');
    }

    public function boot(): void
    {
        $enabled = (bool) (Config::get('modules.static-page.enabled', true));
        if (! $enabled) {
            return;
        }

        // Routes are loaded from routes/admin_new.php
        // $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Publish JSX views
        $this->publishes([
            __DIR__ . '/../resources/js/pages/staticpage' => resource_path('js/pages/staticpage'),
        ], 'static-page-views');
    }
}

