@props([
    'user' => null,
    'name' => null,
    'src' => null,
    'size' => 'md',
    'rounded' => 'xl',
    'legend' => null,
])

@php
    $sizes = [
        'xs' => 'w-7 h-7 text-[10px]',
        'sm' => 'w-11 h-11 text-sm',
        'md' => 'w-12 h-12 text-base',
        'lg' => 'w-16 h-16 text-lg',
        'xl' => 'w-20 h-20 text-2xl',
    ];
    // The sticker's clear hole is about 46% of the image and sits a little below center.
    $legendPhotos = [
        'xs' => 'w-7 h-7 text-[10px] translate-y-0.5',
        'sm' => 'w-9 h-9 text-xs translate-y-1',
        'md' => 'w-11 h-11 text-sm translate-y-1',
        'lg' => 'w-14 h-14 text-base translate-y-1.5',
        'xl' => 'w-[4.5rem] h-[4.5rem] text-lg translate-y-2',
    ];
    $frames = [
        'xs' => 'w-14 h-14',
        'sm' => 'w-20 h-20',
        'md' => 'w-24 h-24',
        'lg' => 'w-32 h-32',
        'xl' => 'w-40 h-40',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $legendPhotoClass = $legendPhotos[$size] ?? $legendPhotos['md'];
    $frameClass = $frames[$size] ?? $frames['md'];
    $roundClass = $rounded === 'full' ? 'rounded-full' : 'rounded-xl';
    $url = $src ?? ($user instanceof \App\Models\User ? $user->profileImageUrl() : null);
    $initials = strtoupper($user instanceof \App\Models\User
        ? $user->initials()
        : substr(trim($name ?? 'S'), 0, 1));
    $alt = $user?->name ?? $name ?? 'User';
    $showLegend = $legend === null
        ? ($user instanceof \App\Models\User && $user->isLegend())
        : (bool) $legend;
@endphp

@if($showLegend)
    <span class="relative inline-flex shrink-0 items-center justify-center {{ $frameClass }}">
        @if($url)
            <img {{ $attributes->merge(['class' => "$legendPhotoClass $roundClass relative z-0 object-cover"]) }} src="{{ $url }}" alt="{{ $alt }}">
        @else
            <div {{ $attributes->merge(['class' => "$legendPhotoClass $roundClass relative z-0 bg-gray-700 text-white font-bold flex items-center justify-center"]) }}>
                {{ $initials }}
            </div>
        @endif
        <img src="{{ asset('images/legend-frame.png') }}" alt="" class="pointer-events-none absolute inset-0 z-10 h-full w-full">
    </span>
@elseif($url)
    <img {{ $attributes->merge(['class' => "$sizeClass $roundClass object-cover"]) }} src="{{ $url }}" alt="{{ $alt }}">
@else
    <div {{ $attributes->merge(['class' => "$sizeClass $roundClass bg-gray-700 text-white font-bold flex items-center justify-center flex-shrink-0"]) }}>
        {{ $initials }}
    </div>
@endif
