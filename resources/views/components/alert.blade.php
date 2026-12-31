@props(['type' => 'success'])

@if(session($type))
    <div class="flash-banner flash-{{ $type }}">
        {{ session($type) }}
    </div>
@endif
