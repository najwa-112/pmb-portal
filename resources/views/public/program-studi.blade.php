<x-layouts.public title="Program Studi">
    <x-public.page-header
        :breadcrumb="[['label' => 'Beranda', 'href' => route('public.home')], ['label' => 'Program Studi']]"
        badge="Pilihan Pendidikan Vokasi"
        eyebrow="Bidang Rekayasa & Tata Niaga"
        title="Program Studi"
        description="Jelajahi pilihan program studi vokasi jenjang Diploma 3 (D3) dan Sarjana Terapan (D4) yang dirancang untuk membangun keterampilan praktik serta kesiapan berkarier di dunia industri."
        primaryLabel="Jenjang Diploma 3 (D3)"
        :primaryHref="route('public.program-studi', '#jenjang-d3')"
        secondaryLabel="Jenjang Sarjana Terapan (D4)"
        :secondaryHref="route('public.program-studi', '#jenjang-d4')"
    >
        <x-slot:aside>
            <div class="grid grid-cols-2 gap-gutter-md">
                <div class="bg-beige-soft border border-terracotta/40 rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                    <span class="font-mono text-[13px] leading-[20px] text-navy font-medium tabular-nums">JENJANG D3</span>
                    <span class="font-body text-[14px] font-semibold text-ink-muted">Diploma 3</span>
                </div>
                <div class="bg-beige-soft border border-terracotta/40 rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                    <span class="font-mono text-[13px] leading-[20px] text-navy font-medium tabular-nums">JENJANG D4</span>
                    <span class="font-body text-[14px] font-semibold text-ink-muted">Sarjana Terapan</span>
                </div>
            </div>
        </x-slot:aside>
    </x-public.page-header>

    {{-- Jenjang D3 --}}
    <section id="jenjang-d3" class="py-section-sm lg:py-section-md bg-beige border-b border-outline-variant scroll-mt-24">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs max-w-2xl">
                <div class="flex items-center gap-gutter-sm">
                    <x-public.badge variant="terracotta">Diploma 3</x-public.badge>
                    <span class="font-mono text-[13px] text-ink-muted tabular-nums">6 Semester</span>
                </div>
                <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Program Studi Jenjang D3</h2>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                    Berfokus pada penguasaan keterampilan teknis operasional, praktik bengkel dan laboratorium, serta pengalaman magang industri.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($d3Programs as $program)
                    <x-public.card-prodi :program="$program" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Jenjang D4 --}}
    <section id="jenjang-d4" class="py-section-sm lg:py-section-md bg-offwhite border-b border-outline-variant scroll-mt-24">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs max-w-2xl">
                <div class="flex items-center gap-gutter-sm">
                    <x-public.badge variant="navy">Sarjana Terapan (D4)</x-public.badge>
                    <span class="font-mono text-[13px] text-ink-muted tabular-nums">8 Semester</span>
                </div>
                <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[32px] lg:leading-[40px] text-navy text-balance">Program Studi Jenjang D4</h2>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                    Pendidikan vokasi setara sarjana yang memadukan penguasaan praktik terapan, perancangan sistem, dan analisis manajerial.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($d4Programs as $program)
                    <x-public.card-prodi :program="$program" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Panduan Memilih --}}
    <section id="panduan-memilih" class="py-section-sm lg:py-section-md bg-beige-soft border-b border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs max-w-2xl">
                <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">Mengenal Pilihan Program Studi</h2>
                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                    Panduan singkat berikut membantu calon mahasiswa memahami perbedaan jenjang pendidikan vokasi serta bidang keahlian sebelum menentukan pilihan.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @php
                    $panduan = [
                        ['icon' => 'workspace_premium', 'title' => 'Perbedaan Jenjang D3 & D4', 'text' => 'Program Diploma 3 ditempuh selama 6 semester untuk keahlian teknis praktis, sedangkan Sarjana Terapan (D4) ditempuh selama 8 semester dengan pendalaman rekayasa dan manajerial.'],
                        ['icon' => 'engineering', 'title' => 'Bidang Rekayasa & Tata Niaga', 'text' => 'Kelompok Rekayasa berfokus pada teknik sipil, mesin, elektro, dan informatika, sedangkan Tata Niaga mencakup akuntansi, keuangan, serta administrasi bisnis.'],
                        ['icon' => 'fact_check', 'title' => 'Keselarasan Minat & Persyaratan', 'text' => 'Calon mahasiswa disarankan menyesuaikan pilihan program studi dengan minat, latar belakang pendidikan, serta ketentuan yang berlaku pada masing-masing jalur seleksi.'],
                    ];
                @endphp
                @foreach ($panduan as $item)
                    <div class="h-full bg-white border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                        <span class="material-symbols-outlined text-[24px] text-terracotta" aria-hidden="true">{{ $item['icon'] }}</span>
                        <h3 class="font-body text-[16px] font-semibold text-navy">{{ $item['title'] }}</h3>
                        <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-public.cta-section
        eyebrow="Langkah Pendaftaran PMB"
        title="Sudah Menemukan Program Studi Pilihan Anda?"
        description="Pelajari jalur seleksi yang tersedia untuk mendaftar ke program studi pilihan Anda, atau isi Form Minat Calon Mahasiswa untuk menyampaikan pertanyaan seputar pilihan studi."
        primaryLabel="Lihat Jalur Seleksi"
        :primaryHref="route('public.jalur-seleksi')"
        secondaryLabel="Isi Form Minat"
        :secondaryHref="route('public.form-minat')"
    />
</x-layouts.public>
