@php
    $isEdit = $path !== null;
    $listValue = function (string $key, mixed $items): string {
        $value = old($key);
        if (is_array($value)) {
            return implode("\n", $value);
        }
        if (is_string($value)) {
            return $value;
        }

        return is_array($items) ? implode("\n", $items) : '';
    };
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Jalur Seleksi' : 'Tambah Jalur Seleksi'">
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.admission-paths.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Jalur Seleksi</span>
            </a>
        </div>

        <x-admin.alert />

        <form
            method="POST"
            action="{{ $isEdit ? route('admin.admission-paths.update', $path) : route('admin.admission-paths.store') }}"
            class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg"
        >
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <h2 class="font-display text-[20px] font-semibold text-navy">{{ $isEdit ? 'Edit Jalur Seleksi' : 'Tambah Jalur Seleksi' }}</h2>
                <p class="font-body text-[13px] text-ink-muted">Kolom bertanda <span class="text-terracotta font-bold">*</span> wajib diisi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                <x-admin.form-input name="name" label="Nama Jalur Seleksi" :value="$path?->name" placeholder="Contoh: Seleksi Nasional Berdasarkan Prestasi" required />
                <x-admin.form-input
                    name="slug"
                    label="Slug"
                    :value="$path?->slug"
                    placeholder="Otomatis dibuat dari nama jika dikosongkan"
                    help="Slug harus unik pada tabel jalur seleksi."
                />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
                <x-admin.form-input name="code" label="Kode" :value="$path?->code" placeholder="Contoh: SNBP" />
                <x-admin.form-input name="badge" label="Lencana" :value="$path?->badge" placeholder="Contoh: Jalur Prestasi" />
                <x-admin.form-input name="level" label="Jenjang" :value="$path?->level" placeholder="Contoh: Jenjang D3 & D4" />
            </div>

            <x-admin.form-input name="subtitle" label="Subjudul" :value="$path?->subtitle" placeholder="Ringkasan singkat di bawah judul" />
            <x-admin.form-textarea name="summary" label="Ringkasan" :value="$path?->summary" :rows="3" placeholder="Penjelasan singkat jalur seleksi" />
            <x-admin.form-textarea name="description" label="Deskripsi" :value="$path?->description" :rows="6" placeholder="Penjelasan lengkap mengenai jalur seleksi" />

            <x-admin.form-textarea
                name="requirements"
                label="Persyaratan"
                :value="$listValue('requirements', $path?->requirements)"
                :rows="5"
                placeholder="Tuliskan satu persyaratan per baris..."
                help="Satu item per baris atau JSON array; disimpan sebagai JSON pada database."
            />

            <x-admin.form-textarea
                name="stages"
                label="Tahapan Seleksi"
                :value="$listValue('stages', $path?->stages)"
                :rows="5"
                placeholder="Tuliskan satu tahapan per baris..."
                help="Satu item per baris atau JSON array; disimpan sebagai JSON pada database."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-start">
                <x-admin.form-input
                    name="sort_order"
                    label="Urutan Tampilan"
                    type="number"
                    :value="$path?->sort_order ?? 0"
                    min="0"
                    max="65535"
                    help="Angka lebih kecil tampil lebih awal."
                    required
                />
                <x-admin.form-checkbox
                    name="is_published"
                    label="Publikasikan jalur seleksi"
                    :checked="$path?->is_published ?? false"
                    help="Jalur seleksi yang tidak dipublikasikan tidak tampil pada halaman publik."
                />
            </div>

            <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center gap-gutter-md">
                <button type="submit" class="inline-flex items-center gap-gutter-xs bg-terracotta text-navy-deep px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:opacity-95">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jalur Seleksi' }}</span>
                </button>
                <a href="{{ route('admin.admission-paths.index') }}" class="inline-flex items-center justify-center bg-beige-soft border border-outline-variant text-navy px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:border-terracotta">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
