<x-layouts.public title="Profil Institusi">
    <x-public.hero
        badge="Profil Institusi"
        eyebrow="Pendidikan Tinggi Vokasi di Kalimantan Selatan"
        title="Mengenal Politeknik Negeri Banjarmasin"
        description="Politeknik Negeri Banjarmasin menyelenggarakan pendidikan tinggi vokasi yang menekankan penguasaan keterampilan terapan, pembelajaran berbasis praktik, dan kesiapan berkontribusi di dunia kerja."
        image="/images/fasilitas_area_kampus.jpg"
        imageAlt="Lingkungan kampus hijau dan gedung akademik"
        primaryLabel="Tentang Institusi"
        :primaryHref="route('public.profil', '#tentang-institusi')"
        secondaryLabel="Visi & Misi"
        :secondaryHref="route('public.profil', '#visi-misi')"
    />

    {{-- Tentang Institusi --}}
    <section id="tentang-institusi" class="py-section-sm lg:py-section-md bg-beige-soft border-b border-outline-variant scroll-mt-24">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <x-public.badge variant="tint">Gambaran Umum</x-public.badge>
                <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Tentang Politeknik Negeri Banjarmasin</h2>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                    Politeknik Negeri Banjarmasin (Poliban) merupakan perguruan tinggi negeri penyelenggara pendidikan vokasi di Kota Banjarmasin, Kalimantan Selatan. Institusi ini berfokus pada pengembangan kompetensi terapan pada bidang rekayasa maupun tata niaga.
                </p>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                    Melalui jenjang Diploma 3 dan Sarjana Terapan, mahasiswa dibimbing untuk menguasai dasar keilmuan sekaligus keterampilan teknis yang relevan dengan kebutuhan dunia usaha, dunia industri, dan sektor pelayanan publik.
                </p>
            </div>

            <div class="lg:col-span-6 grid grid-cols-1 gap-gutter-md">
                @php
                    $profilPoin = [
                        ['icon' => 'account_balance', 'title' => 'Perguruan Tinggi Vokasi Negeri', 'text' => 'Menyelenggarakan jalur pendidikan tinggi yang berorientasi pada kecakapan kerja dan keahlian terapan.'],
                        ['icon' => 'category', 'title' => 'Bidang Rekayasa & Tata Niaga', 'text' => 'Mencakup kelompok program studi teknik sipil, mesin, elektro, informatika, akuntansi, dan administrasi bisnis.'],
                        ['icon' => 'location_on', 'title' => 'Berlokasi di Banjarmasin', 'text' => 'Kampus utama berada di kawasan Kayutangi, Banjarmasin, yang mudah diakses oleh mahasiswa dari berbagai daerah.'],
                    ];
                @endphp
                @foreach ($profilPoin as $poin)
                    <div class="bg-white border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
                        <div class="w-10 h-10 rounded bg-terracotta-tint border border-terracotta/30 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px] text-terracotta" aria-hidden="true">{{ $poin['icon'] }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-body text-[16px] font-semibold text-navy">{{ $poin['title'] }}</h3>
                            <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">{{ $poin['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Visi dan Misi --}}
    <section id="visi-misi" class="py-section-sm lg:py-section-md bg-beige border-b border-outline-variant scroll-mt-24">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs max-w-2xl">
                <x-public.badge variant="navy">Arah Pengembangan Institusi</x-public.badge>
                <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Visi dan Misi</h2>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                    Ruang ini disiapkan untuk menampilkan naskah visi dan misi institusi. Pada tahap pengembangan frontend, naskah resmi belum dimuat; pilar berikut menggambarkan fokus umum pendidikan vokasi sebagai panduan tampilan.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
                <article class="lg:col-span-5 bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm">
                            <div class="w-10 h-10 rounded bg-navy text-offwhite flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                            </div>
                            <h3 class="font-display text-[24px] leading-[32px] font-semibold text-navy">Visi Institusi</h3>
                        </div>
                        <blockquote class="border-l-4 border-terracotta pl-gutter-md py-gutter-xs font-body text-[16px] leading-[26px] text-navy text-pretty">
                            Menjadi perguruan tinggi vokasi yang andal dalam membangun kompetensi terapan, inovasi, dan kesiapan kerja mahasiswa bagi pembangunan daerah dan nasional.
                        </blockquote>
                    </div>
                    <span class="font-body text-[12px] text-ink-muted">
                        Rumusan ilustratif untuk keperluan tampilan; naskah resmi mengacu pada dokumen institusi.
                    </span>
                </article>

                <article class="lg:col-span-7 bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm">
                            <div class="w-10 h-10 rounded bg-terracotta-tint border border-terracotta/30 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px] text-terracotta" aria-hidden="true">flag</span>
                            </div>
                            <h3 class="font-display text-[24px] leading-[32px] font-semibold text-navy">Misi Institusi</h3>
                        </div>
                        <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                            Pilar pengembangan berikut menjadi gambaran umum arah kegiatan vokasi sebelum naskah misi resmi ditampilkan pada portal ini:
                        </p>
                        <ul class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-xs">
                            @php
                                $misi = [
                                    ['01', 'Pendidikan Vokasi', 'Penyelenggaraan pembelajaran terapan yang terstruktur.'],
                                    ['02', 'Penelitian Terapan', 'Pengembangan inovasi yang bermanfaat bagi masyarakat.'],
                                    ['03', 'Pengabdian Masyarakat', 'Kontribusi keahlian bagi lingkungan dan daerah.'],
                                ];
                            @endphp
                            @foreach ($misi as [$nomor, $judul, $keterangan])
                                <li class="bg-beige-soft border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                                    <span class="font-mono text-[13px] text-navy font-medium">{{ $nomor }}</span>
                                    <span class="font-body text-[14px] font-semibold text-navy">{{ $judul }}</span>
                                    <span class="font-body text-[12px] leading-[18px] text-ink-muted">{{ $keterangan }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <span class="font-body text-[12px] text-ink-muted">
                        Naskah lengkap akan diperbarui melalui pengelola konten pada tahap backend.
                    </span>
                </article>
            </div>
        </div>
    </section>

    {{-- Pendidikan Vokasi --}}
    <section id="pendidikan-vokasi" class="py-section-sm lg:py-section-md bg-offwhite border-b border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6">
                <figure class="rounded-lg overflow-hidden border border-outline-variant bg-beige-soft p-gutter-sm">
                    <img
                        src="/images/prodi_mesin.jpg"
                        alt="Mahasiswa pendidikan vokasi melakukan pembelajaran praktik di bengkel"
                        loading="lazy"
                        class="w-full aspect-[4/3] object-cover rounded-md"
                    >
                </figure>
            </div>
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <x-public.badge variant="tint">Pendekatan Pembelajaran</x-public.badge>
                <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Pendidikan Vokasi &amp; Pembelajaran Berbasis Praktik</h2>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                    Pendidikan vokasi memadukan pemahaman konsep di ruang kelas dengan latihan keterampilan langsung di laboratorium, studio, dan bengkel kerja. Pendekatan ini dirancang agar mahasiswa terbiasa bekerja dengan standar operasional dan alat yang digunakan di dunia profesional.
                </p>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                    Selain kegiatan praktikum, pembelajaran berbasis proyek dan program magang menjadi bagian penting dalam membangun pengalaman kerja nyata sebelum lulus.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-xs">
                    <div class="bg-beige-soft border border-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">precision_manufacturing</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-body text-[14px] font-semibold text-navy">Praktik Laboratorium</span>
                            <span class="font-body text-[12px] leading-[18px] text-ink-muted">Penguasaan alat, simulasi, dan pengujian teknis terarah.</span>
                        </div>
                    </div>
                    <div class="bg-beige-soft border border-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">work</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-body text-[14px] font-semibold text-navy">Pengalaman Industri</span>
                            <span class="font-body text-[12px] leading-[18px] text-ink-muted">Pembelajaran proyek dan magang untuk kesiapan kerja.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-public.cta-section
        eyebrow="Langkah Selanjutnya"
        title="Kenali Program Studi & Jalur Seleksi Poliban"
        description="Temukan program studi jenjang Diploma 3 dan Sarjana Terapan yang sesuai dengan minat Anda, serta pelajari pilihan jalur seleksi penerimaan mahasiswa baru yang tersedia."
        primaryLabel="Lihat Program Studi"
        :primaryHref="route('public.program-studi')"
        secondaryLabel="Lihat Jalur Seleksi"
        :secondaryHref="route('public.jalur-seleksi')"
    />
</x-layouts.public>
