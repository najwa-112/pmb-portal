@props([
    'badge' => null,
    'eyebrow' => null,
    'breadcrumb' => null,
    'title',
    'description',
    'image' => null,
    'imageAlt' => '',
    'primaryLabel' => null,
    'primaryHref' => null,
    'secondaryLabel' => null,
    'secondaryHref' => null,
])

<section class="bg-offwhite py-section-sm lg:py-section-lg border-b border-outline-variant">
    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
        @if($breadcrumb)
            <x-public.breadcrumb :items="$breadcrumb" />
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
            @if($badge || $eyebrow)
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    @if($badge)
                        <x-public.badge variant="tint" dot>{{ $badge }}</x-public.badge>
                    @endif
                    @if($eyebrow)
                        <span class="font-body text-[12px] text-ink-muted">{{ $eyebrow }}</span>
                    @endif
                </div>
            @endif

            <h1 class="font-display text-[32px] leading-[40px] tracking-[-0.25px] font-bold lg:text-[48px] lg:leading-[56px] lg:tracking-[-0.5px] text-navy text-balance">
                {{ $title }}
            </h1>

            <p class="font-body text-[16px] leading-[26px] text-ink-muted max-w-prose text-pretty">
                {{ $description }}
            </p>

            @if($primaryLabel || $secondaryLabel)
                <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
                    @if($primaryLabel && $primaryHref)
                        <x-public.button variant="primary" :href="$primaryHref" icon="arrow_forward">
                            {{ $primaryLabel }}
                        </x-public.button>
                    @endif
                    @if($secondaryLabel && $secondaryHref)
                        <x-public.button variant="secondary" :href="$secondaryHref">
                            {{ $secondaryLabel }}
                        </x-public.button>
                    @endif
                </div>
            @endif

            {{ $slot }}
        </div>

        @if($image)
            <div class="lg:col-span-6">
                <figure class="rounded-lg overflow-hidden border border-terracotta/40 bg-beige/80 p-gutter-sm">
                    <img
                        src="{{ $image }}"
                        alt="{{ $imageAlt }}"
                        loading="lazy"
                        class="w-full aspect-video object-cover rounded-md"
                    >
                </figure>
            </div>
        @else
            <div class="lg:col-span-6">
                {{ $aside ?? '' }}
            </div>
        @endif
        </div>
    </div>
</section>
