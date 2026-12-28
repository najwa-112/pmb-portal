@php
    $statusOptions = [
        \App\Models\Inquiry::STATUS_BARU => 'Baru',
        \App\Models\Inquiry::STATUS_DIPROSES => 'Diproses',
        \App\Models\Inquiry::STATUS_SELESAI => 'Selesai',
    ];
@endphp

<x-layouts.admin title="Data Minat Calon Mahasiswa">
    <div class="flex flex-col gap-gutter-lg">
        <p class="font-body text-[13px] text-ink-muted">Pantau dan perbarui status minat calon mahasiswa yang masuk.</p>

        <x-admin.alert />

        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="bg-white border border-outline-variant rounded-lg p-gutter-md flex flex-col md:flex-row md:items-end gap-gutter-md">
            <label class="flex-1 flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Cari Data Minat</span>
                <input
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    placeholder="Nama, email, WhatsApp, atau sekolah..."
                    class="w-full rounded border border-outline-variant bg-white px-gutter-md py-2 font-body text-[14px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none"
                >
            </label>
            <label class="md:w-44 flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Status</span>
                <select name="status" class="w-full rounded border border-outline-variant bg-white px-gutter-md py-2 font-body text-[14px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none">
                    <option value="all" @selected($status === 'all')>Semua Status</option>
                    @foreach ($statusOptions as $optionValue => $optionLabel)
                        <option value="{{ $optionValue }}" @selected($status === $optionValue)>{{ $optionLabel }}</option>
                    @endforeach
                </select>
            </label>
            <label class="md:w-52 flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Jalur Seleksi</span>
                <select name="path" class="w-full rounded border border-outline-variant bg-white px-gutter-md py-2 font-body text-[14px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none">
                    <option value="all" @selected($path === 'all')>Semua Jalur</option>
                    @foreach ($pathOptions as $optionValue => $optionLabel)
                        <option value="{{ $optionValue }}" @selected($path === $optionValue)>{{ $optionLabel }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs bg-navy text-offwhite px-gutter-lg py-2 rounded font-body text-[13px] font-semibold hover:opacity-95">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                <span>Terapkan</span>
            </button>
        </form>

        <div class="bg-white border border-outline-variant rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-beige text-navy">
                        <tr>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Calon Mahasiswa</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Asal Sekolah</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Minat</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Status</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($inquiries as $item)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-col gap-gutter-xs">
                                        <a href="{{ route('admin.inquiries.show', $item) }}" class="font-body text-[14px] font-semibold text-navy hover:underline">{{ $item->name }}</a>
                                        <span class="font-body text-[12px] text-ink-muted">{{ $item->email }}</span>
                                        <span class="font-mono text-[12px] text-ink-muted">{{ $item->whatsapp }}</span>
                                    </div>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-body text-[13px] text-ink-muted">{{ $item->school_name }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-col gap-gutter-xs">
                                        <span class="font-body text-[13px] text-navy">{{ $item->admissionPath?->name ?: ($item->admission_path ?: '-') }}</span>
                                        <span class="font-body text-[12px] text-ink-muted">{{ $item->studyProgram?->name ?: ($item->study_program ?: '-') }}</span>
                                    </div>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $item->status === \App\Models\Inquiry::STATUS_SELESAI ? 'bg-beige text-navy' : ($item->status === \App\Models\Inquiry::STATUS_DIPROSES ? 'bg-terracotta-tint text-navy' : 'bg-navy text-offwhite') }}">
                                        {{ $statusOptions[$item->status] ?? $item->status }}
                                    </span>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center justify-end gap-gutter-xs">
                                        <a href="{{ route('admin.inquiries.show', $item) }}" class="inline-flex items-center gap-gutter-xs bg-beige-soft border border-outline-variant text-navy px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:border-terracotta">Lihat</a>
                                        <a href="{{ route('admin.inquiries.edit', $item) }}" class="inline-flex items-center gap-gutter-xs bg-beige-soft border border-outline-variant text-navy px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:border-terracotta">Edit Status</a>
                                        <x-admin.delete-form :action="route('admin.inquiries.destroy', $item)" :confirmText="'Hapus data minat dari '.$item->name.'? Tindakan ini tidak dapat dibatalkan.'" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-[14px] text-ink-muted">
                                    Belum ada data minat calon mahasiswa yang cocok dengan pencarian Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-gutter-lg pb-gutter-md">
                <x-admin.pagination :paginator="$inquiries" />
            </div>
        </div>
    </div>
</x-layouts.admin>
