@props([
    'name',
    'label',
    'options' => [],
    'value' => null,
    'required' => false,
    'placeholder' => 'Pilih...',
])

@php($error = $errors->first($name))

<label class="flex flex-col gap-gutter-xs">
    <span class="font-body text-[13px] font-semibold text-navy">
        {{ $label }}
        @if($required)<span class="text-terracotta font-bold" aria-hidden="true">*</span><span class="sr-only">(wajib)</span>@endif
    </span>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @if($required) required @endif
        @if($error) aria-invalid="true" @endif
        {{ $attributes->merge(['class' => 'w-full rounded border bg-white px-gutter-md py-2.5 font-body text-[14px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none '.($error ? 'border-terracotta' : 'border-outline-variant')]) }}
    >
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected(old($name, $value) == $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if($error)
        <span class="font-body text-[12px] text-error">{{ $error }}</span>
    @endif
</label>
