@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    <ul>
        @forelse ($students as $student)
            <li>
                {{ $student->name }} ({{ $student->email }})
                <a href="{{ route('students.show', $student) }}">View</a>
                <x-delete-form :action="route('students.destroy', $student)" />
            </li>
        @empty
            <li>No students found.</li>
        @endforelse
    </ul>
@endsection