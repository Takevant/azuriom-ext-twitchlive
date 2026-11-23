{{--
    "Live now" widget, to include in any theme view:
        @include('tkt-twitch-live::widget')
        @include('tkt-twitch-live::widget', ['limit' => 3, 'hideWhenEmpty' => true])
--}}
@php
    $ptlState = app(\Azuriom\Plugin\TktTwitchLive\Twitch\LiveStreams::class)->state();
    $ptlStreams = array_slice($ptlState['streams'], 0, (int) ($limit ?? 5));
@endphp

@if($ptlStreams !== [] || ! ($hideWhenEmpty ?? false))
    <div class="card tkt-twitch-live-widget mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span class="fw-semibold"><i class="bi bi-twitch text-primary"></i> {{ trans('tkt-twitch-live::messages.widget.title') }}</span>
            @if(count($ptlState['streams']) > 0)
                <span class="badge rounded-pill text-bg-danger">{{ count($ptlState['streams']) }}</span>
            @endif
        </div>
        <ul class="list-group list-group-flush">
            @forelse($ptlStreams as $stream)
                <li class="list-group-item">
                    <a href="https://www.twitch.tv/{{ $stream['login'] }}" target="_blank" rel="noopener noreferrer" class="d-flex align-items-center gap-2 text-reset text-decoration-none">
                        @include('tkt-twitch-live::_avatar', ['avatar' => $stream['avatar'], 'name' => $stream['name'], 'size' => 32])
                        <span class="overflow-hidden flex-grow-1">
                            <span class="d-block fw-semibold text-truncate">{{ $stream['name'] }}</span>
                            <span class="d-block small text-body-secondary text-truncate" title="{{ $stream['title'] }}">{{ $stream['title'] }}</span>
                        </span>
                        <span class="small text-nowrap"><i class="bi bi-record-fill text-danger" aria-hidden="true"></i> {{ number_format($stream['viewers'], 0, ',', ' ') }}</span>
                    </a>
                </li>
            @empty
                <li class="list-group-item small text-body-secondary">{{ trans('tkt-twitch-live::messages.widget.none') }}</li>
            @endforelse
        </ul>
        <div class="card-footer text-end">
            <a href="{{ route('tkt-twitch-live.index') }}" class="small">{{ trans('tkt-twitch-live::messages.widget.more') }} <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
@endif
