@props([
    'item',
    'layout' => 'default',
])

@php
    $href = route('public.berita.detail', $item['slug']);
    $date = $item['published_at'] ?? null;
@endphp

@if($layout === 'compact')
    <a
        href="{{ $href }}"
        class="h-full bg-white border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-sm hover:border-terracotta transition-colors duration-150 ease-out"
    >
        <div class="flex flex-col gap-gutter-xs">
            @if($date)
                <span class="font-mono text-[13px] leading-[20px] text-ink-muted tabular-nums">{{ $date }}</span>
            @endif
            <h3 class="font-display text-[16px] leading-[24px] font-semibold text-navy">{{ $item['title'] }}</h3>
        </div>
        <span class="font-body text-[12px] font-semibold text-ink-muted">{{ $item['category'] }}</span>
    </a>
@elseif($layout === 'featured')
    <article class="bg-white border border-outline-variant rounded-md overflow-hidden flex flex-col">
        <img
            src="{{ $item['image'] }}"
            alt="{{ $item['image_alt'] }}"
            loading="lazy"
            class="w-full aspect-video object-cover"
        >
        <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-terracotta text-navy-deep font-body text-[12px] font-semibold">
                    {{ $item['category'] }}
                </span>
                @if($date)
                    <span class="font-mono text-[13px] text-ink-muted tabular-nums">{{ $date }}</span>
                @endif
            </div>
            <h3 class="font-display text-[24px] leading-[32px] font-semibold text-navy text-balance">
                <a href="{{ $href }}" class="hover:underline">{{ $item['title'] }}</a>
            </h3>
            <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">{{ $item['excerpt'] }}</p>
            <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
                <span class="font-body text-[12px] text-ink-muted">{{ $item['type'] }}</span>
                <x-public.button variant="primary" :href="$href" icon="arrow_forward" class="!px-gutter-md !py-2 !text-[12px]">
                    Baca Selengkapnya
                </x-public.button>
            </div>
        </div>
    </article>
@else
    <article class="h-full bg-white border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between">
        <div>
            <img
                src="{{ $item['image'] }}"
                alt="{{ $item['image_alt'] }}"
                loading="lazy"
                class="w-full aspect-[4/3] object-cover"
            >
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-terracotta-tint text-navy border border-terracotta/25 font-body text-[12px] font-semibold">
                        {{ $item['category'] }}
                    </span>
                    @if($date)
                        <span class="font-mono text-[13px] text-ink-muted tabular-nums">{{ $date }}</span>
                    @endif
                </div>
                <h3 class="font-display text-[18px] leading-[26px] font-semibold text-navy">
                    <a href="{{ $href }}" class="hover:underline">{{ $item['title'] }}</a>
                </h3>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">{{ $item['excerpt'] }}</p>
            </div>
        </div>
        <footer class="px-gutter-lg pb-gutter-lg pt-gutter-md border-t border-outline-variant">
            <a href="{{ $href }}" class="inline-flex items-center gap-gutter-xs font-body text-[12px] font-semibold text-navy hover:underline">
                <span>Baca Selengkapnya</span>
                <span class="material-symbols-outlined text-[16px] text-terracotta" aria-hidden="true">arrow_forward</span>
            </a>
        </footer>
    </article>
@endif
