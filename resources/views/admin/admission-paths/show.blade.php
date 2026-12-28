<x-layouts.admin title="Detail Jalur Seleksi">
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.admission-paths.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Jalur Seleksi</span>
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('admin.admission-paths.edit', $path) }}" class="inline-flex items-center gap-gutter-xs bg-navy text-offwhite px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:opacity-95">Edit</a>
                <x-admin.delete-form :action="route('admin.admission-paths.destroy', $path)" :confirmText="'Hapus jalur seleksi '.$path->name.'? Tindakan ini tidak dapat dibatalkan.'" />
            </div>
        </div>

        <article class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $path->is_published ? 'bg-beige text-navy' : 'bg-terracotta-tint text-ink-muted' }}">
                        {{ $path->is_published ? 'Dipublikasikan' : 'Draft' }}
                    </span>
                    @if($path->code)
                        <span class="font-mono text-[12px] text-ink-muted">{{ $path->code }}</span>
                    @endif
                </div>
                <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">{{ $path->name }}</h2>
                <span class="font-mono text-[12px] text-ink-muted">{{ $path->slug }}</span>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md bg-beige-soft border border-outline-variant rounded-md p-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Lencana</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $path->badge ?: '-' }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Jenjang</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $path->level ?: '-' }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Urutan Tampilan</dt>
                    <dd class="font-mono text-[13px] text-navy tabular-nums">{{ $path->sort_order }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Jumlah Data Minat Terkait</dt>
                    <dd class="font-mono text-[13px] text-navy tabular-nums">{{ $path->inquiries()->count() }}</dd>
                </div>
            </dl>

            @if($path->subtitle)
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-display text-[16px] font-semibold text-navy">Subjudul</h3>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted">{{ $path->subtitle }}</p>
                </div>
            @endif

            @if($path->summary)
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-display text-[16px] font-semibold text-navy">Ringkasan</h3>
                    <p class="font-body text-[14px] leading-[22px] text-ink-muted">{{ $path->summary }}</p>
                </div>
            @endif

            @if($path->description)
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-display text-[16px] font-semibold text-navy">Deskripsi</h3>
                    <p class="font-body text-[14px] leading-[24px] text-ink-muted whitespace-pre-line">{{ $path->description }}</p>
                </div>
            @endif

            <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-display text-[16px] font-semibold text-navy">Persyaratan</h3>
                @if(is_array($path->requirements) && $path->requirements !== [])
                    <ul class="list-disc pl-5 flex flex-col gap-gutter-xs">
                        @foreach ($path->requirements as $requirement)
                            <li class="font-body text-[14px] leading-[22px] text-ink-muted">{{ $requirement }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="font-body text-[13px] text-ink-muted">Belum ada persyaratan.</p>
                @endif
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-display text-[16px] font-semibold text-navy">Tahapan Seleksi</h3>
                @if(is_array($path->stages) && $path->stages !== [])
                    <ul class="list-disc pl-5 flex flex-col gap-gutter-xs">
                        @foreach ($path->stages as $stage)
                            <li class="font-body text-[14px] leading-[22px] text-ink-muted">{{ $stage }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="font-body text-[13px] text-ink-muted">Belum ada tahapan seleksi.</p>
                @endif
            </div>
        </article>
    </div>
</x-layouts.admin>
