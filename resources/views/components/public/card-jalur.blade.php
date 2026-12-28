@props([
    'path',
    'full' => false,
])

@php
    $badgeVariant = match ($path['badge_style'] ?? 'terracotta') {
        'terracotta' => 'terracotta',
        'beige' => 'beige',
        default => 'soft',
    };
@endphp

<article
    @if($full) id="jalur-{{ $path['slug'] }}" x-data="{ detail: false }" @endif
    class="h-full bg-white border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-lg scroll-mt-24"
>
    <div class="flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-sm">
            <x-public.badge :variant="$badgeVariant">{{ $path['badge'] }}</x-public.badge>
            <span class="font-mono text-[13px] leading-[20px] text-ink-muted tabular-nums">{{ $path['code'] }}</span>
        </div>

        <header class="flex flex-col gap-gutter-xs">
            <h3 class="font-display text-[18px] leading-[26px] font-semibold text-navy">{{ $path['title'] }}</h3>
            <p class="font-body text-[12px] leading-[18px] text-ink-muted">{{ $path['subtitle'] }}</p>
        </header>

        <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">{{ $path['summary'] }}</p>

        @if($full)
            <div class="pt-gutter-sm border-t border-outline-variant flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Gambaran Persiapan</span>
                <ul class="flex flex-col gap-gutter-xs">
                    @foreach ($path['requirements'] ?? [] as $requirement)
                        <li class="flex items-start gap-gutter-xs">
                            <span class="material-symbols-outlined text-[18px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-[12px] leading-[18px] text-ink-muted">{{ $requirement }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-beige-soft rounded p-gutter-md flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Ringkasan Mekanisme</span>
                <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">{{ $path['overview'] }}</p>
            </div>

            <div x-show="detail" x-cloak x-transition.opacity class="bg-beige-soft rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Tahapan Umum</span>
                <ol class="flex flex-col gap-gutter-sm">
                    @foreach ($path['stages'] ?? [] as $step => $stage)
                        <li class="flex items-start gap-gutter-sm">
                            <span class="font-mono text-[12px] text-terracotta font-semibold tabular-nums">{{ str_pad((string) ($step + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="font-body text-[12px] leading-[18px] text-ink-muted">{{ $stage }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif
    </div>

    <footer class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
        <span class="font-body text-[12px] text-ink-muted">{{ $path['level'] }}</span>
        @if($full)
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <button
                    type="button"
                    @click="detail = !detail"
                    :aria-expanded="detail"
                    class="inline-flex items-center gap-gutter-xs font-body text-[12px] font-semibold text-navy hover:underline"
                >
                    <span x-text="detail ? 'Tutup Tahapan' : 'Detail Tahapan'">Detail Tahapan</span>
                    <span class="material-symbols-outlined text-[16px] text-terracotta" aria-hidden="true" x-text="detail ? 'expand_less' : 'expand_more'">expand_more</span>
                </button>
                <x-public.button
                    variant="primary"
                    :href="route('public.form-minat', ['jalur' => $path['slug']])"
                    class="!px-gutter-md !py-2 !text-[12px]"
                >Pilih Jalur</x-public.button>
            </div>
        @else
            <x-public.button
                variant="primary"
                :href="route('public.jalur-seleksi', '#jalur-'.$path['slug'])"
                icon="arrow_forward"
                class="!px-gutter-md !py-2 !text-[12px]"
            >Lihat Detail</x-public.button>
        @endif
    </footer>
</article>
