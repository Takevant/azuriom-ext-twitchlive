<?php

namespace Azuriom\Plugin\TktTwitchLive\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Models\ActionLog;
use Azuriom\Models\Setting;
use Azuriom\Plugin\TktTwitchLive\Twitch\LiveStreams;
use Azuriom\Plugin\TktTwitchLive\Twitch\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /**
     * Display the settings page.
     */
    public function show(LiveStreams $liveStreams)
    {
        return view('tkt-twitch-live::admin.settings', [
            'clientId' => Settings::clientId(),
            'hasSecret' => Settings::clientSecret() !== null,
            'demoMode' => Settings::demoMode(),
            'games' => implode(', ', Settings::games()),
            'titleKeyword' => Settings::titleKeyword(),
            'cacheMinutes' => Settings::cacheMinutes(),
            'navbarBadge' => Settings::navbarBadge(),
            'playerSubmissions' => Settings::playerSubmissions(),
            'state' => $liveStreams->cachedState(),
        ]);
    }

    /**
     * Update the settings.
     */
    public function save(Request $request, LiveStreams $liveStreams)
    {
        $validated = $request->validate([
            'client_id' => ['nullable', 'string', 'max:100', 'alpha_num:ascii'],
            'client_secret' => ['nullable', 'string', 'max:100', 'alpha_num:ascii'],
            'games' => ['nullable', 'string', 'max:255'],
            'title_keyword' => ['nullable', 'string', 'max:50'],
            'cache_minutes' => ['required', 'integer', 'min:1', 'max:60'],
        ]);

        $settings = [
            'tkt-twitch-live.client_id' => Settings::encrypt($validated['client_id'] ?? null),
            'tkt-twitch-live.title_keyword' => $validated['title_keyword'] ?? null,
            'tkt-twitch-live.cache_minutes' => $validated['cache_minutes'],
            'tkt-twitch-live.demo_mode' => $request->boolean('demo_mode'),
            'tkt-twitch-live.games' => implode(', ', Settings::parseGames($validated['games'] ?? '')) ?: null,
            'tkt-twitch-live.only_minecraft' => null, // Replaced by the games filter.
            'tkt-twitch-live.navbar_badge' => $request->boolean('navbar_badge'),
            'tkt-twitch-live.player_submissions' => $request->boolean('player_submissions'),
        ];

        // An empty secret field keeps the current secret, unless removal is requested.
        if ($request->boolean('remove_secret') || empty($validated['client_id'])) {
            $settings['tkt-twitch-live.client_secret'] = null;
        } elseif (! empty($validated['client_secret'])) {
            $settings['tkt-twitch-live.client_secret'] = Settings::encrypt($validated['client_secret']);
        }

        Setting::updateSettings($settings);

        // Credentials or filters may have changed: drop the cached results and profiles.
        $liveStreams->forget();
        Cache::forget(LiveStreams::USERS_KEY);

        ActionLog::log('tkt-twitch-live.settings.updated');

        return to_route('tkt-twitch-live.admin.settings')
            ->with('success', trans('messages.status.success'));
    }

    /**
     * Refresh the live streams now.
     */
    public function refresh(LiveStreams $liveStreams)
    {
        $state = $liveStreams->refresh();

        if ($state['error'] !== null) {
            return to_route('tkt-twitch-live.admin.settings')
                ->with('error', trans('tkt-twitch-live::admin.refresh.error', ['error' => $state['error']]));
        }

        return to_route('tkt-twitch-live.admin.settings')
            ->with('success', trans('tkt-twitch-live::admin.refresh.success', ['count' => count($state['streams'])]));
    }
}
