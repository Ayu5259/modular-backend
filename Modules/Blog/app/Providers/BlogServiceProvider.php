<?php

namespace Modules\Blog\Providers;

use Illuminate\Support\ServiceProvider;

class BlogServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Routes
        $this->loadRoutesFrom(module_path('Blog', 'routes/web.php'));
        $this->loadRoutesFrom(module_path('Blog', 'routes/api.php'));

        // Views
        $this->loadViewsFrom(module_path('Blog', 'resources/views'), 'blog');

        // Lang
        $this->loadTranslationsFrom(module_path('Blog', 'resources/lang'), 'blog');

        // Migrations 
        $this->loadMigrationsFrom(module_path('Blog', 'database/migrations'));
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Route service provider مخصوص همین ماژول
        $this->app->register(RouteServiceProvider::class);
    }
}
