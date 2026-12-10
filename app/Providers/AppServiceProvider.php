<?php

namespace App\Providers;

use App\Notifications\BudgetInsightAvailable;
use App\Notifications\InsightProvider;
use App\Notifications\RuleBasedInsightProvider;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\URL;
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
        // Shared hosts terminate TLS in a proxy, so requests reach PHP as
        // plain HTTP and generated URLs would drop back to http://. Trust the
        // configured https APP_URL instead of spoofable proxy headers.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('components.layouts.app', function (ViewContract $view): void {
            $user = auth()->user();

            if ($user === null) {
                $view->with([
                    'unreadNotifications' => collect(),
                    'unreadNotificationsCount' => 0,
                    'notificationToast' => null,
                ]);

                return;
            }

            $setting = $user->setting();
            $seenAt = $setting->notifications_seen_at;
            $notificationToast = null;

            if ($seenAt === null) {
                $setting->update(['notifications_seen_at' => now()]);
            } else {
                $newInsights = $user->notifications()
                    ->where('type', BudgetInsightAvailable::class)
                    ->where('created_at', '>', $seenAt)
                    ->count();

                if ($newInsights > 0) {
                    $setting->update(['notifications_seen_at' => now()]);

                    if (! request()->routeIs('notifications.index')) {
                        $notificationToast = $newInsights === 1
                            ? '1 new budget insight is ready.'
                            : "{$newInsights} new budget insights are ready.";
                    }
                }
            }

            $view->with([
                'unreadNotifications' => $user->unreadNotifications()->limit(5)->get(),
                'unreadNotificationsCount' => $user->unreadNotifications()->count(),
                'notificationToast' => $notificationToast,
            ]);
        });
    }
}
