@props(['name', 'label', 'type' => 'text', 'value' => '', 'full' => false])

<div @class(['field', 'full' => $full])>
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $attributes }}>
    @error($name)<span class="error">{{ $message }}</span>@enderror
</div>
