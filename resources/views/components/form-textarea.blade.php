@props(['name', 'label', 'value' => null])

<p>
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>

    @error($name)
        <span>{{ $message }}</span>
    @enderror
</p>