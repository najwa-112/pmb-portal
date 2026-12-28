<x-layouts.admin title="Detail Berita">
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Berita</span>
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('admin.news.edit', $news) }}" class="inline-flex items-center gap-gutter-xs bg-navy text-offwhite px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:opacity-95">Edit</a>
                <x-admin.delete-form :action="route('admin.news.destroy', $news)" :confirmText="'Hapus berita \"'.$news->title.'\"? Tindakan ini tidak dapat dibatalkan.'" />
            </div>
        </div>

        <article class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $news->is_published ? 'bg-beige text-navy' : 'bg-terracotta-tint text-ink-muted' }}">
                        {{ $news->is_published ? 'Dipublikasikan' : 'Draft' }}
                    </span>
                    @if($news->category)
                        <span class="font-body text-[12px] text-ink-muted">{{ $news->category }}</span>
                    @endif
                </div>
                <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">{{ $news->title }}</h2>
                <span class="font-mono text-[12px] text-ink-muted">{{ $news->slug }}</span>
            </div>

            @if($news->image_path)
                <figure class="rounded-md overflow-hidden border border-outline-variant bg-beige-soft p-gutter-sm">
                    <img src="{{ $news->image_path }}" alt="{{ $news->image_alt ?: $news->title }}" class="w-full max-h-[360px] object-cover rounded">
                </figure>
            @endif

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md bg-beige-soft border border-outline-variant rounded-md p-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Tanggal Publikasi</dt>
                    <dd class="font-mono text-[13px] text-navy">{{ $news->published_at?->format('d/m/Y H:i') ?: 'Belum diatur' }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Teks Alternatif Gambar</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $news->image_alt ?: '—' }}</dd>
                </div>
            </dl>

            @if($news->excerpt)
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-display text-[16px] font-semibold text-navy">Ringkasan</h3>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted">{{ $news->excerpt }}</p>
                </div>
            @endif

            <div class="flex flex-col gap-gutter-md">
                <h3 class="font-display text-[16px] font-semibold text-navy">Isi Berita</h3>
                @foreach ((array) $news->body as $paragraph)
                    <p class="font-body text-[14px] leading-[24px] text-ink-muted">{{ $paragraph }}</p>
                @endforeach
            </div>
        </article>
    </div>
</x-layouts.admin>
