@props([
    'name',
    'label',
    'placeholder' => '',
    'rows' => 4,
    'required' => false,
    'model' => null,
])

<label class="flex flex-col gap-gutter-xs">
    <span class="font-body text-[12px] font-semibold text-navy">
        {{ $label }}
        @if($required)<span class="text-terracotta font-bold" aria-hidden="true">*</span><span class="sr-only">(wajib)</span>@endif
    </span>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if($placeholder) placeholder="{{ $placeholder }}" @endif
        @if($required) required @endif
        @if($model) x-model="{{ $model }}" @endif
        {{ $attributes->merge(['class' => 'w-full rounded border border-outline-variant bg-white px-gutter-md py-2.5 font-body text-[14px] leading-[22px] text-navy placeholder:text-ink-muted focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none']) }}
    >{{ old($name) }}</textarea>
    @error($name)
        <p class="font-body text-[12px] text-terracotta" role="alert">{{ $message }}</p>
    @enderror
    @if($model)
        <p x-show="errors.{{ $model }}" x-cloak class="font-body text-[12px] text-terracotta" x-text="errors.{{ $model }}"></p>
    @endif
</label>
