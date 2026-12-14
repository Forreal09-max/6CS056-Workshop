@props(['name', 'label', 'value' => null])

<div>
    <label class="mb-2 block text-sm font-medium text-slate-700" for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="4"
              @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror {{ $attributes->class(['block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 aria-invalid:border-red-500']) }}>{{ old($name, $value) }}</textarea>

    @error($name)
        <span class="mt-2 block text-sm text-red-600" id="{{ $name }}-error">{{ $message }}</span>
    @enderror
</div>