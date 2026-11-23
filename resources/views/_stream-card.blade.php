<div class="card h-100 @if($stream['featured']) border-primary border-2 @endif">
    <a href="https://www.twitch.tv/{{ $stream['login'] }}" class="ratio ratio-16x9 card-img-top overflow-hidden bg-dark" target="_blank" rel="noopener noreferrer"
       title="{{ trans('tkt-twitch-live::messages.watch') }}">
        <div>
            @if($stream['thumbnail'])
                <img src="{{ $stream['thumbnail'] }}" alt="{{ $stream['title'] }}" class="w-100 h-100 object-fit-cover" loading="lazy">
            @endif
            <span class="badge text-bg-danger text-uppercase position-absolute top-0 start-0 m-2"><i class="bi bi-record-fill" aria-hidden="true"></i> {{ trans('tkt-twitch-live::messages.live') }}</span>
            <span class="badge text-bg-dark bg-opacity-75 position-absolute bottom-0 start-0 m-2"><i class="bi bi-person-fill"></i> {{ trans_choice('tkt-twitch-live::messages.viewers', $stream['viewers'], ['count' => number_format($stream['viewers'], 0, ',', ' ')]) }}</span>
            @if($duration = \Azuriom\Plugin\TktTwitchLive\Twitch\LiveStreams::duration($stream['started_at']))
                <span class="badge text-bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-2"><i class="bi bi-clock"></i> {{ $duration }}</span>
            @endif
        </div>
    </a>
    <div class="card-body d-flex gap-2">
        @include('tkt-twitch-live::_avatar', ['avatar' => $stream['avatar'], 'name' => $stream['name']])
        <div class="overflow-hidden">
            <h3 class="h6 mb-1 text-truncate" title="{{ $stream['title'] }}">{{ $stream['title'] }}</h3>
            <div class="small">
                <a href="https://www.twitch.tv/{{ $stream['login'] }}" target="_blank" rel="noopener noreferrer" class="fw-semibold">{{ $stream['name'] }}</a>
                @if($stream['featured'])
                    <span class="badge text-bg-warning ms-1"><i class="bi bi-star-fill"></i> {{ trans('tkt-twitch-live::messages.featured') }}</span>
                @endif
            </div>
            <div class="small text-body-secondary">
                @if($stream['game_name'] !== '')
                    <i class="bi bi-controller"></i> {{ $stream['game_name'] }}
                @endif
                @if($stream['member'])
                    · <i class="bi bi-person"></i> {{ trans('tkt-twitch-live::messages.member', ['name' => $stream['member']]) }}
                @endif
            </div>
        </div>
    </div>
</div>
