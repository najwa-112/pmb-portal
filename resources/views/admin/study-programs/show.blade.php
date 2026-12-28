<x-layouts.admin title="Detail Program Studi">
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Program Studi</span>
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('admin.study-programs.edit', $program) }}" class="inline-flex items-center gap-gutter-xs bg-navy text-offwhite px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:opacity-95">Edit</a>
                <x-admin.delete-form :action="route('admin.study-programs.destroy', $program)" :confirmText="'Hapus program studi \"'.$program->name.'\"? Tindakan ini tidak dapat dibatalkan.'" />
            </div>
        </div>

        <article class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $program->degree === 'D3' ? 'bg-terracotta-tint text-navy border border-terracotta/25' : 'bg-beige text-navy' }}">{{ $program->degree }}</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $program->is_published ? 'bg-beige text-navy' : 'bg-terracotta-tint text-ink-muted' }}">
                        {{ $program->is_published ? 'Dipublikasikan' : 'Draft' }}
                    </span>
                </div>
                <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">{{ $program->name }}</h2>
                <span class="font-mono text-[12px] text-ink-muted">{{ $program->slug }}</span>
            </div>

            @if($program->image_path)
                <figure class="rounded-md overflow-hidden border border-outline-variant bg-beige-soft p-gutter-sm">
                    <img src="{{ $program->image_path }}" alt="{{ $program->image_alt ?: $program->name }}" class="w-full max-h-[360px] object-cover rounded">
                </figure>
            @endif

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md bg-beige-soft border border-outline-variant rounded-md p-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Jurusan</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $program->department ?: '—' }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Bidang &amp; Urutan</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $program->field ?: '—' }} · <span class="font-mono">{{ $program->sort_order }}</span></dd>
                </div>
            </dl>

            @if($program->description)
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-display text-[16px] font-semibold text-navy">Deskripsi</h3>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted">{{ $program->description }}</p>
                </div>
            @endif

            @if(is_array($program->topics) && $program->topics !== [])
                <div class="flex flex-col gap-gutter-sm">
                    <h3 class="font-display text-[16px] font-semibold text-navy">Topik Pembelajaran</h3>
                    <ul class="flex flex-wrap gap-gutter-xs">
                        @foreach ($program->topics as $topic)
                            <li class="px-2.5 py-1 rounded bg-beige-soft border border-outline-variant font-body text-[12px] text-navy">{{ $topic }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-display text-[16px] font-semibold text-navy">Teks Alternatif Gambar</h3>
                <p class="font-body text-[13px] text-ink-muted">{{ $program->image_alt ?: '—' }}</p>
            </div>
        </article>
    </div>
</x-layouts.admin>
