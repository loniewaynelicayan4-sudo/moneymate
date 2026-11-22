<?php

namespace App\Providers;

use App\Notifications\InsightProvider;
use App\Notifications\RuleBasedInsightProvider;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(InsightProvider::class, RuleBasedInsightProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('components.layouts.app', function (ViewContract $view): void {
            $user = auth()->user();

            if ($user === null) {
                $view->with([
                    'unreadNotifications' => collect(),
                    'unreadNotificationsCount' => 0,
                ]);

                return;
            }

            $view->with([
                'unreadNotifications' => $user->unreadNotifications()->limit(5)->get(),
                'unreadNotificationsCount' => $user->unreadNotifications()->count(),
            ]);
        });
    }
}
