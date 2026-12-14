@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
    <h1 class="text-3xl font-bold tracking-tight">Students</h1>
    <p class="mt-2 text-sm text-slate-500">Browse and manage the institute's student directory.</p>
    </div>
    <a class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" href="{{ route('students.create') }}">Create Student</a>
    </div>
    <section class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <p class="border-b border-slate-100 p-5 sm:p-6">
        <label class="mb-2 block text-sm font-medium text-slate-700" for="student-search">Search students by name or email</label>
        <input class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 aria-invalid:border-red-500 sm:max-w-md" type="search" id="student-search" maxlength="255"
               data-endpoint="{{ route('students.data') }}" aria-controls="student-table-body">
    </p>
    <p class="px-5 text-sm text-slate-500 empty:hidden" id="student-status" role="status">Loading studentsâ€¦</p>

    <div class="overflow-x-auto" tabindex="0" role="region" aria-label="Student listing">
    <table class="w-full min-w-[760px] text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
            <tr class="border-b border-slate-100 hover:bg-slate-50">
                <th scope="col" class="whitespace-nowrap px-5 py-4">ID</th>
                <th scope="col" class="whitespace-nowrap px-5 py-4">Name</th>
                <th scope="col" class="whitespace-nowrap px-5 py-4">Email</th>
                <th scope="col" class="whitespace-nowrap px-5 py-4">Phone</th>
                <th scope="col" class="whitespace-nowrap px-5 py-4">Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body"></tbody>
    </table>
    </div>

    <p class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 p-5 text-sm" aria-label="Student pagination">
        <button class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page" aria-live="polite">Page 1 of 1</span>
        <button class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" type="button" id="student-next" disabled>Next</button>
    </p>
    </section>
    <template id="student-delete">
        <x-delete-form action="" />
    </template>
    <script type="module" src="{{ asset('js/workshop5.js') }}"></script>
@endsection
