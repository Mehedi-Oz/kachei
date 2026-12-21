@props([
    'tone' => 'dark',
    'alt' => 'Kachei',
    'sizes' => '(min-width: 768px) 7rem, 6rem',
])

@php
    // Two ink tones: dark ink for light surfaces, light ink for dark surfaces
    // (Admin runs on primary-deep). The lockup is a hand-exported raster ladder
    // so the browser can pick the smallest file that satisfies the layout.

    // The ladder stops at 480: the lockup never renders wider than that, and the
    // steps below cover 1x through 4x at the sizes used in the navbars.
    $tone = $tone === 'light' ? 'light' : 'dark';

    $widths = [160, 240, 360, 480];
    $ratio = 1440 / 396;

    $srcset = collect($widths)
        ->map(fn (int $w): string => asset("brand/logo/{$tone}-{$w}.png").' '.$w.'w')
        ->implode(', ');
@endphp

<img
    {{ $attributes->merge([
        'src' => asset("brand/logo/{$tone}-360.png"),
        'srcset' => $srcset,
        'sizes' => $sizes,
        'width' => 1440,
        'height' => 396,
        'alt' => $alt,
        'decoding' => 'async',
        'style' => "aspect-ratio: {$ratio}; height: auto;",
    ]) }}
/>
