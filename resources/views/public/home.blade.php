<x-layouts.public title="Beranda">
    <x-public.hero
        badge="Portal Informasi PMB"
        eyebrow="Pendidikan Vokasi D3 & Sarjana Terapan"
        title="Penerimaan Mahasiswa Baru Politeknik Negeri Banjarmasin"
        description="Temukan jalur seleksi yang sesuai, jelajahi program studi vokasi D3 dan Sarjana Terapan, serta siapkan langkah awal pendidikan tinggi Anda bersama Poliban."
        image="/images/hero_campus_vokasi.jpg"
        imageAlt="Mahasiswa pendidikan vokasi berkolaborasi di laboratorium praktik"
        primaryLabel="Lihat Jalur Seleksi"
        :primaryHref="route('public.jalur-seleksi')"
        secondaryLabel="Isi Form Minat"
        :secondaryHref="route('public.form-minat')"
    />

    {{-- Ringkasan Jalur Seleksi --}}
    <section id="jalur-seleksi" class="py-section-sm lg:py-section-md bg-beige border-b border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Jalur Seleksi Penerimaan</h2>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                        Kenali pilihan jalur seleksi yang tersedia, pelajari gambaran persiapannya, dan tentukan langkah yang paling sesuai dengan minat Anda.
                    </p>
                </div>
                <a href="{{ route('public.jalur-seleksi') }}" class="inline-flex items-center gap-gutter-xs font-body text-[14px] font-semibold text-navy hover:underline shrink-0">
                    <span>Lihat Semua Jalur</span>
                    <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($paths as $path)
                    <x-public.card-jalur :path="$path" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Sambutan Institusi --}}
    <section class="py-section-sm lg:py-section-md bg-offwhite">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-4">
                    <img
                        src="/images/sambutan_direktur.jpg"
                        alt="Lingkungan akademik Politeknik Negeri Banjarmasin"
                        loading="lazy"
                        class="w-full aspect-[3/4] max-h-[360px] object-cover rounded-md border border-outline-variant"
                    >
                </div>
                <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                    <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Sambutan Institusi</h2>
                    <p class="font-body text-[16px] leading-[26px] text-navy text-pretty border-l-2 border-terracotta pl-gutter-md">
                        “Selamat datang di portal informasi Penerimaan Mahasiswa Baru Politeknik Negeri Banjarmasin. Sebagai perguruan tinggi vokasi di Kalimantan Selatan, kami berkomitmen menghadirkan pembelajaran terapan yang membekali mahasiswa dengan keterampilan, kemampuan adaptasi terhadap teknologi, serta kesiapan berkontribusi bagi masyarakat.”
                    </p>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted max-w-prose text-pretty">
                        Melalui kurikulum berbasis praktik dan kemitraan dengan dunia usaha serta dunia industri, calon mahasiswa dapat memilih jenjang Diploma 3 (D3) maupun Sarjana Terapan (D4) sesuai minat dan rencana karier.
                    </p>
                    <div class="pt-gutter-sm flex flex-wrap items-center justify-between gap-gutter-md border-t border-outline-variant">
                        <div class="flex flex-col">
                            <span class="font-body text-[16px] font-semibold text-navy">Tim Pengelola Informasi PMB</span>
                            <span class="font-body text-[12px] text-ink-muted">Politeknik Negeri Banjarmasin</span>
                        </div>
                        <a href="{{ route('public.profil') }}" class="inline-flex items-center gap-gutter-xs font-body text-[14px] font-semibold text-navy hover:underline">
                            <span>Lihat Profil &amp; Visi Misi</span>
                            <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="program-studi" class="py-section-sm lg:py-section-md bg-beige-soft border-y border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Program Studi Unggulan</h2>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                        Pilihan bidang rekayasa dan tata niaga yang dirancang selaras dengan kebutuhan pembelajaran praktik dan dunia industri.
                    </p>
                </div>
                <a href="{{ route('public.program-studi') }}" class="inline-flex items-center gap-gutter-xs font-body text-[14px] font-semibold text-navy hover:underline shrink-0">
                    <span>Lihat Semua Program Studi</span>
                    <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($programs as $program)
                    <x-public.card-prodi :program="$program" :showCta="false" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section id="fasilitas" class="py-section-sm lg:py-section-md bg-offwhite border-b border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Fasilitas Kampus &amp; Laboratorium Praktik</h2>
                <p class="font-body text-[16px] leading-[26px] text-ink-muted text-pretty">
                    Lingkungan belajar vokasi didukung ruang praktik terpadu, bengkel teknik, laboratorium komputer, serta area perpustakaan yang nyaman.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach (array_slice($facilities, 0, 2) as $facility)
                        <div class="bg-beige-soft border border-terracotta/30 rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                            <span class="material-symbols-outlined text-[22px] text-terracotta" aria-hidden="true">{{ $facility['featured'] ? 'precision_manufacturing' : 'local_library' }}</span>
                            <span class="font-body text-[14px] font-semibold text-navy">{{ $facility['title'] }}</span>
                            <span class="font-body text-[12px] leading-[18px] text-ink-muted">{{ $facility['description'] }}</span>
                        </div>
                    @endforeach
                </div>
                <div>
                    <x-public.button variant="primary" :href="route('public.fasilitas')" icon="arrow_forward">
                        Jelajahi Fasilitas Kampus
                    </x-public.button>
                </div>
            </div>
            <div class="lg:col-span-6">
                <figure class="rounded-lg overflow-hidden border border-terracotta/40 bg-beige/80 p-gutter-sm">
                    <img
                        src="/images/fasilitas_lab.jpg"
                        alt="Gedung laboratorium terpadu untuk praktik mahasiswa"
                        loading="lazy"
                        class="w-full aspect-video object-cover rounded-md"
                    >
                </figure>
            </div>
        </div>
    </section>

    {{-- Berita Terbaru & Pengumuman Terbaru --}}
    <section class="py-section-sm lg:py-section-md bg-offwhite">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">Berita Terbaru</h2>
                    <a href="{{ route('public.berita') }}" class="font-body text-[14px] font-semibold text-navy hover:underline">Semua Berita</a>
                </div>

                @php($featured = $news[0] ?? null)
                @if($featured)
                    <article class="bg-white border border-outline-variant rounded-md overflow-hidden flex flex-col">
                        <img src="{{ $featured['image'] }}" alt="{{ $featured['image_alt'] }}" loading="lazy" class="w-full aspect-video object-cover">
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                            <span class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full bg-terracotta-tint text-navy border border-terracotta/25 font-body text-[12px] font-semibold">{{ $featured['category'] }}</span>
                            <h3 class="font-display text-[18px] leading-[26px] font-semibold text-navy">
                                <a href="{{ route('public.berita.detail', $featured['slug']) }}" class="hover:underline">{{ $featured['title'] }}</a>
                            </h3>
                            <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">{{ $featured['excerpt'] }}</p>
                            <div class="pt-gutter-xs">
                                <a href="{{ route('public.berita.detail', $featured['slug']) }}" class="inline-flex items-center gap-gutter-xs font-body text-[14px] font-semibold text-navy hover:underline">
                                    <span>Baca Selengkapnya</span>
                                    <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @else
                    <div class="bg-white border border-outline-variant rounded-md p-gutter-xl flex flex-col items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-[28px] text-terracotta" aria-hidden="true">article</span>
                        <h3 class="font-display text-[18px] font-semibold text-navy">Belum ada berita terbit</h3>
                        <p class="font-body text-[14px] text-ink-muted">Informasi terbaru akan ditampilkan setelah diterbitkan melalui halaman pengelola.</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
                    @foreach (array_slice($news, 1, 2) as $item)
                        <x-public.card-berita :item="$item" layout="compact" />
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">Pengumuman Terbaru</h2>
                    <a href="{{ route('public.berita') }}#pengumuman" class="font-body text-[14px] font-semibold text-navy hover:underline">Semua Pengumuman</a>
                </div>

                <div class="bg-white border border-outline-variant rounded-md divide-y divide-outline-variant">
                    @foreach (array_slice($announcements, 0, 3) as $announcement)
                        <a
                            href="{{ route('public.berita.detail', $announcement['slug']) }}"
                            class="p-gutter-lg flex flex-col gap-gutter-xs hover:bg-terracotta-tint/50 transition-colors duration-150"
                        >
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $loop->first ? 'bg-terracotta text-navy-deep' : 'bg-beige-soft text-navy' }} font-body text-[12px] font-semibold">
                                    {{ $announcement['category'] }}
                                </span>
                                <span class="font-body text-[12px] text-ink-muted">{{ $announcement['type'] }}</span>
                            </div>
                            <h3 class="font-body text-[16px] font-semibold leading-[24px] text-navy">{{ $announcement['title'] }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Ajakan Form Minat --}}
    <x-public.cta-section
        eyebrow="Layanan Informasi Calon Mahasiswa"
        title="Formulir Minat Calon Mahasiswa"
        description="Tertarik melanjutkan studi vokasi di Politeknik Negeri Banjarmasin? Sampaikan minat program studi dan jalur seleksi Anda melalui formulir agar mendapatkan arahan awal informasi PMB."
        primaryLabel="Isi Form Minat"
        :primaryHref="route('public.form-minat')"
        secondaryLabel="Lihat Jalur Seleksi"
        :secondaryHref="route('public.jalur-seleksi')"
    />
</x-layouts.public>
