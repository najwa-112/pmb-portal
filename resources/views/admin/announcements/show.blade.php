<x-layouts.admin title="Detail Pengumuman">
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Pengumuman</span>
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="inline-flex items-center gap-gutter-xs bg-navy text-offwhite px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:opacity-95">Edit</a>
                <x-admin.delete-form :action="route('admin.announcements.destroy', $announcement)" :confirmText="'Hapus pengumuman \"'.$announcement->title.'\"? Tindakan ini tidak dapat dibatalkan.'" />
            </div>
        </div>

        <article class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $announcement->is_published ? 'bg-beige text-navy' : 'bg-terracotta-tint text-ink-muted' }}">
                        {{ $announcement->is_published ? 'Dipublikasikan' : 'Draft' }}
                    </span>
                    @if($announcement->category)
                        <span class="font-body text-[12px] text-ink-muted">{{ $announcement->category }}</span>
                    @endif
                </div>
                <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">{{ $announcement->title }}</h2>
                <span class="font-mono text-[12px] text-ink-muted">{{ $announcement->slug }}</span>
            </div>

            @if($announcement->image_path)
                <figure class="rounded-md overflow-hidden border border-outline-variant bg-beige-soft p-gutter-sm">
                    <img src="{{ $announcement->image_path }}" alt="{{ $announcement->image_alt ?: $announcement->title }}" class="w-full max-h-[360px] object-cover rounded">
                </figure>
            @endif

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md bg-beige-soft border border-outline-variant rounded-md p-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Tanggal Publikasi</dt>
                    <dd class="font-mono text-[13px] text-navy">{{ $announcement->published_at?->format('d/m/Y H:i') ?: 'Belum diatur' }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Teks Alternatif Gambar</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $announcement->image_alt ?: '—' }}</dd>
                </div>
            </dl>

            @if($announcement->excerpt)
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-display text-[16px] font-semibold text-navy">Ringkasan</h3>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted">{{ $announcement->excerpt }}</p>
                </div>
            @endif

            <div class="flex flex-col gap-gutter-md">
                <h3 class="font-display text-[16px] font-semibold text-navy">Isi Pengumuman</h3>
                @foreach ((array) $announcement->body as $paragraph)
                    <p class="font-body text-[14px] leading-[24px] text-ink-muted">{{ $paragraph }}</p>
                @endforeach
            </div>
        </article>
    </div>
</x-layouts.admin>
