@php($isEdit = $user !== null)

<x-layouts.admin :title="$isEdit ? 'Edit Pengguna' : 'Tambah Pengguna'">
    <div class="flex flex-col gap-gutter-lg max-w-2xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Pengguna</span>
            </a>
        </div>

        <x-admin.alert />

        <form
            method="POST"
            action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}"
            class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg"
        >
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <h2 class="font-display text-[20px] font-semibold text-navy">{{ $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h2>
                <p class="font-body text-[13px] text-ink-muted">Kolom bertanda <span class="text-terracotta font-bold">*</span> wajib diisi.</p>
            </div>

            <x-admin.form-input name="name" label="Nama Lengkap" :value="$user?->name" placeholder="Masukkan nama pengguna" required />
            <x-admin.form-input name="email" label="Email" type="email" :value="$user?->email" placeholder="nama@poliban.ac.id" required />

            <x-admin.form-input
                name="password"
                label="Password"
                type="password"
                :required="!$isEdit"
                :placeholder="$isEdit ? 'Kosongkan jika tidak ingin mengganti password' : 'Minimal 8 karakter'"
                :help="$isEdit ? 'Isi minimal 8 karakter hanya jika ingin mengganti password.' : 'Password akan disimpan dalam bentuk hash.'"
                autocomplete="new-password"
            />

            <x-admin.form-select
                name="role"
                label="Peran"
                :options="[
                    \App\Models\User::ROLE_ADMIN => 'Admin',
                    \App\Models\User::ROLE_EDITOR => 'Editor',
                ]"
                :value="$user?->role ?? \App\Models\User::ROLE_EDITOR"
                :placeholder="'Pilih peran'"
                required
            />

            <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center gap-gutter-md">
                <button type="submit" class="inline-flex items-center gap-gutter-xs bg-terracotta text-navy-deep px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:opacity-95">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span>
                </button>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center bg-beige-soft border border-outline-variant text-navy px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:border-terracotta">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
