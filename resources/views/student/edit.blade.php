@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <h1>Edit Student</h1>

    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')

        @include('student._form', ['student' => $student])

        <button type="submit">Update Student</button>
        <a href="{{ route('students.show', $student) }}">Cancel</a>
    </form>
@endsection