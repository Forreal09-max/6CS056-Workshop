<?php
use App\Models\Course;
use Illuminate\Validation\Rule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', function () {
    return view('student.list', ['students' => Student::all()]);
})->name('students.index');

Route::get('/student/create', function () {
    return view('student.create');
});

Route::post('/student', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    Student::create($validated);

    return redirect('/students');
});
Route::get('/students/{id}', function ($id) {
    $student = Student::findOrFail($id);

    return view('student.detail', ['student' => $student]);
});
Route::get('/students/{id}/edit', function ($id) {
    return view('student.edit', ['student' => Student::findOrFail($id)]);
});

Route::put('/students/{id}', function (Request $request, $id) {
    $student = Student::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student->id)],
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);

    return redirect('/students/' . $student->id);
});
Route::delete('/students/{id}', function ($id) {
    $student = Student::findOrFail($id);
    $student->delete();

    return redirect('/students');
});
$courseRules = [
    'name' => 'required|string|max:255',
    'description' => 'nullable|string',
    'duration' => 'required|integer|min:1',
    'fee' => 'required|numeric|min:0|max:99999999.99',
    'difficulty' => 'required|string|max:255',
    'is_active' => 'required|boolean',
];

Route::get('/courses', function () {
    return view('course.list', ['courses' => \App\Models\Course::all()]);
})->name('courses.index');

Route::get('/courses/create', function () {
    return view('course.create', [
        'course' => new \App\Models\Course(['is_active' => true]),
    ]);
})->name('courses.create');

Route::post('/courses', function (Request $request) use ($courseRules) {
    \App\Models\Course::create($request->validate($courseRules));

    return redirect()->route('courses.index');
})->name('courses.store');

Route::get('/courses/{id}', function ($id) {
    return view('course.detail', ['course' => \App\Models\Course::findOrFail($id)]);
})->name('courses.show');

Route::get('/courses/{id}/edit', function ($id) {
    return view('course.edit', ['course' => \App\Models\Course::findOrFail($id)]);
})->name('courses.edit');

Route::put('/courses/{id}', function (Request $request, $id) use ($courseRules) {
    $course = \App\Models\Course::findOrFail($id);
    $course->update($request->validate($courseRules));

    return redirect()->route('courses.show', $course);
})->name('courses.update');

Route::delete('/courses/{id}', function ($id) {
    \App\Models\Course::findOrFail($id)->delete();

    return redirect()->route('courses.index');
})->name('courses.destroy');