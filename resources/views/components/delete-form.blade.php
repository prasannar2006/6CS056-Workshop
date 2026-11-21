@props([
    'action',
    'label' => 'Delete',
    'confirmation' => 'Are you sure you want to delete this record?',
])

<form action="{{ $action }}" method="POST" class="inline-form" onsubmit="return confirm(@js($confirmation))">
    @csrf
    @method('DELETE')
    <button type="submit" {{ $attributes->merge(['class' => 'icon-link']) }}>{{ $label }}</button>
</form>
