@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'iconPosition' => 'right',
    'class' => '',
])

@php
    $base = 'inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded font-body text-[14px] font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 transition-colors duration-150 ease-out';
    $variants = [
        'primary' => 'bg-navy text-offwhite hover:opacity-95 focus-visible:ring-navy',
        'secondary' => 'bg-white text-navy border border-terracotta hover:bg-terracotta-tint focus-visible:ring-terracotta',
        'accent' => 'bg-beige text-navy hover:opacity-95 focus-visible:ring-terracotta',
        'terracotta' => 'bg-terracotta text-navy-deep hover:opacity-95 focus-visible:ring-navy',
        'link' => 'bg-transparent text-navy px-0 py-0 hover:underline focus-visible:ring-terracotta',
    ];
    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.$class;
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @else type="{{ $type }}" @endif
    {{ $attributes->merge(['class' => $classes]) }}
>
    @if($icon && $iconPosition === 'left')
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
    @endif
    <span>{{ $slot }}</span>
    @if($icon && $iconPosition === 'right')
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
    @endif
</{{ $tag }}>
