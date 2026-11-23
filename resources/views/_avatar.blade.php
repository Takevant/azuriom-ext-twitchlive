@php($avatarSize = (int) ($size ?? 40))
@if(! empty($avatar))
    <img src="{{ $avatar }}" alt="" class="rounded-circle object-fit-cover flex-shrink-0" loading="lazy" width="{{ $avatarSize }}" height="{{ $avatarSize }}" style="width: {{ $avatarSize }}px; height: {{ $avatarSize }}px">
@else
    <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-bg-primary fw-bold flex-shrink-0" aria-hidden="true" style="width: {{ $avatarSize }}px; height: {{ $avatarSize }}px">{{ Str::upper(Str::substr($name, 0, 1)) }}</span>
@endif
