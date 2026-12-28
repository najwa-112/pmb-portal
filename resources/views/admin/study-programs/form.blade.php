@php
    $isEdit = $program !== null;
    $topicsValue = old('topics');
    if (is_array($topicsValue)) {
        $topicsValue = implode("\n", $topicsValue);
    } elseif ($topicsValue === null && is_array($program?->topics)) {
        $topicsValue = implode("\n", $program->topics);
    }
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Program Studi' : 'Tambah Program Studi'">
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Program Studi</span>
            </a>
        </div>

        <x-admin.alert />

        <form
            method="POST"
            action="{{ $isEdit ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}"
            enctype="multipart/form-data"
            class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg"
        >
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <h2 class="font-display text-[20px] font-semibold text-navy">{{ $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi' }}</h2>
                <p class="font-body text-[13px] text-ink-muted">Kolom bertanda <span class="text-terracotta font-bold">*</span> wajib diisi.</p>
            </div>

            <x-admin.form-input name="name" label="Nama Program Studi" :value="$program?->name" placeholder="Masukkan nama program studi" required />

            <x-admin.form-input
                name="slug"
                label="Slug"
                :value="$program?->slug"
                placeholder="Otomatis dibuat dari nama jika dikosongkan"
                help="Slug dipakai pada tautan minat (?prodi=...) dan harus unik."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                <x-admin.form-select
                    name="degree"
                    label="Jenjang"
                    :options="['D3' => 'D3 (Diploma 3)', 'D4' => 'D4 (Sarjana Terapan)']"
                    :value="$program?->degree"
                    placeholder="Pilih jenjang"
                    required
                />
                <x-admin.form-input name="field" label="Bidang" :value="$program?->field" placeholder="Contoh: Rekayasa atau Tata Niaga" />
            </div>

            <x-admin.form-input name="department" label="Jurusan" :value="$program?->department" placeholder="Contoh: Jurusan Teknik Elektro" />

            <x-admin.form-textarea name="description" label="Deskripsi" :value="$program?->description" :rows="4" placeholder="Ringkasan fokus pembelajaran program studi" />

            <x-admin.form-textarea
                name="topics"
                label="Topik Pembelajaran"
                :value="$topicsValue ?? ''"
                :rows="3"
                placeholder="Satu topik per baris atau dipisah koma"
                help="Maksimal 10 topik; ditampilkan sebagai label pada kartu program studi."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                <x-admin.form-input
                    name="image"
                    label="Gambar Program Studi"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    help="Format JPG, PNG, atau WebP, maksimal 2 MB."
                />
                <x-admin.form-input name="image_alt" label="Teks Alternatif Gambar" :value="$program?->image_alt" placeholder="Deskripsi singkat gambar untuk aksesibilitas" />
            </div>

            @if($program?->image_path)
                <div class="bg-beige-soft border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                    <span class="font-body text-[12px] font-semibold text-navy">Gambar Saat Ini</span>
                    <img src="{{ $program->image_path }}" alt="{{ $program->image_alt ?: $program->name }}" class="w-full max-w-md aspect-video object-cover rounded border border-outline-variant">
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-start">
                <x-admin.form-input name="sort_order" label="Urutan Tampil" type="number" :value="$program?->sort_order ?? 0" help="Angka kecil tampil lebih awal." />
                <x-admin.form-checkbox
                    name="is_published"
                    label="Publikasikan program studi"
                    :checked="$program?->is_published ?? false"
                    help="Program studi yang tidak dipublikasikan tidak tampil pada halaman publik."
                />
            </div>

            <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center gap-gutter-md">
                <button type="submit" class="inline-flex items-center gap-gutter-xs bg-terracotta text-navy-deep px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:opacity-95">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</span>
                </button>
                <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center bg-beige-soft border border-outline-variant text-navy px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:border-terracotta">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
