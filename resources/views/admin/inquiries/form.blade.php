<x-layouts.admin title="Ubah Status Data Minat">
    <div class="flex flex-col gap-gutter-lg max-w-2xl">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.inquiries.index') }}" class="inline-flex items-center gap-gutter-xs font-body text-[13px] font-semibold text-navy hover:underline">
                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Data Minat</span>
            </a>
        </div>

        <x-admin.alert />

        <form
            method="POST"
            action="{{ route('admin.inquiries.update', $inquiry) }}"
            class="bg-white border border-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg"
        >
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-gutter-xs pb-gutter-md border-b border-outline-variant">
                <h2 class="font-display text-[20px] font-semibold text-navy">Ubah Status Data Minat</h2>
                <p class="font-body text-[13px] text-ink-muted">Perbarui status tindak lanjut untuk data minat dari <span class="font-semibold text-navy">{{ $inquiry->name }}</span>.</p>
            </div>

            <x-admin.form-select
                name="status"
                label="Status"
                :options="[
                    \App\Models\Inquiry::STATUS_BARU => 'Baru',
                    \App\Models\Inquiry::STATUS_DIPROSES => 'Diproses',
                    \App\Models\Inquiry::STATUS_SELESAI => 'Selesai',
                ]"
                :value="$inquiry->status"
                :placeholder="''"
                required
            />

            <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center gap-gutter-md">
                <button type="submit" class="inline-flex items-center gap-gutter-xs bg-terracotta text-navy-deep px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:opacity-95">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                    <span>Simpan Status</span>
                </button>
                <a href="{{ route('admin.inquiries.index') }}" class="inline-flex items-center justify-center bg-beige-soft border border-outline-variant text-navy px-gutter-lg py-2.5 rounded font-body text-[14px] font-semibold hover:border-terracotta">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
