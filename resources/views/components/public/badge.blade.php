@props([
    'variant' => 'tint',
    'dot' => false,
])

@php
    $variants = [
        'tint' => 'bg-terracotta-tint text-navy border border-terracotta/40',
        'terracotta' => 'bg-terracotta text-navy-deep',
        'beige' => 'bg-beige text-navy',
        'soft' => 'bg-beige-soft text-navy border border-outline-variant',
        'navy' => 'bg-navy text-offwhite',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-gutter-xs px-3 py-1 rounded-full font-body text-[12px] font-semibold '.($variants[$variant] ?? $variants['tint'])]) }}>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full bg-terracotta" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>
