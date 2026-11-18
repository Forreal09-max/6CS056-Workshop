@props(['name', 'label', 'type' => 'text', 'value' => null])

<p>
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           value="{{ old($name, $value) }}" {{ $attributes }}>

    @error($name)
        <span>{{ $message }}</span>
    @enderror
</p>