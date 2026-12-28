@props([
    'facility',
    'featured' => false,
    'interactive' => false,
    'index' => null,
])

@php
    $badgeClass = ($facility['badge_style'] ?? 'tint') === 'terracotta'
        ? 'bg-terracotta text-navy-deep'
        : 'bg-terracotta-tint text-navy border border-terracotta/25';
@endphp

@if($featured)
    <article class="h-full bg-white border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between">
        <div>
            <img
                src="{{ $facility['image'] }}"
                alt="{{ $facility['image_alt'] }}"
                loading="lazy"
                class="w-full aspect-video object-cover"
            >
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $badgeClass }}">
                        {{ $facility['category'] }}
                    </span>
                    <span class="font-body text-[12px] text-ink-muted">{{ $facility['field'] }}</span>
                </div>
                <h3 class="font-display text-[18px] leading-[26px] font-semibold text-navy">{{ $facility['title'] }}</h3>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">{{ $facility['description'] }}</p>
            </div>
        </div>
        <footer class="px-gutter-lg pb-gutter-lg pt-gutter-md border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
            <span class="font-body text-[12px] text-ink-muted">Sarana Pembelajaran</span>
            @if($interactive)
                <button
                    type="button"
                    @click="$dispatch('open-facility', {{ (int) $index }})"
                    class="inline-flex items-center justify-center gap-gutter-xs bg-navy text-offwhite px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:opacity-95 transition-colors duration-150"
                >
                    <span>Lihat Informasi</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </button>
            @endif
        </footer>
    </article>
@else
    <article class="h-full bg-white border border-outline-variant rounded-md overflow-hidden grid grid-cols-1 sm:grid-cols-12">
        <div class="sm:col-span-5">
            <img
                src="{{ $facility['image'] }}"
                alt="{{ $facility['image_alt'] }}"
                loading="lazy"
                class="w-full h-full min-h-[180px] object-cover"
            >
        </div>
        <div class="sm:col-span-7 p-gutter-lg flex flex-col justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <span class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $badgeClass }}">
                    {{ $facility['category'] }}
                </span>
                <h3 class="font-display text-[18px] leading-[26px] font-semibold text-navy">{{ $facility['title'] }}</h3>
                <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">{{ $facility['description'] }}</p>
            </div>
            @if($interactive)
                <div>
                    <button
                        type="button"
                        @click="$dispatch('open-facility', {{ (int) $index }})"
                        class="inline-flex items-center gap-gutter-xs font-body text-[12px] font-semibold text-navy hover:underline"
                    >
                        <span>Lihat Informasi</span>
                        <span class="material-symbols-outlined text-[16px] text-terracotta" aria-hidden="true">arrow_forward</span>
                    </button>
                </div>
            @endif
        </div>
    </article>
@endif
