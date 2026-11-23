<?php

namespace Azuriom\Plugin\TktTwitchLive\Controllers;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Plugin\TktTwitchLive\Models\Streamer;
use Azuriom\Plugin\TktTwitchLive\Twitch\LiveStreams;
use Illuminate\Http\Request;

class TwitchLiveController extends Controller
{
    /**
     * Show the streamers currently live.
     */
    public function index(Request $request, LiveStreams $liveStreams)
    {
        $state = $liveStreams->state();
        $streams = collect($state['streams']);
        $liveLogins = $streams->pluck('login');

        return view('tkt-twitch-live::index', [
            'state' => $state,
            'streams' => $streams,
            'featured' => $streams->firstWhere('featured', true),
            'offline' => Streamer::approvedStreamers()->reject(fn (Streamer $s) => $liveLogins->contains($s->login)),
            'parent' => $request->getHost(),
        ]);
    }
}
