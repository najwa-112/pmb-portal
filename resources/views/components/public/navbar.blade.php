@php
    $items = \App\Support\PublicContent::navigation();
@endphp

<header
    x-data="{ open: false }"
    class="sticky top-0 z-40 bg-navy text-offwhite border-b border-offwhite/15"
>
    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg h-[72px] flex items-center justify-between gap-gutter-lg">
        <a href="{{ route('public.home') }}" class="flex items-center gap-gutter-sm shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-beige rounded">
            <div class="w-10 h-10 rounded bg-beige text-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col">
                <span class="font-display text-[16px] leading-tight font-semibold">PMB Poliban</span>
                <span class="font-body text-[12px] leading-tight text-beige">Politeknik Negeri Banjarmasin</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($items as $item)
                @php($active = request()->routeIs('public.'.$item['route']))
                <a
                    href="{{ route('public.'.$item['route']) }}"
                    @if($active) aria-current="page" @endif
                    class="font-body text-[14px] font-semibold py-1 border-b-2 transition-colors duration-150 ease-out {{ $active ? 'text-offwhite border-terracotta' : 'text-offwhite/80 border-transparent hover:text-offwhite' }}"
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden lg:flex items-center gap-gutter-sm shrink-0">
            <x-public.button
                variant="accent"
                :href="route('public.form-minat')"
            >Form Minat</x-public.button>
        </div>

        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open"
            aria-controls="mobile-menu"
            aria-label="Buka menu navigasi"
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-white/10 text-offwhite hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-terracotta"
        >
            <span class="material-symbols-outlined text-[22px]" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
        </button>
    </div>

    <div
        id="mobile-menu"
        x-show="open"
        x-transition.opacity
        x-cloak
        class="lg:hidden bg-navy border-t border-offwhite/15 px-gutter-md py-gutter-md"
    >
        <nav aria-label="Navigasi Mobile" class="flex flex-col gap-gutter-sm">
            @foreach ($items as $item)
                @php($active = request()->routeIs('public.'.$item['route']))
                <a
                    href="{{ route('public.'.$item['route']) }}"
                    @if($active) aria-current="page" @endif
                    @click="open = false"
                    class="font-body text-[14px] font-semibold px-gutter-md py-2.5 rounded {{ $active ? 'text-navy bg-beige' : 'text-offwhite/85 hover:bg-white/10' }}"
                >{{ $item['label'] }}</a>
            @endforeach
            <a
                href="{{ route('public.form-minat') }}"
                @click="open = false"
                class="mt-gutter-sm inline-flex items-center justify-center bg-beige text-navy px-gutter-lg py-3 rounded font-body text-[14px] font-semibold"
            >Isi Form Minat</a>
        </nav>
    </div>
</header>
