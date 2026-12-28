<x-layouts.admin title="Detail Fasilitas">
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Fasilitas</span>
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex items-center gap-gutter-xs bg-navy text-offwhite px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:opacity-95">Edit</a>
                <x-admin.delete-form :action="route('admin.facilities.destroy', $facility)" :confirmText="'Hapus fasilitas \"'.$facility->name.'\"? Tindakan ini tidak dapat dibatalkan.'" />
            </div>
        </div>

        <article class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $facility->is_published ? 'bg-beige text-navy' : 'bg-terracotta-tint text-ink-muted' }}">
                        {{ $facility->is_published ? 'Dipublikasikan' : 'Draft' }}
                    </span>
                    @if($facility->is_featured)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-terracotta text-navy-deep font-body text-[12px] font-semibold">Unggulan</span>
                    @endif
                </div>
                <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">{{ $facility->name }}</h2>
                <span class="font-mono text-[12px] text-ink-muted">{{ $facility->slug }}</span>
            </div>

            @if($facility->image_path)
                <figure class="rounded-md overflow-hidden border border-outline-variant bg-beige-soft p-gutter-sm">
                    <img src="{{ $facility->image_path }}" alt="{{ $facility->image_alt ?: $facility->name }}" class="w-full max-h-[360px] object-cover rounded">
                </figure>
            @endif

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md bg-beige-soft border border-outline-variant rounded-md p-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Kategori</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $facility->category ?: '—' }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Urutan Tampil</dt>
                    <dd class="font-mono text-[13px] text-navy">{{ $facility->sort_order }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs sm:col-span-2">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Teks Alternatif Gambar</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $facility->image_alt ?: '—' }}</dd>
                </div>
            </dl>

            @if($facility->description)
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-display text-[16px] font-semibold text-navy">Deskripsi</h3>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted">{{ $facility->description }}</p>
                </div>
            @endif
        </article>
    </div>
</x-layouts.admin>
