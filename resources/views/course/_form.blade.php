<x-form-input name="name" label="Name" :value="$course->name" required />

<x-form-textarea name="description" label="Description" :value="$course->description" />

<x-form-input name="duration" label="Duration (weeks)" type="number"
              :value="$course->duration" min="1" step="1" required />

<x-form-input name="fee" label="Fee" type="number"
              :value="$course->fee" min="0" max="99999999.99" step="0.01" required />

<x-form-input name="difficulty" label="Difficulty"
              :value="$course->difficulty" required />

<div>
    <input type="hidden" name="is_active" value="0">
    <label class="flex min-h-11 items-center gap-3 text-sm font-medium text-slate-700">
        <input class="size-4 accent-blue-600" type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $course->is_active))>
        Active
    </label>
    @error('is_active')
        <span class="mt-2 block text-sm text-red-600">{{ $message }}</span>
    @enderror
</div>