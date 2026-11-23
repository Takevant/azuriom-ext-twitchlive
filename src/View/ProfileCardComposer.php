<?php

namespace Azuriom\Plugin\TktTwitchLive\View;

use Azuriom\Extensions\Plugin\UserProfileCardComposer;
use Azuriom\Plugin\TktTwitchLive\Models\Streamer;
use Azuriom\Plugin\TktTwitchLive\Twitch\Settings;
use Illuminate\Support\Facades\Auth;

class ProfileCardComposer extends UserProfileCardComposer
{
    /**
     * Get the cards to add to the user profile.
     */
    public function getCards(): array
    {
        if (! Settings::playerSubmissions() || Auth::guest()) {
            return [];
        }

        return [
            [
                'name' => trans('tkt-twitch-live::messages.profile.title'),
                'view' => 'tkt-twitch-live::profile.card',
                'data' => [
                    'streamer' => Streamer::where('user_id', Auth::id())->first(),
                ],
            ],
        ];
    }
}
