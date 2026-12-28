@php
    $items = \App\Support\PublicContent::navigation();
@endphp

<footer class="bg-navy text-offwhite py-section-sm lg:py-section-md border-t border-offwhite/15">
    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
            <div class="md:col-span-5 flex flex-col gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                    <div class="w-10 h-10 rounded bg-beige text-navy flex items-center justify-center">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display text-[18px] leading-tight font-semibold">PMB Poliban</span>
                        <span class="font-body text-[12px] leading-tight text-offwhite/80">Politeknik Negeri Banjarmasin</span>
                    </div>
                </div>
                <p class="font-body text-[14px] leading-[22px] text-offwhite/85 max-w-sm text-pretty">
                    Portal informasi Penerimaan Mahasiswa Baru pendidikan vokasi jenjang Diploma 3 dan Sarjana Terapan.
                </p>
                <p class="font-body text-[12px] leading-[18px] text-offwhite/80">
                    Jl. Brigjen H. Hasan Basri, Kayutangi, Banjarmasin, Kalimantan Selatan 70123
                </p>
            </div>

            <div class="md:col-span-4 flex flex-col gap-gutter-sm">
                <h2 class="font-body text-[14px] font-semibold text-beige">Navigasi Halaman</h2>
                <div class="grid grid-cols-2 gap-gutter-xs gap-y-2">
                    @foreach ($items as $item)
                        <a
                            href="{{ route('public.'.$item['route']) }}"
                            class="font-body text-[12px] leading-[18px] text-offwhite/85 hover:text-offwhite hover:underline"
                        >{{ $item['label'] }}</a>
                    @endforeach
                    <a
                        href="{{ route('public.form-minat') }}"
                        class="font-body text-[12px] leading-[18px] text-offwhite/85 hover:text-offwhite hover:underline"
                    >Form Minat</a>
                </div>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                <h2 class="font-body text-[14px] font-semibold text-beige">Kontak &amp; Pengelola</h2>
                <span class="font-body text-[12px] leading-[18px] text-offwhite/85">Layanan Daring: Melalui Form Minat PMB</span>
                <span class="font-body text-[12px] leading-[18px] text-offwhite/85">Pusat Informasi: Kampus Utama Kayutangi</span>
                <span class="font-body text-[12px] leading-[18px] text-offwhite/85">Rujukan Ketentuan: Kanal Resmi Institusi</span>
                <p class="pt-gutter-xs font-body text-[12px] leading-[18px] text-offwhite/70 text-pretty">
                    Situs ini dikembangkan sebagai materi tugas UAS Desain Web dan bukan merupakan situs resmi institusi.
                </p>
            </div>
        </div>

        <div class="pt-gutter-lg border-t border-offwhite/15 flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
            <span class="font-body text-[12px] text-offwhite/80">&copy; {{ date('Y') }} PMB Poliban — Politeknik Negeri Banjarmasin</span>
            <span class="font-body text-[12px] text-offwhite/80">Dibangun dengan Laravel 13, Blade, Tailwind CSS &amp; Alpine.js</span>
        </div>
    </div>
</footer>
