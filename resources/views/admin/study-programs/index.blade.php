
<x-layouts.admin title="Program Studi">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <p class="font-body text-[13px] text-ink-muted">Kelola daftar program studi jenjang D3 dan D4.</p>
            <x-public.button variant="terracotta" :href="route('admin.study-programs.create')" icon="add">
                Tambah Program Studi
            </x-public.button>
        </div>

        <x-admin.alert />

        <form method="GET" action="{{ route('admin.study-programs.index') }}" class="bg-white border border-outline-variant rounded-lg p-gutter-md flex flex-col md:flex-row md:items-end gap-gutter-md">
            <label class="flex-1 flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Cari Program Studi</span>
                <input
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    placeholder="Nama, jurusan, atau slug..."
                    class="w-full rounded border border-outline-variant bg-white px-gutter-md py-2 font-body text-[14px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none"
                >
            </label>

            <label class="md:w-48 flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Jenjang</span>
                <select name="degree" class="w-full rounded border border-outline-variant bg-white px-gutter-md py-2 font-body text-[14px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none">
                    <option value="all" @selected($degree === 'all')>Semua Jenjang</option>
                    <option value="D3" @selected($degree === 'D3')>D3</option>
                    <option value="D4" @selected($degree === 'D4')>D4</option>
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
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Program Studi &amp; Slug</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Jenjang</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Jurusan / Bidang</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Status</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($programs as $item)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-col gap-gutter-xs">
                                        <a href="{{ route('admin.study-programs.show', $item) }}" class="font-body text-[14px] font-semibold text-navy hover:underline">{{ $item->name }}</a>
                                        <span class="font-mono text-[12px] text-ink-muted">{{ $item->slug }}</span>
                                    </div>
                                </td>

                                <td class="px-gutter-lg py-gutter-md">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $item->degree === 'D3' ? 'bg-terracotta-tint text-navy border border-terracotta/25' : 'bg-beige text-navy' }}">
                                        {{ $item->degree }}
                                    </span>
                                </td>

                                <td class="px-gutter-lg py-gutter-md font-body text-[13px] text-ink-muted">
                                    {{ $item->department ?: '—' }}
                                    @if($item->field)
                                        <span class="block text-[12px]">{{ $item->field }}</span>
                                    @endif
                                </td>

                                <td class="px-gutter-lg py-gutter-md">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $item->is_published ? 'bg-beige text-navy' : 'bg-terracotta-tint text-ink-muted' }}">
                                        {{ $item->is_published ? 'Dipublikasikan' : 'Draft' }}
                                    </span>
                                    <span class="block font-mono text-[11px] text-ink-muted mt-1">Urutan {{ $item->sort_order }}</span>
                                </td>

                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center justify-end gap-gutter-xs">
                                        <a href="{{ route('admin.study-programs.show', $item) }}" class="inline-flex items-center gap-gutter-xs bg-beige-soft border border-outline-variant text-navy px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:border-terracotta">
                                            Lihat
                                        </a>

                                        <a href="{{ route('admin.study-programs.edit', $item) }}" class="inline-flex items-center gap-gutter-xs bg-beige-soft border border-outline-variant text-navy px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:border-terracotta">
                                            Edit
                                        </a>

                                        <x-admin.delete-form
                                            :action="route('admin.study-programs.destroy', $item)"
                                            :confirm-text="'Hapus program studi ' . $item->name . '? Tindakan ini tidak dapat dibatalkan.'"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-[14px] text-ink-muted">
                                    Belum ada program studi.
                                    <a href="{{ route('admin.study-programs.create') }}" class="text-navy font-semibold hover:underline">Tambah program studi pertama</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-gutter-lg pb-gutter-md">
                <x-admin.pagination :paginator="$programs" />
            </div>
        </div>
    </div>
</x-layouts.admin>
