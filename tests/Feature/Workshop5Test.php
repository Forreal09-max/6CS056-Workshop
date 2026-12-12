<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5Test extends TestCase
{
    use RefreshDatabase;

    public function test_data_routes_require_authentication(): void
    {
        $this->getJson(route('courses.search'))->assertUnauthorized();
        $this->getJson(route('students.data'))->assertUnauthorized();
    }

    public function test_course_search_filters_names_and_respects_course_ownership(): void
    {
        $viewer = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = [
            'duration' => 6,
            'fee' => 1200,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];
        $own = $viewer->courses()->create(['name' => 'Laravel Basics', ...$course]);
        $private = $other->courses()->create(['name' => 'Laravel Advanced', ...$course]);
        $viewer->courses()->create(['name' => 'Web Design', ...$course]);

        $this->actingAs($viewer)->getJson(route('courses.search', ['search' => 'laravel']))
            ->assertOk()->assertJsonCount(1)->assertJsonPath('0.name', $own->name);
        $this->getJson(route('courses.search'))->assertOk()->assertJsonCount(2);
        $this->getJson(route('courses.search', ['search' => 'missing']))->assertExactJson([]);
        $this->get(route('courses.show', $private))->assertForbidden();

        $this->actingAs($admin)->getJson(route('courses.search', ['search' => 'laravel']))
            ->assertOk()->assertJsonCount(2)->assertJsonPath('0.owner', $other->name)
            ->assertJsonPath('0.name', $private->name)->assertJsonPath('1.name', $own->name);
    }

    public function test_student_page_is_a_shell_and_data_is_filtered_before_paging(): void
    {
        foreach (range(1, 12) as $number) {
            $suffix = sprintf('%02d', $number);
            Student::create([
                'name' => "John $suffix",
                'email' => "student$suffix@example.test",
                'phone' => '5550100',
            ]);
        }
        Student::create([
            'name' => 'Avery Example',
            'email' => 'avery@example.test',
            'phone' => '5550101',
        ]);

        $this->actingAs(User::factory()->create())->get(route('students.index'))
            ->assertOk()->assertSee('student-table-body')->assertDontSeeText('John 01');

        $this->getJson(route('students.data'))->assertOk()->assertJsonCount(10, 'students')
            ->assertJsonPath('students.0.name', 'Avery Example')
            ->assertJsonPath('current_page', 1)->assertJsonPath('last_page', 2);
        $this->getJson(route('students.data', ['search' => 'john', 'page' => 2]))
            ->assertOk()->assertJsonCount(2, 'students')->assertJsonPath('students.0.name', 'John 11')
            ->assertJsonPath('current_page', 2)->assertJsonPath('last_page', 2);
        $this->getJson(route('students.data', ['search' => 'student03@example.test', 'page' => 9]))
            ->assertOk()->assertJsonCount(1, 'students')->assertJsonPath('students.0.name', 'John 03')
            ->assertJsonPath('current_page', 1)->assertJsonPath('last_page', 1);
        $this->getJson(route('students.data', ['search' => 'missing']))
            ->assertOk()->assertExactJson(['students' => [], 'current_page' => 1, 'last_page' => 1]);
    }

    public function test_invalid_search_and_page_values_return_422(): void
    {
        $this->actingAs(User::factory()->create());
        $this->getJson(route('courses.search', ['search' => ['php']]))
            ->assertUnprocessable()->assertJsonValidationErrors('search');
        $this->getJson(route('students.data', ['page' => 0, 'search' => ['john']]))
            ->assertUnprocessable()->assertJsonValidationErrors(['page', 'search']);
    }
}
