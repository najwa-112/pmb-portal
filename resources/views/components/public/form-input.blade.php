@props([
    'name',
    'label',
    'type' => 'text',
    'placeholder' => '',
    'required' => false,
    'icon' => null,
    'autocomplete' => null,
    'inputmode' => null,
    'model' => null,
])

<label class="flex flex-col gap-gutter-xs">
    <span class="font-body text-[12px] font-semibold text-navy">
        {{ $label }}
        @if($required)<span class="text-terracotta font-bold" aria-hidden="true">*</span><span class="sr-only">(wajib)</span>@endif
    </span>
    <div class="relative flex items-center">
        @if($icon)
            <span class="material-symbols-outlined absolute left-3 text-[18px] text-ink-muted pointer-events-none" aria-hidden="true">{{ $icon }}</span>
        @endif
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name) }}"
            @if($placeholder) placeholder="{{ $placeholder }}" @endif
            @if($required) required @endif
            @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if($inputmode) inputmode="{{ $inputmode }}" @endif
            @if($model) x-model="{{ $model }}" @endif
            {{ $attributes->merge(['class' => 'w-full rounded border border-outline-variant bg-white px-gutter-md py-2.5 font-body text-[14px] leading-[22px] text-navy placeholder:text-ink-muted focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none '.($icon ? 'pl-10' : '')]) }}
        >
    </div>
    @error($name)
        <p class="font-body text-[12px] text-terracotta" role="alert">{{ $message }}</p>
    @enderror
    @if($model)
        <p x-show="errors.{{ $model }}" x-cloak class="font-body text-[12px] text-terracotta" x-text="errors.{{ $model }}"></p>
    @endif
</label>
