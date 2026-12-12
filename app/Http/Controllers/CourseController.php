<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        return view('course.list', ['courses' => $this->visibleCourses($request)->get()]);
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate(['search' => 'nullable|string|max:255']);
        $search = $validated['search'] ?? '';
        $query = $this->visibleCourses($request);

        if ($search !== '') {
            $query->whereLike('name', "%{$search}%");
        }

        return response()->json($query->get()->map(fn (Course $course) => [
            'id' => $course->id,
            'name' => $course->name,
            'owner' => $course->relationLoaded('user') ? $course->user?->name : null,
            'duration' => $course->duration,
            'fee' => number_format($course->fee, 2),
            'difficulty' => $course->difficulty,
            'is_active' => $course->is_active,
            'show_url' => route('courses.show', $course),
            'edit_url' => route('courses.edit', $course),
        ]));
    }

    private function visibleCourses(Request $request): Builder
    {
        $user = $request->user();
        $query = $user->isAdmin()
            ? Course::query()->with('user:id,name')
            : $user->courses()->getQuery();

        return $query->orderBy('name')->orderBy('id');
    }

    public function create()
    {
        return view('course.create', ['course' => new Course(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $request->user()->courses()->create($request->validate($this->rules()));

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0|max:99999999.99',
            'difficulty' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ];
    }
}
