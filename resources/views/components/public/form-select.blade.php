@props([
    'name',
    'label',
    'placeholder' => 'Pilih...',
    'required' => false,
    'groups' => [],
    'options' => [],
    'model' => null,
])

<label class="flex flex-col gap-gutter-xs">
    <span class="font-body text-[12px] font-semibold text-navy">
        {{ $label }}
        @if($required)<span class="text-terracotta font-bold" aria-hidden="true">*</span><span class="sr-only">(wajib)</span>@endif
    </span>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @if($required) required @endif
        @if($model) x-model="{{ $model }}" @endif
        {{ $attributes->merge(['class' => 'w-full rounded border border-outline-variant bg-white px-gutter-md py-2.5 font-body text-[14px] leading-[22px] text-navy focus:border-navy focus:ring-2 focus:ring-navy/20 focus:outline-none']) }}
    >
        <option value="">{{ $placeholder }}</option>
        @if($groups)
            @foreach ($groups as $groupLabel => $groupOptions)
                <optgroup label="{{ $groupLabel }}">
                    @foreach ($groupOptions as $value => $optionLabel)
                        <option value="{{ $value }}" @selected(old($name) === (string) $value)>{{ $optionLabel }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        @else
            @foreach ($options as $value => $optionLabel)
                <option value="{{ $value }}" @selected(old($name) === (string) $value)>{{ $optionLabel }}</option>
            @endforeach
        @endif
    </select>
    @error($name)
        <p class="font-body text-[12px] text-terracotta" role="alert">{{ $message }}</p>
    @enderror
    @if($model)
        <p x-show="errors.{{ $model }}" x-cloak class="font-body text-[12px] text-terracotta" x-text="errors.{{ $model }}"></p>
    @endif
</label>
