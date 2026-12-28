@props([
    'eyebrow',
    'title',
    'description',
    'primaryLabel',
    'primaryHref',
    'secondaryLabel' => null,
    'secondaryHref' => null,
])

<section class="py-section-sm lg:py-section-md bg-beige border-t border-outline-variant">
    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg">
        <div class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-7 flex flex-col gap-gutter-sm">
                <span class="inline-flex w-fit items-center px-3 py-1 rounded-full bg-navy text-offwhite font-body text-[12px] font-semibold">
                    {{ $eyebrow }}
                </span>
                <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">
                    {{ $title }}
                </h2>
                <p class="font-body text-[16px] leading-[26px] text-ink-muted max-w-2xl text-pretty">
                    {{ $description }}
                </p>
            </div>

            <div class="lg:col-span-5 flex flex-wrap lg:justify-end items-center gap-gutter-md">
                <x-public.button variant="primary" :href="$primaryHref" icon="arrow_forward">
                    {{ $primaryLabel }}
                </x-public.button>
                @if($secondaryLabel && $secondaryHref)
                    <x-public.button variant="secondary" :href="$secondaryHref">
                        {{ $secondaryLabel }}
                    </x-public.button>
                @endif
            </div>
        </div>
    </div>
</section>
