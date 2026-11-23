<h1>Create Student</h1>

<form method="POST" action="{{ url('/student') }}">
    @csrf

    <p>
        <label>Name <input name="name" value="{{ old('name') }}" required></label>
        @error('name') <span>{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
        @error('email') <span>{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Phone <input type="tel" name="phone" value="{{ old('phone') }}" required></label>
        @error('phone') <span>{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Address <textarea name="address">{{ old('address') }}</textarea></label>
        @error('address') <span>{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Date of birth <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"></label>
        @error('date_of_birth') <span>{{ $message }}</span> @enderror
    </p>

    <button type="submit">Save Student</button>
    <a href="{{ url('/students') }}">Back to Students</a>
</form>