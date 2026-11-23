<h1>Students</h1>
<a href="{{ url('/student/create') }}">Create Student</a>
<ul>
    @forelse ($students as $student)
       <li>
    {{ $student->name }} ({{ $student->email }})
    <form method="POST" action="{{ url('/students/' . $student->id) }}"
      onsubmit="return confirm('Delete this student?')">
    @csrf
    @method('DELETE')

    <button type="submit">Delete</button>
</form>
    <a href="{{ url('/students/' . $student->id) }}">View</a>
</li>
    @empty
        <li>No students found.</li>
    @endforelse
</ul>