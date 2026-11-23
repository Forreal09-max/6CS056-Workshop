@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1>Create Course</h1>

    <form method="POST" action="{{ route('courses.store') }}">
        @csrf

        @include('course._form', ['course' => $course])

        <button type="submit">Save Course</button>
        <a href="{{ route('courses.index') }}">Cancel</a>
    </form>
@endsection