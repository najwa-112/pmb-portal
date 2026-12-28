<x-layouts.public title="Fasilitas Kampus">
    <div x-data="{ facilities: @js($facilities), active: null }" x-on:open-facility.window="active = facilities[$event.detail]" x-on:keydown.escape.window="active = null">
        <x-public.hero
            badge="Lingkungan Belajar Kampus Poliban"
            eyebrow="Sarana Pembelajaran & Praktik Vokasi"
            title="Fasilitas Kampus"
            description="Kenali berbagai sarana pembelajaran, ruang praktik, laboratorium, serta area pendukung aktivitas mahasiswa yang menunjang pendidikan vokasi di Politeknik Negeri Banjarmasin."
            image="/images/fasilitas_area_kampus.jpg"
            imageAlt="Area kampus hijau dan gedung akademik"
            primaryLabel="Jelajahi Daftar Fasilitas"
            :primaryHref="route('public.fasilitas', '#daftar-fasilitas')"
            secondaryLabel="Fasilitas Mahasiswa"
            :secondaryHref="route('public.fasilitas', '#fasilitas-mahasiswa')"
        />

        {{-- Pengenalan --}}
        <section class="py-section-sm lg:py-section-md bg-beige-soft border-b border-outline-variant">
            <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-5 flex flex-col gap-gutter-sm">
                    <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy text-balance">Menunjang Pembelajaran Praktik Vokasi</h2>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                        Sebagai institusi pendidikan tinggi vokasi, kegiatan perkuliahan memadukan pembelajaran teori di kelas dengan praktik langsung di bengkel dan laboratorium terpadu untuk membangun kesiapan kerja mahasiswa.
                    </p>
                </div>
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-stretch">
                    @php
                        $keunggulan = [
                            ['icon' => 'architecture', 'title' => 'Ruang Belajar Terstruktur', 'text' => 'Ruang kuliah dan diskusi yang mendukung pembelajaran interaktif.'],
                            ['icon' => 'precision_manufacturing', 'title' => 'Sarana Praktik Industri', 'text' => 'Bengkel kerja dan laboratorium sesuai bidang rekayasa dan tata niaga.'],
                            ['icon' => 'park', 'title' => 'Area Kampus Nyaman', 'text' => 'Lingkungan terbuka hijau dan fasilitas penunjang aktivitas mahasiswa.'],
                        ];
                    @endphp
                    @foreach ($keunggulan as $item)
                        <div class="h-full bg-white border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                            <span class="material-symbols-outlined text-[22px] text-terracotta" aria-hidden="true">{{ $item['icon'] }}</span>
                            <h3 class="font-body text-[14px] font-semibold text-navy">{{ $item['title'] }}</h3>
                            <p class="font-body text-[12px] leading-[18px] text-ink-muted">{{ $item['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Daftar Fasilitas --}}
        <section id="daftar-fasilitas" class="py-section-sm lg:py-section-md bg-beige border-b border-outline-variant scroll-mt-24">
            <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Daftar Fasilitas Akademik &amp; Kampus</h2>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                        Beragam fasilitas pendukung kegiatan perkuliahan, praktikum, dan aktivitas mahasiswa di lingkungan kampus. Pilih “Lihat Informasi” untuk membaca keterangan tambahan.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($facilities as $index => $facility)
                        @if($facility['featured'])
                            <x-public.card-fasilitas :facility="$facility" featured interactive :index="$index" />
                        @endif
                    @endforeach
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($facilities as $index => $facility)
                        @unless($facility['featured'])
                            <x-public.card-fasilitas :facility="$facility" interactive :index="$index" />
                        @endunless
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Fasilitas Mahasiswa --}}
        <section id="fasilitas-mahasiswa" class="py-section-sm lg:py-section-md bg-offwhite border-b border-outline-variant scroll-mt-24">
            <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                    <x-public.badge variant="tint">Kehidupan Kampus</x-public.badge>
                    <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Fasilitas Pendukung Kegiatan Mahasiswa</h2>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                        Selain kegiatan perkuliahan, mahasiswa dapat mengembangkan minat, bakat, kepemimpinan, serta kegiatan sosial melalui sarana penunjang kemahasiswaan yang tersedia di lingkungan kampus.
                    </p>
                </div>

                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
                    @foreach ($studentFacilities as $item)
                        <div class="h-full bg-beige-soft border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                            <span class="material-symbols-outlined text-[24px] text-terracotta" aria-hidden="true">{{ $item['icon'] }}</span>
                            <h3 class="font-body text-[16px] font-semibold text-navy">{{ $item['title'] }}</h3>
                            <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">{{ $item['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <x-public.cta-section
            eyebrow="Siap Memulai Pendidikan Vokasi?"
            title="Kenali Program Studi & Daftarkan Minat Anda"
            description="Jelajahi daftar program studi jenjang D3 dan D4 yang sesuai dengan minat Anda, atau sampaikan minat melalui Form Minat Calon Mahasiswa untuk được mengarahkan pada informasi PMB awal."
            primaryLabel="Lihat Program Studi"
            :primaryHref="route('public.program-studi')"
            secondaryLabel="Isi Form Minat"
            :secondaryHref="route('public.form-minat')"
        />

        {{-- Modal Detail Fasilitas (Alpine.js) --}}
        <div
            x-show="active !== null"
            x-cloak
            x-transition.opacity
            x-on:click.self="active = null"
            role="dialog"
            aria-modal="true"
            aria-labelledby="facility-modal-title"
            class="fixed inset-0 z-50 bg-navy-deep/60 flex items-center justify-center p-gutter-md"
        >
            <div class="bg-white border border-outline-variant rounded-lg max-w-xl w-full overflow-hidden shadow-xl" x-show="active !== null">
                <template x-if="active">
                    <div>
                        <img x-bind:src="active.image" x-bind:alt="active.image_alt" class="w-full aspect-video object-cover">
                        <div class="p-gutter-lg flex flex-col gap-gutter-md">
                            <div class="flex items-start justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-xs">
                                    <span x-text="active.category" class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full bg-terracotta-tint text-navy border border-terracotta/25 font-body text-[12px] font-semibold"></span>
                                    <h3 id="facility-modal-title" x-text="active.title" class="font-display text-[24px] leading-[32px] font-semibold text-navy"></h3>
                                </div>
                                <button type="button" @click="active = null" aria-label="Tutup informasi fasilitas" class="w-9 h-9 rounded bg-beige-soft text-navy flex items-center justify-center hover:bg-beige focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-terracotta shrink-0">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                                </button>
                            </div>
                            <p x-text="active.description" class="font-body text-[14px] leading-[22px] text-ink-muted"></p>
                            <p x-text="active.detail" class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty border-l-2 border-terracotta pl-gutter-md"></p>
                            <div class="pt-gutter-sm border-t border-outline-variant flex justify-end">
                                <button type="button" @click="active = null" class="inline-flex items-center justify-center bg-navy text-offwhite px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:opacity-95">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</x-layouts.public>
