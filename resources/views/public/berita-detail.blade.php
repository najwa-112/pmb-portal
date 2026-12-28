<x-layouts.public :title="$publication['title']" :description="$publication['excerpt']">
    {{-- Breadcrumb --}}
    <section class="bg-offwhite pt-gutter-lg pb-gutter-md border-b border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-md">
            <x-public.breadcrumb :items="[
                ['label' => 'Beranda', 'href' => route('public.home')],
                ['label' => 'Berita & Pengumuman', 'href' => route('public.berita')],
                ['label' => $publication['category']],
            ]" />
        </div>
    </section>

    {{-- Judul & Gambar Utama --}}
    <article class="bg-offwhite pb-section-sm lg:pb-section-md">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <header class="max-w-3xl flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <x-public.badge :variant="$publication['type'] === 'Pengumuman' ? 'terracotta' : 'tint'">
                        {{ $publication['type'] }} · {{ $publication['category'] }}
                    </x-public.badge>
                    @if($publication['published_at'])
                        <time class="font-mono text-[13px] text-ink-muted tabular-nums">{{ $publication['published_at'] }}</time>
                    @endif
                </div>

                <h1 class="font-display text-[30px] leading-[38px] tracking-[-0.25px] font-bold lg:text-[44px] lg:leading-[52px] lg:tracking-[-0.5px] text-navy text-balance">
                    {{ $publication['title'] }}
                </h1>

                <p class="font-body text-[16px] leading-[26px] text-ink-muted max-w-prose text-pretty">
                    {{ $publication['excerpt'] }}
                </p>
            </header>

            <figure class="rounded-lg overflow-hidden border border-terracotta/40 bg-beige/80 p-gutter-sm">
                <img
                    src="{{ $publication['image'] }}"
                    alt="{{ $publication['image_alt'] }}"
                    class="w-full aspect-video object-cover rounded-md"
                >
            </figure>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                {{-- Isi Konten --}}
                <div class="lg:col-span-8 bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <h2 class="font-display text-[20px] leading-[28px] font-semibold text-navy">Ringkasan Informasi</h2>
                    @foreach ($publication['body'] as $paragraph)
                        <p class="font-body text-[16px] leading-[28px] text-ink-muted text-pretty">{{ $paragraph }}</p>
                    @endforeach

                    <div class="mt-gutter-md p-gutter-md bg-beige-soft border border-terracotta/30 rounded-md flex items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">info</span>
                        <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">
                            Informasi ini disajikan sebagai bahan pengenalan pada portal pengembangan UAS. Untuk ketentuan, jadwal, dan persyaratan penerimaan yang bersifat final, rujuk pengumuman resmi Politeknik Negeri Banjarmasin.
                        </p>
                    </div>

                    <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                        <a href="{{ route('public.berita', '#daftar-berita') }}" class="inline-flex items-center gap-gutter-xs font-body text-[14px] font-semibold text-navy hover:underline">
                            <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Berita &amp; Pengumuman</span>
                        </a>
                        <x-public.button variant="primary" :href="route('public.form-minat')" icon="arrow_forward">
                            Isi Form Minat
                        </x-public.button>
                    </div>
                </div>

                {{-- Sidebar --}}
                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                    <div class="bg-beige border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                        <h2 class="font-display text-[18px] leading-[26px] font-semibold text-navy">Informasi Terkait</h2>
                        <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">
                            Jelajahi halaman lain untuk mempelajari pilihan program studi serta jalur seleksi penerimaan mahasiswa baru.
                        </p>
                        <div class="flex flex-col gap-gutter-xs">
                            <a href="{{ route('public.jalur-seleksi') }}" class="inline-flex items-center justify-between px-gutter-md py-2.5 rounded bg-white border border-outline-variant hover:border-terracotta font-body text-[12px] font-semibold text-navy">
                                <span>Lihat Jalur Seleksi</span>
                                <span class="material-symbols-outlined text-[16px] text-terracotta" aria-hidden="true">arrow_forward</span>
                            </a>
                            <a href="{{ route('public.program-studi') }}" class="inline-flex items-center justify-between px-gutter-md py-2.5 rounded bg-white border border-outline-variant hover:border-terracotta font-body text-[12px] font-semibold text-navy">
                                <span>Jelajahi Program Studi</span>
                                <span class="material-symbols-outlined text-[16px] text-terracotta" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <div class="bg-white border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-sm">
                        <h2 class="font-display text-[18px] leading-[26px] font-semibold text-navy">Sampaikan Pertanyaan</h2>
                        <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">
                            Punya pertanyaan seputar program studi atau jalur seleksi? Gunakan Form Minat Calon Mahasiswa untuk menyampaikan minat dan pertanyaan Anda.
                        </p>
                        <div>
                            <x-public.button variant="secondary" :href="route('public.form-minat')" icon="arrow_forward" class="!px-gutter-md !py-2 !text-[12px]">
                                Buka Form Minat
                            </x-public.button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </article>

    {{-- Informasi Terkait Lainnya --}}
    <section class="py-section-sm lg:py-section-md bg-beige-soft border-t border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">Baca Juga</h2>
                    <p class="font-body text-[14px] text-ink-muted">Informasi lain yang mungkin bermanfaat bagi calon mahasiswa.</p>
                </div>
                <a href="{{ route('public.berita') }}" class="font-body text-[14px] font-semibold text-navy hover:underline shrink-0">Semua Berita &amp; Pengumuman</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach (array_slice($related, 0, 3) as $item)
                    <x-public.card-berita :item="$item" />
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
