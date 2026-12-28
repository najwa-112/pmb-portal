@php
    $isEdit = $announcement !== null;
    $bodyValue = old('body');
    if (is_array($bodyValue)) {
        $bodyValue = implode("\n\n", $bodyValue);
    } elseif ($bodyValue === null && is_array($announcement?->body)) {
        $bodyValue = implode("\n\n", $announcement->body);
    }
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Pengumuman' : 'Tambah Pengumuman'">
    <div class="flex flex-col gap-gutter-lg max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Pengumuman</span>
            </a>
        </div>

        <x-admin.alert />

        <form
            method="POST"
            action="{{ $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
            enctype="multipart/form-data"
            class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg"
        >
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <h2 class="font-display text-[20px] font-semibold text-navy">{{ $isEdit ? 'Edit Pengumuman' : 'Tambah Pengumuman' }}</h2>
                <p class="font-body text-[13px] text-ink-muted">Kolom bertanda <span class="text-terracotta font-bold">*</span> wajib diisi.</p>
            </div>

            <x-admin.form-input name="title" label="Judul Pengumuman" :value="$announcement?->title" placeholder="Masukkan judul pengumuman" required />

            <x-admin.form-input
                name="slug"
                label="Slug"
                :value="$announcement?->slug"
                placeholder="Otomatis dibuat dari judul jika dikosongkan"
                help="Slug harus unik dan tidak boleh bentrok dengan slug berita."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                <x-admin.form-input name="category" label="Kategori" :value="$announcement?->category" placeholder="Contoh: Informasi Seleksi" />
                <x-admin.form-input
                    name="published_at"
                    label="Tanggal Publikasi"
                    type="datetime-local"
                    :value="old('published_at', $announcement?->published_at?->format('Y-m-d\TH:i'))"
                    help="Diisi otomatis dengan waktu saat ini saat dipublikasikan tanpa tanggal."
                />
            </div>

            <x-admin.form-input name="excerpt" label="Ringkasan" :value="$announcement?->excerpt" placeholder="Ringkasan singkat untuk daftar pengumuman" />

            <x-admin.form-textarea
                name="body"
                label="Isi Pengumuman"
                :value="$bodyValue ?? ''"
                :rows="8"
                placeholder="Tuliskan satu paragraf per baris..."
                help="Setiap baris akan ditampilkan sebagai satu paragraf pada halaman detail."
                required
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                <x-admin.form-input
                    name="image"
                    label="Gambar Utama"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    help="Format JPG, PNG, atau WebP, maksimal 2 MB."
                />
                <x-admin.form-input name="image_alt" label="Teks Alternatif Gambar" :value="$announcement?->image_alt" placeholder="Deskripsi singkat gambar untuk aksesibilitas" />
            </div>

            @if($announcement?->image_path)
                <div class="bg-beige-soft border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                    <span class="font-body text-[12px] font-semibold text-navy">Gambar Saat Ini</span>
                    <img src="{{ $announcement->image_path }}" alt="{{ $announcement->image_alt ?: $announcement->title }}" class="w-full max-w-md aspect-video object-cover rounded border border-outline-variant">
                </div>
            @endif

            <x-admin.form-checkbox
                name="is_published"
                label="Publikasikan pengumuman"
                :checked="$announcement?->is_published ?? false"
                help="Pengumuman yang tidak dipublikasikan tidak tampil pada halaman publik."
            />

            <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center gap-gutter-md">
                <button type="submit" class="inline-flex items-center gap-gutter-xs bg-terracotta text-navy-deep px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:opacity-95">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</span>
                </button>
                <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center justify-center bg-beige-soft border border-outline-variant text-navy px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:border-terracotta">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
