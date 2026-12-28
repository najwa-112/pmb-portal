<x-layouts.admin title="Jalur Seleksi">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <p class="font-body text-[13px] text-ink-muted">Kelola jalur seleksi yang tampil pada halaman publik.</p>
            <x-public.button variant="terracotta" :href="route('admin.admission-paths.create')" icon="add">
                Tambah Jalur Seleksi
            </x-public.button>
        </div>

        <x-admin.alert />

        <form method="GET" action="{{ route('admin.admission-paths.index') }}" class="bg-white border border-outline-variant rounded-lg p-gutter-md flex flex-col md:flex-row md:items-end gap-gutter-md">
            <label class="flex-1 flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Cari Jalur Seleksi</span>
                <input
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    placeholder="Nama, kode, atau slug..."
                    class="w-full rounded border border-outline-variant bg-white px-gutter-md py-2 font-body text-[14px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none"
                >
            </label>
            <label class="md:w-48 flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Status Publikasi</span>
                <select name="status" class="w-full rounded border border-outline-variant bg-white px-gutter-md py-2 font-body text-[14px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none">
                    <option value="all" @selected($status === 'all')>Semua Status</option>
                    <option value="published" @selected($status === 'published')>Dipublikasikan</option>
                    <option value="draft" @selected($status === 'draft')>Draft</option>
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
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Jalur Seleksi</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Kode</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Urutan</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Status</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($paths as $item)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-col gap-gutter-xs">
                                        <a href="{{ route('admin.admission-paths.show', $item) }}" class="font-body text-[14px] font-semibold text-navy hover:underline">{{ $item->name }}</a>
                                        <span class="font-mono text-[12px] text-ink-muted">{{ $item->slug }}</span>
                                    </div>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-body text-[13px] text-ink-muted">{{ $item->code ?: '-' }}</td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-[13px] text-navy tabular-nums">{{ $item->sort_order }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $item->is_published ? 'bg-beige text-navy' : 'bg-terracotta-tint text-ink-muted' }}">
                                        {{ $item->is_published ? 'Dipublikasikan' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center justify-end gap-gutter-xs">
                                        <a href="{{ route('admin.admission-paths.show', $item) }}" class="inline-flex items-center gap-gutter-xs bg-beige-soft border border-outline-variant text-navy px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:border-terracotta">Lihat</a>
                                        <a href="{{ route('admin.admission-paths.edit', $item) }}" class="inline-flex items-center gap-gutter-xs bg-beige-soft border border-outline-variant text-navy px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:border-terracotta">Edit</a>
                                        <x-admin.delete-form :action="route('admin.admission-paths.destroy', $item)" :confirmText="'Hapus jalur seleksi '.$item->name.'? Tindakan ini tidak dapat dibatalkan.'" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-[14px] text-ink-muted">
                                    Belum ada jalur seleksi. <a href="{{ route('admin.admission-paths.create') }}" class="text-navy font-semibold hover:underline">Tambah jalur seleksi pertama</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-gutter-lg pb-gutter-md">
                <x-admin.pagination :paginator="$paths" />
            </div>
        </div>
    </div>
</x-layouts.admin>
