@php($currentUser = auth()->user())

<x-layouts.admin title="Manajemen Pengguna">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <p class="font-body text-[13px] text-ink-muted">Kelola akun Admin dan Editor yang dapat mengakses panel pengelola.</p>
            <x-public.button variant="terracotta" :href="route('admin.users.create')" icon="add">
                Tambah Pengguna
            </x-public.button>
        </div>

        <x-admin.alert />

        <form method="GET" action="{{ route('admin.users.index') }}" class="bg-white border border-outline-variant rounded-lg p-gutter-md flex flex-col md:flex-row md:items-end gap-gutter-md">
            <label class="flex-1 flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Cari Pengguna</span>
                <input
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    placeholder="Nama atau email..."
                    class="w-full rounded border border-outline-variant bg-white px-gutter-md py-2 font-body text-[14px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none"
                >
            </label>
            <label class="md:w-48 flex flex-col gap-gutter-xs">
                <span class="font-body text-[12px] font-semibold text-navy">Peran</span>
                <select name="role" class="w-full rounded border border-outline-variant bg-white px-gutter-md py-2 font-body text-[14px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none">
                    <option value="all" @selected($role === 'all')>Semua Peran</option>
                    <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected($role === \App\Models\User::ROLE_ADMIN)>Admin</option>
                    <option value="{{ \App\Models\User::ROLE_EDITOR }}" @selected($role === \App\Models\User::ROLE_EDITOR)>Editor</option>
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
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Nama</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Email</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold">Peran</th>
                            <th class="px-gutter-lg py-gutter-md font-body text-[12px] font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($users as $item)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md font-body text-[14px] font-semibold text-navy">
                                    {{ $item->name }}
                                    @if($item->is($currentUser))
                                        <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full bg-beige font-body text-[11px] font-semibold text-ink-muted">Sedang Login</span>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-body text-[13px] text-ink-muted break-all">{{ $item->email }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-[12px] font-semibold {{ $item->isAdmin() ? 'bg-navy text-offwhite' : 'bg-beige text-navy' }}">
                                        {{ $item->isAdmin() ? 'Admin' : 'Editor' }}
                                    </span>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center justify-end gap-gutter-xs">
                                        <a href="{{ route('admin.users.edit', $item) }}" class="inline-flex items-center gap-gutter-xs bg-beige-soft border border-outline-variant text-navy px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:border-terracotta">Edit</a>
                                        @unless($item->is($currentUser))
                                            <x-admin.delete-form :action="route('admin.users.destroy', $item)" :confirmText="'Hapus pengguna '.$item->name.'? Tindakan ini tidak dapat dibatalkan.'" />
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-[14px] text-ink-muted">
                                    Belum ada pengguna yang cocok dengan pencarian Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-gutter-lg pb-gutter-md">
                <x-admin.pagination :paginator="$users" />
            </div>
        </div>
    </div>
</x-layouts.admin>
