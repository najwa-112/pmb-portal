@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'required' => false,
    'help' => null,
    'accept' => null,
])

@php($error = $errors->first($name))

<label class="flex flex-col gap-gutter-xs">
    <span class="font-body text-[13px] font-semibold text-navy">
        {{ $label }}
        @if($required)<span class="text-terracotta font-bold" aria-hidden="true">*</span><span class="sr-only">(wajib)</span>@endif
    </span>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if($type !== 'file') value="{{ old($name, $value) }}" @endif
        @if($placeholder) placeholder="{{ $placeholder }}" @endif
        @if($accept) accept="{{ $accept }}" @endif
        @if($required) required @endif
        @if($error) aria-invalid="true" @endif
        {{ $attributes->merge(['class' => 'w-full rounded border bg-white px-gutter-md py-2.5 font-body text-[14px] text-navy placeholder:text-ink-muted focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none '.($error ? 'border-terracotta' : 'border-outline-variant')]) }}
    >
    @if($help)
        <span class="font-body text-[12px] text-ink-muted">{{ $help }}</span>
    @endif
    @if($error)
        <span class="font-body text-[12px] text-error">{{ $error }}</span>
    @endif
</label>
