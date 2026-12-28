@php
    $archiveUrl = function (string $tipe, string $q, int $halaman): string {
        return route('public.berita', array_filter([
            'tipe' => $tipe !== 'semua' ? $tipe : null,
            'q' => $q !== '' ? $q : null,
            'halaman' => $halaman > 1 ? $halaman : null,
        ])).'#daftar-berita';
    };
@endphp

<x-layouts.public title="Berita & Pengumuman">
    <x-public.page-header
        :breadcrumb="[['label' => 'Beranda', 'href' => route('public.home')], ['label' => 'Berita & Pengumuman']]"
        badge="Informasi Portal PMB"
        eyebrow="Kabar Kegiatan & Pemberitahuan Seleksi"
        title="Berita dan Pengumuman"
        description="Ikuti perkembangan informasi penerimaan mahasiswa baru, wawasan pendidikan vokasi, serta pemberitahuan penting seputar persiapan seleksi Politeknik Negeri Banjarmasin."
    >
        <x-slot:aside>
            <div class="flex flex-wrap lg:justify-end items-center gap-gutter-sm">
                <x-public.button variant="primary" href="#berita-utama" icon="arrow_downward" class="!py-2.5 !text-[12px]">
                    Berita Terbaru
                </x-public.button>
                <x-public.button variant="secondary" href="#pengumuman-terbaru" class="!py-2.5 !text-[12px]">
                    Pengumuman
                </x-public.button>
            </div>
        </x-slot:aside>
    </x-public.page-header>

    {{-- Berita Utama & Pengumuman Terbaru --}}
    <section id="berita-utama" class="py-section-sm lg:py-section-md bg-beige-soft border-b border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">Berita Utama</h2>
                    <span class="font-body text-[12px] text-ink-muted">Sorotan Kegiatan PMB</span>
                </div>

                @if($featuredNews)
                    <x-public.card-berita :item="$featuredNews" layout="featured" />
                @else
                    <div class="bg-white border border-outline-variant rounded-md p-gutter-xl flex flex-col items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-[28px] text-terracotta" aria-hidden="true">article</span>
                        <h3 class="font-display text-[18px] font-semibold text-navy">Belum ada berita terbit</h3>
                        <p class="font-body text-[14px] text-ink-muted">Berita utama akan ditampilkan setelah diterbitkan melalui halaman pengelola.</p>
                    </div>
                @endif
            </div>

            <div id="pengumuman-terbaru" class="lg:col-span-5 flex flex-col gap-gutter-lg scroll-mt-24">
                <div class="flex flex-wrap items-end justify-between gap-gutter-sm">
                    <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">Pengumuman Terbaru</h2>
                    <a href="#daftar-pengumuman" class="inline-flex items-center gap-gutter-xs font-body text-[14px] font-semibold text-navy hover:underline shrink-0">
                        <span>Lihat Semua Pengumuman</span>
                        <span class="material-symbols-outlined text-[16px] text-terracotta" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="bg-white border border-outline-variant rounded-md divide-y divide-outline-variant">
                    @foreach ($announcements as $announcement)
                        <a
                            href="{{ route('public.berita.detail', $announcement['slug']) }}"
                            class="p-gutter-lg flex flex-col gap-gutter-xs hover:bg-terracotta-tint/50 transition-colors duration-150 ease-out"
                        >
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $loop->first ? 'bg-terracotta text-navy-deep' : 'bg-beige-soft text-navy' }} font-body text-[12px] font-semibold">
                                    {{ $announcement['category'] }}
                                </span>
                                <span class="font-body text-[12px] text-ink-muted">{{ $announcement['type'] }}</span>
                            </div>
                            <h3 class="font-body text-[16px] font-semibold leading-[24px] text-navy">{{ $announcement['title'] }}</h3>
                            <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">{{ $announcement['excerpt'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Arsip Berita & Pengumuman (Filter + Paginasi) --}}
    <section id="daftar-berita" class="py-section-sm lg:py-section-md bg-offwhite border-b border-outline-variant scroll-mt-24">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs max-w-2xl">
                <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Arsip Berita &amp; Pengumuman</h2>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                    Telusuri seluruh informasi yang tersedia berdasarkan kategori atau kata kunci. Pilih judul untuk membaca halaman detail.
                </p>
            </div>

            <form method="GET" action="{{ route('public.berita') }}#daftar-berita" class="bg-white border border-outline-variant rounded-md p-gutter-md flex flex-col md:flex-row md:items-end gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    @foreach (['semua' => 'Semua', 'berita' => 'Berita', 'pengumuman' => 'Pengumuman'] as $value => $label)
                        <a
                            href="{{ $archiveUrl($value, $query, 1) }}"
                            @if($filter === $value) aria-current="true" @endif
                            class="inline-flex items-center justify-center px-gutter-md py-2 rounded font-body text-[12px] font-semibold transition-colors duration-150 {{ $filter === $value ? 'bg-navy text-offwhite' : 'bg-beige-soft text-navy border border-outline-variant hover:border-terracotta' }}"
                        >{{ $label }}</a>
                    @endforeach
                </div>

                <div class="md:ml-auto w-full md:max-w-xs flex items-end gap-gutter-sm">
                    <label class="flex-1 flex flex-col gap-gutter-xs">
                        <span class="font-body text-[12px] font-semibold text-navy">Cari Informasi</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-[18px] text-ink-muted pointer-events-none" aria-hidden="true">search</span>
                            <input
                                type="search"
                                name="q"
                                value="{{ $query }}"
                                placeholder="Kata kunci..."
                                class="w-full rounded border border-outline-variant bg-white pl-10 pr-gutter-md py-2 font-body text-[14px] text-navy placeholder:text-ink-muted focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none"
                            >
                        </div>
                    </label>
                    <input type="hidden" name="tipe" value="{{ $filter }}">
                    <x-public.button variant="primary" type="submit" class="!py-2 !text-[12px]">
                        Cari
                    </x-public.button>
                </div>
            </form>

            @if($items)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($items as $item)
                        <x-public.card-berita :item="$item" />
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-outline-variant rounded-md p-gutter-xl flex flex-col items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-[28px] text-terracotta" aria-hidden="true">search_off</span>
                    <h3 class="font-display text-[18px] font-semibold text-navy">Informasi tidak ditemukan</h3>
                    <p class="font-body text-[14px] text-ink-muted">Coba kata kunci lain atau kembali menampilkan seluruh kategori.</p>
                    <x-public.button variant="secondary" :href="route('public.berita', '#daftar-berita')">Tampilkan Semua</x-public.button>
                </div>
            @endif

            <div class="pt-gutter-md border-t border-outline-variant flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
                <span class="font-body text-[12px] text-ink-muted tabular-nums">
                    Menampilkan {{ count($items) }} dari {{ $totalItems }} informasi — halaman {{ $page }} dari {{ $totalPages }}
                </span>
                <nav aria-label="Navigasi Halaman Berita" class="flex flex-wrap items-center gap-gutter-xs">
                    @if($page > 1)
                        <a
                            href="{{ $archiveUrl($filter, $query, $page - 1) }}"
                            class="inline-flex items-center gap-gutter-xs px-gutter-md h-9 rounded bg-white border border-outline-variant text-navy font-body text-[12px] font-semibold hover:border-terracotta hover:bg-terracotta-tint"
                        >
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_left</span>
                            <span>Sebelumnya</span>
                        </a>
                    @endif

                    @for($p = 1; $p <= $totalPages; $p++)
                        @if($p === $page)
                            <span aria-current="page" class="inline-flex items-center justify-center w-9 h-9 rounded bg-navy text-offwhite font-body text-[12px] font-semibold tabular-nums">{{ $p }}</span>
                        @else
                            <a
                                href="{{ $archiveUrl($filter, $query, $p) }}"
                                class="inline-flex items-center justify-center w-9 h-9 rounded bg-white border border-outline-variant text-navy font-body text-[12px] font-semibold hover:border-terracotta hover:bg-terracotta-tint tabular-nums"
                            >{{ $p }}</a>
                        @endif
                    @endfor

                    @if($page < $totalPages)
                        <a
                            href="{{ $archiveUrl($filter, $query, $page + 1) }}"
                            class="inline-flex items-center gap-gutter-xs px-gutter-md h-9 rounded bg-white border border-outline-variant text-navy font-body text-[12px] font-semibold hover:border-terracotta hover:bg-terracotta-tint"
                        >
                            <span>Berikutnya</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                        </a>
                    @endif
                </nav>
            </div>
        </div>
    </section>

    <x-public.cta-section
        eyebrow="Informasi Pendaftaran PMB"
        title="Siap Mengikuti Seleksi Mahasiswa Baru?"
        description="Pelajari jalur seleksi yang tersedia di Politeknik Negeri Banjarmasin atau sampaikan minat Anda melalui Form Minat Calon Mahasiswa untuk mendapatkan arahan informasi awal."
        primaryLabel="Lihat Jalur Seleksi"
        :primaryHref="route('public.jalur-seleksi')"
        secondaryLabel="Isi Form Minat"
        :secondaryHref="route('public.form-minat')"
    />
</x-layouts.public>
