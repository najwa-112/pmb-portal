@php
    $statusLabels = [
        \App\Models\Inquiry::STATUS_BARU => 'Baru',
        \App\Models\Inquiry::STATUS_DIPROSES => 'Diproses',
        \App\Models\Inquiry::STATUS_SELESAI => 'Selesai',
    ];
@endphp

<x-layouts.admin title="Detail Data Minat">
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.inquiries.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Data Minat</span>
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('admin.inquiries.edit', $inquiry) }}" class="inline-flex items-center gap-gutter-xs bg-navy text-offwhite px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:opacity-95">Ubah Status</a>
                <x-admin.delete-form :action="route('admin.inquiries.destroy', $inquiry)" :confirmText="'Hapus data minat dari '.$inquiry->name.'? Tindakan ini tidak dapat dibatalkan.'" />
            </div>
        </div>

        <article class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <span class="inline-flex w-fit items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $inquiry->status === \App\Models\Inquiry::STATUS_SELESAI ? 'bg-beige text-navy' : ($inquiry->status === \App\Models\Inquiry::STATUS_DIPROSES ? 'bg-terracotta-tint text-navy' : 'bg-navy text-offwhite') }}">
                    {{ $statusLabels[$inquiry->status] ?? $inquiry->status }}
                </span>
                <h2 class="font-display text-[24px] leading-[32px] font-semibold text-navy">{{ $inquiry->name }}</h2>
                <span class="font-mono text-[12px] text-ink-muted">Diterima {{ $inquiry->created_at?->format('d/m/Y H:i') ?: '-' }}</span>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md bg-beige-soft border border-outline-variant rounded-md p-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Email</dt>
                    <dd class="font-body text-[13px] text-navy break-all">{{ $inquiry->email }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Nomor WhatsApp</dt>
                    <dd class="font-mono text-[13px] text-navy">{{ $inquiry->whatsapp }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Asal Sekolah</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $inquiry->school_name }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Status</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $statusLabels[$inquiry->status] ?? $inquiry->status }}</dd>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Jalur Seleksi yang Diminati</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $inquiry->admissionPath?->name ?: ($inquiry->admission_path ?: '-') }}</dd>
                    @if($inquiry->admissionPath)
                        <span class="font-mono text-[11px] text-ink-muted">{{ $inquiry->admissionPath->code ?: $inquiry->admissionPath->slug }}</span>
                    @endif
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <dt class="font-body text-[12px] font-semibold text-ink-muted">Program Studi yang Diminati</dt>
                    <dd class="font-body text-[13px] text-navy">{{ $inquiry->studyProgram?->name ?: ($inquiry->study_program ?: '-') }}</dd>
                    @if($inquiry->studyProgram)
                        <span class="font-mono text-[11px] text-ink-muted">{{ $inquiry->studyProgram->degree }} {{ $inquiry->studyProgram->slug }}</span>
                    @endif
                </div>
            </dl>

            <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-display text-[16px] font-semibold text-navy">Pesan atau Pertanyaan</h3>
                <p class="font-body text-[14px] leading-[24px] text-ink-muted whitespace-pre-line">{{ $inquiry->message ?: 'Tidak ada pesan tambahan.' }}</p>
            </div>
        </article>
    </div>
</x-layouts.admin>
