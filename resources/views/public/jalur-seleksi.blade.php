@php
    $pathCodes = array_values(array_filter(array_column($paths, 'code'), fn ($code) => filled($code)));
    $pathLabel = $pathCodes === []
        ? 'Belum ada jalur dipublikasikan'
        : (count($pathCodes) === 1
            ? $pathCodes[0]
            : implode(', ', array_slice($pathCodes, 0, -1)).' & '.end($pathCodes));
@endphp

<x-layouts.public title="Jalur Seleksi">
    <x-public.page-header
        :breadcrumb="[['label' => 'Beranda', 'href' => route('public.home')], ['label' => 'Jalur Seleksi']]"
        badge="Informasi Jalur Seleksi"
        eyebrow="Pendidikan Vokasi D3 & Sarjana Terapan (D4)"
        title="Jalur Seleksi Penerimaan Mahasiswa Baru"
        description="Kenali pilihan jalur penerimaan mahasiswa baru beserta gambaran persiapan dan mekanismenya sebelum menentukan pilihan program studi. Ketentuan yang bersifat final mengacu pada pengumuman resmi institusi."
    >
        <x-slot:aside>
            <div class="grid grid-cols-2 gap-gutter-md">
                <div class="bg-beige-soft border border-terracotta/40 rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                    <span class="font-mono text-[13px] leading-[20px] text-navy font-medium tabular-nums">{{ str_pad((string) count($paths), 2, '0', STR_PAD_LEFT) }} JALUR</span>
                    <span class="font-body text-[14px] font-semibold text-ink-muted">{{ $pathLabel }}</span>
                </div>
                <div class="bg-beige-soft border border-terracotta/40 rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                    <span class="font-mono text-[13px] leading-[20px] text-navy font-medium tabular-nums">D3 &amp; D4</span>
                    <span class="font-body text-[14px] font-semibold text-ink-muted">Vokasi &amp; Terapan</span>
                </div>
            </div>
        </x-slot:aside>
    </x-public.page-header>

    {{-- Daftar Jalur Seleksi --}}
    <section id="daftar-jalur" class="py-section-sm lg:py-section-md bg-beige border-b border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Pilihan Jalur Seleksi</h2>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                        Setiap jalur memiliki gambaran persiapan serta alur evaluasi yang berbeda. Buka “Detail Tahapan” pada kartu untuk melihat urutan proses umum.
                    </p>
                </div>
                <a href="#informasi-seleksi" class="inline-flex items-center gap-gutter-xs font-body text-[14px] font-semibold text-navy hover:underline shrink-0">
                    <span>Lihat Informasi Seleksi</span>
                    <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_downward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($paths as $path)
                    <x-public.card-jalur :path="$path" full />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Informasi Penting & Pengumuman Seleksi --}}
    <section id="informasi-seleksi" class="py-section-sm lg:py-section-md bg-offwhite">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">Informasi Penting &amp; Alur Persiapan</h2>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                        Ringkasan tahapan umum agar calon mahasiswa dapat mempersiapkan diri sejak awal. Jadwal dan ketentuan teknis diumumkan melalui kanal resmi institusi.
                    </p>
                </div>

                <div class="bg-white border border-outline-variant rounded-md divide-y divide-outline-variant">
                    @php
                        $tahapan = [
                            ['icon' => 'explore', 'title' => 'Pemetaan Minat & Pengenalan Jalur', 'text' => 'Menelaah perbedaan jalur seleksi serta kesesuaian program studi dengan minat dan latar belakang pendidikan.'],
                            ['icon' => 'assignment_turned_in', 'title' => 'Penyiapan Data & Dokumen Pendukung', 'text' => 'Menyiapkan identitas, data akademik, dan berkas yang diminta sesuai ketentuan pada jalur pilihan.'],
                            ['icon' => 'fact_check', 'title' => 'Pelaksanaan Pendaftaran & Evaluasi', 'text' => 'Mengikuti alur pendaftaran dan evaluasi sesuai mekanisme jalur nasional maupun jalur mandiri.'],
                            ['icon' => 'campaign', 'title' => 'Pengumuman Hasil', 'text' => 'Memantau pengumuman hasil seleksi melalui kanal informasi resmi yang ditetapkan institusi.'],
                        ];
                    @endphp
                    @foreach ($tahapan as $item)
                        <div class="p-gutter-lg flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">{{ $item['icon'] }}</span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-body text-[16px] font-semibold text-navy">{{ $item['title'] }}</h3>
                                <p class="font-body text-[12px] leading-[18px] text-ink-muted">{{ $item['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="bg-beige-soft border border-terracotta/30 rounded-md p-gutter-md flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">info</span>
                    <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">
                        Pastikan data identitas, rapor, dan bukti kelulusan sesuai dengan ketentuan program studi tujuan. Rujuk pengumuman resmi institusi untuk rincian dokumen, jadwal, dan persyaratan yang berlaku.
                    </p>
                </div>
            </div>

            <div id="pengumuman" class="lg:col-span-5 flex flex-col gap-gutter-lg scroll-mt-24">
                <div class="flex items-end justify-between gap-gutter-md">
                    <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">Pengumuman Seleksi</h2>
                    <a href="{{ route('public.berita') }}#pengumuman" class="font-body text-[14px] font-semibold text-navy hover:underline">Semua Pengumuman</a>
                </div>

                <div class="bg-white border border-outline-variant rounded-md divide-y divide-outline-variant">
                    @foreach (array_slice($announcements, 0, 3) as $announcement)
                        <a
                            href="{{ route('public.berita.detail', $announcement['slug']) }}"
                            class="p-gutter-lg flex flex-col gap-gutter-xs hover:bg-terracotta-tint/50 transition-colors duration-150"
                        >
                            <span class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full {{ $loop->first ? 'bg-terracotta text-navy-deep' : 'bg-beige-soft text-navy' }} font-body text-[12px] font-semibold">
                                {{ $announcement['category'] }}
                            </span>
                            <h3 class="font-body text-[16px] font-semibold leading-[24px] text-navy">{{ $announcement['title'] }}</h3>
                            <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">{{ $announcement['excerpt'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-public.cta-section
        eyebrow="Konsultasi & Informasi Pendaftaran"
        title="Masih Menentukan Jalur Seleksi atau Program Studi?"
        description="Isi Form Minat Calon Mahasiswa untuk menyampaikan jalur dan program studi yang Anda minati, serta mengajukan pertanyaan awal seputar informasi PMB Poliban."
        primaryLabel="Isi Form Minat Sekarang"
        :primaryHref="route('public.form-minat')"
        secondaryLabel="Kembali ke Beranda"
        :secondaryHref="route('public.home')"
    />
</x-layouts.public>
