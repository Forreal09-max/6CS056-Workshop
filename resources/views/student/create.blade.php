@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <h1>Create Student</h1>

    <form method="POST" action="{{ route('students.store') }}">
        @csrf

        @include('student._form', ['student' => null])

        <button type="submit">Save Student</button>
        <a href="{{ route('students.index') }}">Cancel</a>
    </form>
@endsection