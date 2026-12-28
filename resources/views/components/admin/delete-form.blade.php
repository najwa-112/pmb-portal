@props([
    'action',
    'label' => 'Hapus',
    'confirmText' => 'Apakah Anda yakin akan menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
])

<form
    method="POST"
    action="{{ $action }}"
    onsubmit="return confirm(@js($confirmText))"
    class="inline-flex"
>
    @csrf
    @method('DELETE')
    <button
        type="submit"
        class="inline-flex items-center gap-gutter-xs bg-white border border-error/40 text-error px-gutter-md py-2 rounded font-body text-[12px] font-semibold hover:bg-terracotta-tint transition-colors duration-150"
    >
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
        <span>{{ $label }}</span>
    </button>
</form>
