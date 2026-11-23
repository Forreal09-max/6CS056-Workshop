@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1>Edit Course</h1>

    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')

        @include('course._form', ['course' => $course])

        <button type="submit">Update Course</button>
        <a href="{{ route('courses.show', $course) }}">Cancel</a>
    </form>
@endsection