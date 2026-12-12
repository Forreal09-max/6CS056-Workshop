@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>
    <a href="{{ route('students.create') }}">Create Student</a>

    <p>
        <label for="student-search">Search students by name or email</label>
        <input type="search" id="student-search" maxlength="255"
               data-endpoint="{{ route('students.data') }}" aria-controls="student-table-body">
    </p>
    <p id="student-status" role="status">Loading students…</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body"></tbody>
    </table>

    <p aria-label="Student pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page" aria-live="polite">Page 1 of 1</span>
        <button type="button" id="student-next" disabled>Next</button>
    </p>
    <template id="student-delete">
        <x-delete-form action="" />
    </template>
    <script type="module" src="{{ asset('js/workshop5.js') }}"></script>
@endsection
