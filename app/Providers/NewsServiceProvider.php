<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domains\News\Contracts\ProviderFactory;
use App\Domains\News\Services\NewsSyncService;
use App\Domains\News\Services\NewsUpsert;
use App\Domains\News\Services\ProviderFactoryRegister;

class NewsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ProviderFactory::class, fn() => new ProviderFactoryRegister());
        $this->app->singleton(NewsUpsert::class, fn($app) => new NewsUpsert());
        $this->app->singleton(NewsSyncService::class, fn($app) => new NewsSyncService(
            $app->make(ProviderFactory::class),
            $app->make(NewsUpsert::class),
        ));
    }
}
