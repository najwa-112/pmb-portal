@php($isEdit = $facility !== null)

<x-layouts.admin :title="$isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas'">
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Fasilitas</span>
            </a>
        </div>

        <x-admin.alert />

        <form
            method="POST"
            action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
            enctype="multipart/form-data"
            class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg"
        >
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <h2 class="font-display text-[20px] font-semibold text-navy">{{ $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas' }}</h2>
                <p class="font-body text-[13px] text-ink-muted">Kolom bertanda <span class="text-terracotta font-bold">*</span> wajib diisi.</p>
            </div>

            <x-admin.form-input name="name" label="Nama Fasilitas" :value="$facility?->name" placeholder="Masukkan nama fasilitas" required />

            <x-admin.form-input
                name="slug"
                label="Slug"
                :value="$facility?->slug"
                placeholder="Otomatis dibuat dari nama jika dikosongkan"
                help="Slug harus unik antar fasilitas."
            />

            <x-admin.form-input name="category" label="Kategori" :value="$facility?->category" placeholder="Contoh: Fasilitas Utama" />

            <x-admin.form-textarea name="description" label="Deskripsi" :value="$facility?->description" :rows="4" placeholder="Jelaskan fungsi dan manfaat fasilitas" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                <x-admin.form-input
                    name="image"
                    label="Gambar Fasilitas"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    help="Format JPG, PNG, atau WebP, maksimal 2 MB."
                />
                <x-admin.form-input name="image_alt" label="Teks Alternatif Gambar" :value="$facility?->image_alt" placeholder="Deskripsi singkat gambar untuk aksesibilitas" />
            </div>

            @if($facility?->image_path)
                <div class="bg-beige-soft border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                    <span class="font-body text-[12px] font-semibold text-navy">Gambar Saat Ini</span>
                    <img src="{{ $facility->image_path }}" alt="{{ $facility->image_alt ?: $facility->name }}" class="w-full max-w-md aspect-video object-cover rounded border border-outline-variant">
                </div>
            @endif

            <x-admin.form-input name="sort_order" label="Urutan Tampil" type="number" :value="$facility?->sort_order ?? 0" help="Angka kecil tampil lebih awal." />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-start">
                <x-admin.form-checkbox
                    name="is_published"
                    label="Publikasikan fasilitas"
                    :checked="$facility?->is_published ?? false"
                    help="Fasilitas yang tidak dipublikasikan tidak tampil pada halaman publik."
                />
                <x-admin.form-checkbox
                    name="is_featured"
                    label="Tampilkan sebagai fasilitas unggulan"
                    :checked="$facility?->is_featured ?? false"
                    help="Fasilitas unggulan ditampilkan pada bagian sorotan."
                />
            </div>

            <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center gap-gutter-md">
                <button type="submit" class="inline-flex items-center gap-gutter-xs bg-terracotta text-navy-deep px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:opacity-95">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</span>
                </button>
                <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center bg-beige-soft border border-outline-variant text-navy px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:border-terracotta">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
