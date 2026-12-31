@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="field-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes }}
    >
    @error($name)
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
