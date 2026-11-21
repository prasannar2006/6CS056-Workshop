@props(['type' => 'success'])

@if(session($type))
    <div class="notice" role="status">{{ session($type) }}</div>
@endif
