@props([
    'user' => null,
    'name' => null,
    'src' => null,
    'size' => 'md',
    'rounded' => 'xl',
    'legend' => null,
    'frame' => null,
])

@php
    $sizes = [
        'xs' => 'w-7 h-7 text-[10px]',
        'sm' => 'w-11 h-11 text-sm',
        'md' => 'w-12 h-12 text-base',
        'lg' => 'w-16 h-16 text-lg',
        'xl' => 'w-20 h-20 text-2xl',
    ];
    // Pixel sizes, not Tailwind widths. The live CSS bundle does not include new utility classes until a rebuild.
    $legendBox = [
        'xs' => 56,
        'sm' => 76,
        'md' => 88,
        'lg' => 120,
        'xl' => 152,
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $box = $legendBox[$size] ?? $legendBox['md'];
    $photo = (int) round($box * 0.46);
    $nudge = (int) round($box * 0.045);
    $roundClass = $rounded === 'full' ? 'rounded-full' : 'rounded-xl';
    $url = $src ?? ($user instanceof \App\Models\User ? $user->profileImageUrl() : null);
    $initials = strtoupper($user instanceof \App\Models\User
        ? $user->initials()
        : substr(trim($name ?? 'S'), 0, 1));
    $alt = $user?->name ?? $name ?? 'User';
    $showLegend = $legend === null
        ? ($user instanceof \App\Models\User && $user->isLegend())
        : (bool) $legend;
    $frameRank = is_numeric($frame) ? (int) $frame : 0;
    if ($frameRank < 1 || $frameRank > 5) {
        $frameRank = $showLegend ? 1 : 0;
    }
@endphp

@if($frameRank > 0)
    <span class="relative inline-flex shrink-0 items-center justify-center" style="width: {{ $box }}px; height: {{ $box }}px;">
        @if($url)
            <img class="{{ $roundClass }} relative z-0 object-cover" style="width: {{ $photo }}px; height: {{ $photo }}px; transform: translateY({{ $nudge }}px);" src="{{ $url }}" alt="{{ $alt }}">
        @else
            <div class="{{ $roundClass }} relative z-0 bg-gray-700 text-white font-bold flex items-center justify-center" style="width: {{ $photo }}px; height: {{ $photo }}px; transform: translateY({{ $nudge }}px); font-size: {{ (int) round($photo * 0.38) }}px;">
                {{ $initials }}
            </div>
        @endif
        <img src="{{ asset('images/frames/rank-'.$frameRank.'.png') }}" alt="" class="pointer-events-none absolute inset-0 z-10 h-full w-full">
    </span>
@elseif($url)
    <img {{ $attributes->merge(['class' => "$sizeClass $roundClass object-cover"]) }} src="{{ $url }}" alt="{{ $alt }}">
@else
    <div {{ $attributes->merge(['class' => "$sizeClass $roundClass bg-gray-700 text-white font-bold flex items-center justify-center flex-shrink-0"]) }}>
        {{ $initials }}
    </div>
@endif
