@props([
    'name',
    'label',
    'checked' => false,
    'help' => null,
])

@php
    $isChecked = $errors->any() ? (bool) old($name) : (bool) $checked;
    $error = $errors->first($name);
@endphp

<div class="flex flex-col gap-gutter-xs">
    <label class="inline-flex items-center gap-gutter-sm font-body text-[13px] font-semibold text-navy cursor-pointer">
        <input
            type="checkbox"
            name="{{ $name }}"
            value="1"
            @checked($isChecked)
            @if($error) aria-invalid="true" @endif
            {{ $attributes->merge(['class' => 'rounded border-outline text-terracotta focus:ring-navy/20']) }}
        >
        <span>{{ $label }}</span>
    </label>
    @if($help)
        <span class="font-body text-[12px] text-ink-muted pl-6">{{ $help }}</span>
    @endif
    @if($error)
        <span class="font-body text-[12px] text-error">{{ $error }}</span>
    @endif
</div>
