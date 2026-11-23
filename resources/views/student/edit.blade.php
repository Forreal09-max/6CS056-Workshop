<h1>Edit Student</h1>

<form method="POST" action="{{ url('/students/' . $student->id) }}">
    @csrf
    @method('PUT')

    <p>
        <label>Name <input name="name" value="{{ old('name', $student->name) }}" required></label>
        @error('name') <span>{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Email <input type="email" name="email" value="{{ old('email', $student->email) }}" required></label>
        @error('email') <span>{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Phone <input type="tel" name="phone" value="{{ old('phone', $student->phone) }}" required></label>
        @error('phone') <span>{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Address <textarea name="address">{{ old('address', $student->address) }}</textarea></label>
        @error('address') <span>{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Date of birth
            <input type="date" name="date_of_birth"
                   value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
        </label>
        @error('date_of_birth') <span>{{ $message }}</span> @enderror
    </p>

    <button type="submit">Update Student</button>
    <a href="{{ url('/students/' . $student->id) }}">Cancel</a>
</form>