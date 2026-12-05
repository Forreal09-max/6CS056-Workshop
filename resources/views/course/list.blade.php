@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>
    <p>{{ auth()->user()->isAdmin() ? 'Courses from every staff member.' : 'Courses you created.' }}</p>

    <a href="{{ route('courses.create') }}">Create Course</a>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                @if (auth()->user()->isAdmin()) <th>Owner</th> @endif
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->name }}</td>
                    @if (auth()->user()->isAdmin()) <td>{{ $course->user->name }}</td> @endif
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
