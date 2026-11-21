@props(['name', 'label', 'value' => '', 'full' => false])

<div @class(['field', 'full' => $full])>
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @error($name)<span class="error">{{ $message }}</span>@enderror
</div>
