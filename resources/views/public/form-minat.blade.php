@php
    $d3Options = [];
    $d4Options = [];
    foreach ($programs as $program) {
        $degree = data_get($program, 'degree');
        $slug = data_get($program, 'slug', data_get($program, 'key'));
        $name = data_get($program, 'name');

        if ($degree === 'D3') {
            $d3Options[$slug] = 'D3 '.$name;
        } else {
            $d4Options[$slug] = 'D4 '.$name;
        }
    }

    $pathOptions = [];
    foreach ($paths as $path) {
        $pathOptions[$path['slug']] = $path['code'].' ('.$path['title'].')';
    }
    $pathOptions['konsultasi'] = 'Belum Menentukan / Ingin Konsultasi';
    $initialJson = json_encode($initial, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('formMinat', (initial) => ({
            ...initial,
            errors: {},
            submitted: false,

            validate() {
                const problems = {};

                if (this.nama_lengkap.trim().length < 3) {
                    problems.nama_lengkap = 'Nama lengkap wajib diisi minimal 3 karakter.';
                }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email.trim())) {
                    problems.email = 'Masukkan alamat email yang valid.';
                }
                if (this.whatsapp.replace(/\D/g, '').length < 9) {
                    problems.whatsapp = 'Masukkan nomor WhatsApp yang valid.';
                }
                if (this.asal_sekolah.trim() === '') {
                    problems.asal_sekolah = 'Asal sekolah wajib diisi.';
                }
                if (this.program_studi === '') {
                    problems.program_studi = 'Pilih program studi yang diminati.';
                }
                if (this.jalur_seleksi === '') {
                    problems.jalur_seleksi = 'Pilih jalur seleksi yang diminati.';
                }

                return problems;
            },

            submit(event) {
                this.errors = this.validate();

                if (Object.keys(this.errors).length > 0) {
                    event.preventDefault();
                    const firstField = Object.keys(this.errors)[0];
                    const element = document.getElementById(firstField);
                    if (element) {
                        element.focus();
                    }
                }
            },

            resetAll() {
                Object.keys(initial).forEach((key) => {
                    this[key] = initial[key];
                });
                this.errors = {};
                this.submitted = false;
            },
        }));
    });
</script>
@endpush

