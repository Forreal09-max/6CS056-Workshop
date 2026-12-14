@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
    <h1 class="text-3xl font-bold tracking-tight">Courses</h1>
    <p class="mt-2 text-sm text-slate-500">{{ auth()->user()->isAdmin() ? 'Courses from every staff member.' : 'Courses you created.' }}</p>

    </div>
    <a class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer disabled:cursor-not-allowed disabled:opacity-40" href="{{ route('courses.create') }}">Create Course</a>
    </div>
    <section class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <p class="border-b border-slate-100 p-5 sm:p-6">
        <label class="mb-2 block text-sm font-medium text-slate-700" for="course-search">Search courses</label>
        <input class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 aria-invalid:border-red-500 sm:max-w-md" type="search" id="course-search" maxlength="255"
               data-endpoint="{{ route('courses.search') }}" aria-controls="course-results">
    </p>
    <p class="px-5 text-sm text-slate-500 empty:hidden" id="course-status" role="status"></p>

    <div class="overflow-x-auto" tabindex="0" role="region" aria-label="Course listing">
    <table class="w-full min-w-[760px] text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
            <tr class="border-b border-slate-100 hover:bg-slate-50">
                <th scope="col" class="whitespace-nowrap px-5 py-4">Name</th>
                @if (auth()->user()->isAdmin()) <th scope="col" class="whitespace-nowrap px-5 py-4">Owner</th> @endif
                <th scope="col" class="whitespace-nowrap px-5 py-4">Duration</th>
                <th scope="col" class="whitespace-nowrap px-5 py-4">Fee</th>
                <th scope="col" class="whitespace-nowrap px-5 py-4">Difficulty</th>
                <th scope="col" class="whitespace-nowrap px-5 py-4">Active</th>
                <th scope="col" class="whitespace-nowrap px-5 py-4">Actions</th>
            </tr>
        </thead>

        <tbody id="course-results" data-show-owner="{{ auth()->user()->isAdmin() ? 1 : 0 }}">
            @forelse ($courses as $course)
                <tr class="border-b border-slate-100 hover:bg-slate-50">
                    <td class="px-5 py-3 align-middle">{{ $course->name }}</td>
                    @if (auth()->user()->isAdmin()) <td class="px-5 py-3 align-middle">{{ $course->user->name }}</td> @endif
                    <td class="px-5 py-3 align-middle">{{ $course->duration }} weeks</td>
                    <td class="px-5 py-3 align-middle">{{ number_format($course->fee, 2) }}</td>
                    <td class="px-5 py-3 align-middle">{{ $course->difficulty }}</td>
                    <td class="px-5 py-3 align-middle">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap px-5 py-3 align-middle">
                        <a class="inline-flex min-h-11 items-center rounded-md px-2 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50 hover:text-blue-900 focus-visible:outline-2 focus-visible:outline-blue-600" href="{{ route('courses.show', $course) }}">View</a>
                        <a class="inline-flex min-h-11 items-center rounded-md px-2 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50 hover:text-blue-900 focus-visible:outline-2 focus-visible:outline-blue-600" href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr class="border-b border-slate-100 hover:bg-slate-50">
                    <td class="px-5 py-6 text-slate-500" colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    </section>
    <template id="course-delete">
        <x-delete-form action="" />
    </template>
    <script type="module" src="{{ asset('js/workshop5.js') }}"></script>
@endsection
