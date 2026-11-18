<x-form-input name="name" label="Name" :value="$course->name" required />

<x-form-textarea name="description" label="Description" :value="$course->description" />

<x-form-input name="duration" label="Duration (weeks)" type="number"
              :value="$course->duration" min="1" step="1" required />

<x-form-input name="fee" label="Fee" type="number"
              :value="$course->fee" min="0" max="99999999.99" step="0.01" required />

<x-form-input name="difficulty" label="Difficulty"
              :value="$course->difficulty" required />

<p>
    <input type="hidden" name="is_active" value="0">
    <label>
        <input type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $course->is_active))>
        Active
    </label>
    @error('is_active')
        <span>{{ $message }}</span>
    @enderror
</p>