<x-layouts.public title="Form Minat Calon Mahasiswa">
    <div x-data="formMinat({{ $initialJson }})">
        <x-public.hero
            :breadcrumb="[['label' => 'Beranda', 'href' => route('public.home')], ['label' => 'Form Minat']]"
            badge="Layanan Informasi Calon Mahasiswa"
            eyebrow="Pendidikan Vokasi D3 & Sarjana Terapan"
            title="Form Minat Calon Mahasiswa"
            description="Tertarik melanjutkan studi vokasi di Politeknik Negeri Banjarmasin? Sampaikan minat program studi dan jalur seleksi Anda melalui formulir di bawah ini agar mendapatkan arahan awal informasi PMB."
            image="/images/hero_campus_vokasi.jpg"
            imageAlt="Mahasiswa pendidikan vokasi berkolaborasi dalam kegiatan praktik di Politeknik Negeri Banjarmasin"
            primaryLabel="Isi Formulir Sekarang"
            primaryHref="#formulir-minat"
            secondaryLabel="Lihat Program Studi"
            :secondaryHref="route('public.program-studi')"
        />

        {{-- Formulir Minat & Informasi Pendukung --}}
        <section id="formulir-minat" class="py-section-sm lg:py-section-md bg-beige border-b border-outline-variant scroll-mt-24">
            <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                {{-- Kolom Formulir (7 Kolom) --}}
                <div class="lg:col-span-7 bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl">
                    <div class="pb-gutter-lg border-b border-outline-variant flex flex-col gap-gutter-xs">
                        <h2 class="font-display text-[20px] leading-[28px] font-semibold text-navy">Data Minat Calon Mahasiswa</h2>
                        <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty">
                            Lengkapi data diri dan pilihan minat Anda dengan benar. Kolom bertanda <span class="text-terracotta font-bold">*</span> wajib diisi.
                        </p>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('public.form-minat.store') }}"
                        x-on:submit="submit($event)"
                        novalidate
                        class="pt-gutter-lg flex flex-col gap-gutter-lg"
                    >
                        @csrf
                        <x-public.form-input
                            name="nama_lengkap"
                            label="Nama Lengkap"
                            placeholder="Masukkan nama lengkap sesuai identitas"
                            autocomplete="name"
                            required
                            model="nama_lengkap"
                        />

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                            <x-public.form-input
                                name="email"
                                label="Email"
                                type="email"
                                placeholder="Masukkan alamat email aktif"
                                autocomplete="email"
                                inputmode="email"
                                icon="mail"
                                required
                                model="email"
                            />

                            <x-public.form-input
                                name="whatsapp"
                                label="Nomor WhatsApp"
                                type="tel"
                                placeholder="Masukkan nomor WhatsApp aktif"
                                autocomplete="tel"
                                inputmode="tel"
                                icon="call"
                                required
                                model="whatsapp"
                            />
                        </div>

                        <x-public.form-input
                            name="asal_sekolah"
                            label="Asal Sekolah"
                            placeholder="Masukkan nama SMA, SMK, atau MA asal"
                            required
                            model="asal_sekolah"
                        />

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                            <x-public.form-select
                                name="program_studi"
                                label="Program Studi yang Diminati"
                                placeholder="Pilih program studi"
                                :groups="['Jenjang Diploma 3 (D3)' => $d3Options, 'Jenjang Sarjana Terapan (D4)' => $d4Options]"
                                required
                                model="program_studi"
                            />

                            <x-public.form-select
                                name="jalur_seleksi"
                                label="Jalur Seleksi yang Diminati"
                                placeholder="Pilih jalur seleksi"
                                :options="$pathOptions"
                                required
                                model="jalur_seleksi"
                            />
                        </div>

                        <x-public.form-textarea
                            name="pesan"
                            label="Pesan atau Pertanyaan Tambahan"
                            placeholder="Tuliskan pertanyaan seputar program studi, jalur seleksi, atau informasi PMB yang ingin Anda ketahui"
                            :rows="4"
                            model="pesan"
                        >
                            <span class="font-body text-[12px] text-ink-muted">(Opsional)</span>
                        </x-public.form-textarea>

                        <div
                            x-show="Object.keys(errors).length > 0"
                            x-cloak
                            role="alert"
                            class="rounded-md bg-terracotta-tint border border-terracotta p-gutter-md flex items-start gap-gutter-sm"
                        >
                            <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">error</span>
                            <div class="flex flex-col gap-gutter-xs">
                                <p class="font-body text-[12px] font-semibold text-navy">Mohon periksa kembali isian Anda:</p>
                                <ul class="list-disc pl-4 flex flex-col gap-gutter-xs">
                                    <template x-for="(message, field) in errors" :key="field">
                                        <li x-text="message" class="font-body text-[12px] text-navy"></li>
                                    </template>
                                </ul>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div
                                role="alert"
                                class="rounded-md bg-terracotta-tint border border-terracotta p-gutter-md flex items-start gap-gutter-sm"
                            >
                                <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">error</span>
                                <div class="flex flex-col gap-gutter-xs">
                                    <p class="font-body text-[12px] font-semibold text-navy">Mohon periksa kembali isian Anda:</p>
                                    <ul class="list-disc pl-4 flex flex-col gap-gutter-xs">
                                        @foreach ($errors->all() as $message)
                                            <li class="font-body text-[12px] text-navy">{{ $message }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <div class="pt-gutter-sm border-t border-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                            <span class="font-body text-[12px] text-ink-muted" data-design-text-token="body-sm">
                                Kolom bertanda <span class="text-navy font-semibold">*</span> wajib diisi.
                            </span>
                            <x-public.button variant="terracotta" type="submit" icon="send">
                                Kirim Form Minat
                            </x-public.button>
                        </div>
                    </form>

                    {{-- Konfirmasi setelah data benar-benar tersimpan --}}
                    @if (session('success'))
                        <div
                            role="status"
                            aria-live="polite"
                            class="pt-gutter-lg pb-gutter-md flex flex-col items-start gap-gutter-md"
                        >
                            <div class="w-12 h-12 rounded-full bg-terracotta-tint border border-terracotta/40 flex items-center justify-center">
                                <span class="material-symbols-outlined text-[26px] text-terracotta" aria-hidden="true">check_circle</span>
                            </div>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-display text-[20px] leading-[28px] font-semibold text-navy">Form Minat Berhasil Dikirim</h3>
                                <p class="font-body text-[14px] leading-[22px] text-ink-muted text-pretty max-w-xl">
                                    {{ session('success') }}
                                </p>
                            </div>
                            <div class="pt-gutter-sm flex flex-wrap items-center gap-gutter-md">
                                <a
                                    href="{{ route('public.form-minat') }}"
                                    class="inline-flex items-center justify-center gap-gutter-xs bg-navy text-offwhite px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:opacity-95 transition-colors duration-150"
                                >
                                    Isi Form Minat Lainnya
                                </a>
                                <x-public.button variant="secondary" :href="route('public.jalur-seleksi')">
                                    Lihat Jalur Seleksi
                                </x-public.button>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Kolom Informasi Pendukung --}}
                <aside class="lg:col-span-5 flex flex-col gap-gutter-lg">
                    <div class="bg-white border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm">
                            <div class="w-10 h-10 rounded bg-navy text-offwhite flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">info</span>
                            </div>
                            <h2 class="font-display text-[18px] leading-[26px] font-semibold text-navy">Informasi Pendukung</h2>
                        </div>

                        <div class="flex flex-col gap-gutter-md divide-y divide-outline-variant">
                            <div class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">assignment_turned_in</span>
                                <div class="flex flex-col gap-gutter-xs">
                                    <h3 class="font-body text-[14px] font-semibold text-navy">Tujuan Pengisian Data</h3>
                                    <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">
                                        Data yang Anda isi digunakan untuk membantu penyampaian informasi penerimaan mahasiswa baru sesuai minat program studi dan jalur seleksi.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-gutter-md flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">fact_check</span>
                                <div class="flex flex-col gap-gutter-xs">
                                    <h3 class="font-body text-[14px] font-semibold text-navy">Ketentuan Pengisian</h3>
                                    <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">
                                        Kolom bertanda bintang (<span class="font-semibold text-navy">*</span>) wajib diisi sebelum formulir dikirim. Pastikan email dan nomor WhatsApp aktif agar mudah dihubungi.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-gutter-md flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">explore</span>
                                <div class="flex flex-col gap-gutter-xs">
                                    <h3 class="font-body text-[14px] font-semibold text-navy">Rujukan Halaman Terkait</h3>
                                    <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">
                                        Anda dapat meninjau kembali pilihan program studi atau gambaran jalur seleksi terlebih dahulu sebelum mengirimkan formulir.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-beige-soft border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-sm">
                        <h3 class="font-display text-[18px] leading-[26px] font-semibold text-navy">Belum Yakin Memilih?</h3>
                        <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">
                            Pelajari kembali daftar program studi, fasilitas kampus, serta kabar terbaru seputar PMB Poliban.
                        </p>
                        <div class="pt-gutter-xs flex flex-col gap-gutter-xs">
                            <a href="{{ route('public.program-studi') }}" class="inline-flex items-center justify-between px-gutter-md py-2.5 rounded bg-white border border-outline-variant hover:border-terracotta font-body text-[12px] font-semibold text-navy transition-colors duration-150">
                                <span>Jelajahi Program Studi D3 &amp; D4</span>
                                <span class="material-symbols-outlined text-[16px] text-terracotta" aria-hidden="true">arrow_forward</span>
                            </a>
                            <a href="{{ route('public.jalur-seleksi') }}" class="inline-flex items-center justify-between px-gutter-md py-2.5 rounded bg-white border border-outline-variant hover:border-terracotta font-body text-[12px] font-semibold text-navy transition-colors duration-150">
                                <span>Lihat Jalur Seleksi PMB</span>
                                <span class="material-symbols-outlined text-[16px] text-terracotta" aria-hidden="true">arrow_forward</span>
                            </a>
                            <a href="{{ route('public.fasilitas') }}" class="inline-flex items-center justify-between px-gutter-md py-2.5 rounded bg-white border border-outline-variant hover:border-terracotta font-body text-[12px] font-semibold text-navy transition-colors duration-150">
                                <span>Kenali Fasilitas Kampus</span>
                                <span class="material-symbols-outlined text-[16px] text-terracotta" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </div>
</x-layouts.public>
