@props([
    'badge' => null,
    'eyebrow' => null,
    'title',
    'description',
    'primaryLabel' => null,
    'primaryHref' => null,
    'secondaryLabel' => null,
    'secondaryHref' => null,
])

<section class="bg-offwhite py-section-sm lg:py-section-md border-b border-outline-variant">
    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
        <x-public.breadcrumb :items="$breadcrumb ?? []" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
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

                <p class="font-body text-[16px] leading-[26px] text-ink-muted max-w-2xl text-pretty">
                    {{ $description }}
                </p>

                @if($primaryLabel || $secondaryLabel)
                    <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                        @if($primaryLabel && $primaryHref)
                            <x-public.button variant="primary" :href="$primaryHref" icon="arrow_downward">
                                {{ $primaryLabel }}
                            </x-public.button>
                        @endif
                        @if($secondaryLabel && $secondaryHref)
                            <x-public.button variant="secondary" :href="$secondaryHref" icon="arrow_downward">
                                {{ $secondaryLabel }}
                            </x-public.button>
                        @endif
                    </div>
                @endif
            </div>

            @isset($aside)
                <div class="lg:col-span-4">
                    {{ $aside }}
                </div>
            @endisset
        </div>
    </div>
</section>
