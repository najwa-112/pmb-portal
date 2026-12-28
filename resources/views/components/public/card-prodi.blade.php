
@props(['program', 'showCta' => true])

@php
    $degree = data_get($program, 'degree');
    $levelLabel = data_get($program, 'level_label') ?? ($degree === 'D3' ? 'D3 (Diploma 3)' : 'D4 (Sarjana Terapan)');
    $slug = data_get($program, 'slug', data_get($program, 'key'));
    $image = data_get($program, 'image_url') ?: data_get($program, 'image_path') ?: data_get($program, 'image') ?: '/images/hero_campus_vokasi.jpg';
    $imageAlt = data_get($program, 'image_alt') ?: 'Program studi '.data_get($program, 'name');
    $topics = data_get($program, 'topics', []);
@endphp

<article class="h-full bg-white border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between">
    <div>
        <img
            src="{{ $image }}"
            alt="{{ $imageAlt }}"
            loading="lazy"
            class="w-full aspect-[4/3] object-cover"
        >
        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $degree === 'D3' ? 'bg-terracotta-tint text-navy border border-terracotta/25' : 'bg-beige text-navy' }} font-body text-[12px] font-semibold">
                    {{ $levelLabel }}
                </span>
                <span class="font-body text-[12px] text-ink-muted">{{ data_get($program, 'field') }}</span>
            </div>
            <h3 class="font-display text-[18px] leading-[26px] font-semibold text-navy">{{ data_get($program, 'name') }}</h3>
            <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">{{ data_get($program, 'description') }}</p>
            <ul class="flex flex-wrap gap-gutter-xs pt-gutter-xs">
                @foreach ($topics as $topic)
                    <li class="px-2.5 py-1 rounded bg-beige-soft border border-outline-variant font-body text-[12px] text-ink-muted">{{ $topic }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    <footer class="px-gutter-lg pb-gutter-lg pt-gutter-md border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
        <span class="font-body text-[12px] text-ink-muted">{{ data_get($program, 'department') }}</span>
        @if($showCta)
            <x-public.button
                variant="link"
                :href="route('public.form-minat', ['prodi' => $slug])"
                icon="arrow_forward"
                class="!text-[12px] shrink-0"
            >Sampaikan Minat</x-public.button>
        @endif
    </footer>
</article>
