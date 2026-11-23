<?php

namespace Azuriom\Plugin\TktTwitchLive\Providers;

use Azuriom\Extensions\Plugin\BasePluginServiceProvider;
use Azuriom\Models\ActionLog;
use Azuriom\Models\Permission;
use Azuriom\Plugin\TktTwitchLive\Commands\RefreshLiveCommand;
use Azuriom\Plugin\TktTwitchLive\Middleware\InjectLiveBadge;
use Azuriom\Plugin\TktTwitchLive\Models\Streamer;
use Azuriom\Plugin\TktTwitchLive\Twitch\LiveStreams;
use Azuriom\Plugin\TktTwitchLive\View\ProfileCardComposer;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\View;

class TktTwitchLiveServiceProvider extends BasePluginServiceProvider
{
    /**
     * The plugin's global HTTP middleware stack.
     */
    protected array $middleware = [
        InjectLiveBadge::class,
    ];

    /**
     * Register any plugin services.
     */
    public function register(): void
    {
        $this->registerMiddleware();

        $this->app->singleton(LiveStreams::class);
    }

    /**
     * Bootstrap any plugin services.
     */
    public function boot(): void
    {
        $this->loadViews();

        $this->loadTranslations();

        $this->loadMigrations();

        $this->registerRouteDescriptions();

        $this->registerAdminNavigation();

        Permission::registerPermissions([
            'tkt-twitch-live.admin' => 'tkt-twitch-live::admin.permission',
        ]);

        ActionLog::registerLogModels([
            Streamer::class,
        ], 'tkt-twitch-live::admin.logs');

        ActionLog::registerLogs('tkt-twitch-live.settings.updated', [
            'icon' => 'twitch',
            'color' => 'info',
            'message' => 'tkt-twitch-live::admin.logs.settings',
        ]);

        View::composer('profile.index', ProfileCardComposer::class);

        $this->registerSchedule();

        $this->commands(RefreshLiveCommand::class);
    }

    /**
     * Define the plugin's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // The command only calls Twitch when the cached state has expired.
        $schedule->command('tkt-twitch-live:refresh')
            ->everyMinute()
            ->withoutOverlapping()
            ->runInBackground();
    }

    /**
     * Returns the routes that should be able to be added to the navbar.
     *
     * @return array<string, string>
     */
    protected function routeDescriptions(): array
    {
        return [
            'tkt-twitch-live.index' => trans('tkt-twitch-live::messages.title'),
        ];
    }

    /**
     * Return the admin navigations routes to register in the dashboard.
     *
     * @return array<string, array<string, string>>
     */
    protected function adminNavigation(): array
    {
        return [
            'tkt-twitch-live' => [
                'name' => trans('tkt-twitch-live::admin.nav.title'),
                'type' => 'dropdown',
                'icon' => 'bi bi-twitch',
                'route' => 'tkt-twitch-live.admin.*',
                'permission' => 'tkt-twitch-live.admin',
                'items' => [
                    'tkt-twitch-live.admin.streamers.index' => trans('tkt-twitch-live::admin.nav.streamers'),
                    'tkt-twitch-live.admin.settings' => trans('tkt-twitch-live::admin.nav.settings'),
                ],
            ],
        ];
    }
}
