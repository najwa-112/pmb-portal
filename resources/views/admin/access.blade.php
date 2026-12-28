@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;
    // Route stub Tahap 3 masih merender view ini tanpa data dashboard.
    $cards = $cards ?? [];
@endphp

<x-layouts.admin title="Dashboard">
    <div class="flex flex-col gap-gutter-xl">
        {{-- Sapaan Pengelola --}}
        <section class="bg-navy text-offwhite rounded-lg border border-navy-deep p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-sm">
            <span class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full bg-beige text-navy font-body text-[12px] font-semibold">
                {{ $isAdmin ? 'Admin' : 'Editor' }} &middot; PMB Poliban
            </span>
            <h2 class="font-display text-[24px] leading-[32px] font-bold lg:text-[30px] lg:leading-[38px]">
                Selamat datang, {{ $user?->name }}
            </h2>
            <p class="font-body text-[14px] leading-[22px] text-beige max-w-2xl text-pretty">
                {{ $isAdmin
                    ? 'Anda memiliki akses penuh untuk memantau seluruh informasi penerimaan mahasiswa baru, termasuk jalur seleksi, data minat calon mahasiswa, dan pengguna.'
                    : 'Anda dapat memantau ringkasan konten publik yang menjadi hak akses Editor: berita, pengumuman, program studi, dan fasilitas.' }}
            </p>
        </section>

        {{-- Ringkasan Jumlah Data --}}
        <section class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-display text-[20px] leading-[28px] font-semibold text-navy">Ringkasan Data</h2>
                <p class="font-body text-[13px] leading-[20px] text-ink-muted">
                    Jumlah data yang saat ini tersimpan pada sistem sesuai hak akses Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                @foreach ($cards as $card)
                    <article class="bg-white border border-outline-variant rounded-lg p-gutter-lg flex items-start justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <span class="font-body text-[13px] font-semibold text-ink-muted">{{ $card['label'] }}</span>
                            <span class="font-mono text-[30px] leading-[38px] font-semibold text-navy tabular-nums">{{ $card['count'] }}</span>
                        </div>
                        <div class="w-11 h-11 rounded bg-terracotta-tint border border-terracotta/30 text-terracotta flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ $card['icon'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Informasi Akses --}}
        <section class="bg-beige border border-outline-variant rounded-lg p-gutter-lg flex items-start gap-gutter-sm">
            <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">info</span>
            <p class="font-body text-[12px] leading-[18px] text-ink-muted text-pretty">
                {{ $isAdmin
                    ? 'Menu pengelolaan lengkap tersedia pada navigasi samping. Perubahan data akan langsung memengaruhi informasi yang tampil di halaman publik.'
                    : 'Sebagai Editor, Anda hanya dapat mengelola empat modul konten yang tersedia pada navigasi samping. Modul lainnya dikendalikan sepenuhnya oleh Admin.' }}
            </p>
        </section>
    </div>
</x-layouts.admin>
