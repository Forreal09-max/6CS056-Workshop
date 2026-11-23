<h1>{{ $student->name }}</h1>

<p>Email: {{ $student->email }}</p>
<p>Phone: {{ $student->phone }}</p>
<p>Address: {{ $student->address ?? 'Not provided' }}</p>
<p>Date of birth: {{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</p>

<a href="{{ url('/students') }}">Back to Students</a>
<a href="{{ url('/students/' . $student->id . '/edit') }}">Edit Student</a>