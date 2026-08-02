<?php

namespace App\Providers;

use App\Contracts\BaseballApiInterface;
use App\Services\BaseballApi\BaseballApiClient;
use App\Services\BaseballApi\FakeBaseballApiClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(BaseballApiInterface::class, function (): BaseballApiInterface {
            return config('baseball-api.driver') === 'fake'
                ? new FakeBaseballApiClient
                : new BaseballApiClient;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
