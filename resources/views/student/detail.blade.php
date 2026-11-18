@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h1>{{ $student->name }}</h1>

    <p>Email: {{ $student->email }}</p>
    <p>Phone: {{ $student->phone }}</p>
    <p>Address: {{ $student->address ?? 'Not provided' }}</p>
    <p>Date of birth: {{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</p>

    <a href="{{ route('students.edit', $student) }}">Edit Student</a>
    <a href="{{ route('students.index') }}">Back to Students</a>
@endsection