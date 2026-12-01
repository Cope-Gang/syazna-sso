<?php

namespace App\Providers;

use App\Models\User;
use App\Oidc\Views\LoginPage;
use Bambamboole\LaravelOidc\Server\Authentication\Pipeline\LoginApi;
use Bambamboole\LaravelOidc\Server\Authentication\Pipeline\LoginEvent;
use Bambamboole\LaravelOidc\Server\Authentication\Pipeline\PostLoginPipeline;
use Bambamboole\LaravelOidc\Server\Authentication\Views\LoginView;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LoginView::class, LoginPage::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        app(PostLoginPipeline::class)->register(function (LoginEvent $event, LoginApi $api): void {
            if (! $event->user instanceof User || ! $event->user->isActive()) {
                $api->deny('inactive_account');

                return;
            }

            if ($event->user->requiresCentralMfa()) {
                $api->requireMfa();
            }
        });
    }
}
