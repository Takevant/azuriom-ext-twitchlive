<?php

namespace Azuriom\Plugin\TktTwitchLive\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Plugin\TktTwitchLive\Models\Streamer;
use Azuriom\Plugin\TktTwitchLive\Requests\StreamerRequest;
use Azuriom\Plugin\TktTwitchLive\Twitch\LiveStreams;

class StreamerController extends Controller
{
    /**
     * Display the streamers.
     */
    public function index(LiveStreams $liveStreams)
    {
        $liveLogins = collect($liveStreams->cachedState()['streams'] ?? [])->pluck('login');

        return view('tkt-twitch-live::admin.streamers.index', [
            'pending' => Streamer::pending()->with('user')->latest()->get(),
            'streamers' => Streamer::where('status', '!=', 'pending')
                ->with('user')
                ->orderByDesc('is_featured')
                ->orderBy('login')
                ->paginate(50),
            'liveLogins' => $liveLogins,
        ]);
    }

    public function create()
    {
        return view('tkt-twitch-live::admin.streamers.create');
    }

    public function store(StreamerRequest $request)
    {
        Streamer::create($request->streamerData());

        return to_route('tkt-twitch-live.admin.streamers.index')
            ->with('success', trans('messages.status.success'));
    }

    public function edit(Streamer $streamer)
    {
        return view('tkt-twitch-live::admin.streamers.edit', [
            'streamer' => $streamer->load('user'),
        ]);
    }

    public function update(StreamerRequest $request, Streamer $streamer)
    {
        $streamer->update($request->streamerData());

        return to_route('tkt-twitch-live.admin.streamers.index')
            ->with('success', trans('messages.status.success'));
    }

    public function destroy(Streamer $streamer)
    {
        $streamer->delete();

        return to_route('tkt-twitch-live.admin.streamers.index')
            ->with('success', trans('messages.status.success'));
    }

    public function approve(Streamer $streamer)
    {
        $streamer->update(['status' => 'approved']);

        return to_route('tkt-twitch-live.admin.streamers.index')
            ->with('success', trans('tkt-twitch-live::admin.streamers.approved', ['login' => $streamer->login]));
    }

    public function reject(Streamer $streamer)
    {
        $streamer->update(['status' => 'rejected']);

        return to_route('tkt-twitch-live.admin.streamers.index')
            ->with('success', trans('tkt-twitch-live::admin.streamers.rejected', ['login' => $streamer->login]));
    }
}
