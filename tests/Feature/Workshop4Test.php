<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4Test extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'Workshop-Test-2026!';

    private function registrationData(): array
    {
        return [
            'name' => 'River Shah',
            'email' => 'river@example.test',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
        ];
    }

    private function courseData(string $name): array
    {
        return [
            'name' => $name,
            'description' => 'A practical course with weekly exercises.',
            'duration' => 6,
            'fee' => 1200,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];
    }

    public function test_01_valid_registration_creates_and_authenticates_the_user(): void
    {
        $this->get('/register')->assertOk();
        $this->post('/register', $this->registrationData())
            ->assertSessionHasNoErrors()->assertRedirect();

        $user = User::where('email', 'river@example.test')->sole();
        $this->assertSame('River Shah', $user->name);
        $this->assertAuthenticatedAs($user);
        $this->get(route('courses.index'))->assertOk();
    }

    public function test_02_registration_rejects_all_four_invalid_input_cases(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);
        $data = $this->registrationData();

        $this->post('/register', [...$data, 'email' => 'existing@example.test'])
            ->assertSessionHasErrors('email');
        $this->post('/register', [...$data, 'email' => 'invalid-format'])
            ->assertSessionHasErrors('email');
        $this->post('/register', [])
            ->assertSessionHasErrors(['name', 'email', 'password']);
        $this->post('/register', [...$data, 'password_confirmation' => 'Different123!'])
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_03_new_users_receive_the_user_role_and_cannot_claim_admin(): void
    {
        $this->post('/register', $this->registrationData())->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'river@example.test', 'role' => 'user']);
        $this->post('/logout')->assertRedirect();

        $this->post('/register', [
            ...$this->registrationData(),
            'email' => 'second@example.test',
            'role' => 'admin',
        ]);
        $this->assertDatabaseHas('users', ['email' => 'second@example.test', 'role' => 'user']);
    }

    public function test_04_valid_login_authenticates_an_existing_user(): void
    {
        $user = User::factory()->create(['password' => Hash::make(self::PASSWORD)]);

        $this->get('/login')->assertOk();
        $this->post('/login', ['email' => $user->email, 'password' => self::PASSWORD])
            ->assertSessionHasNoErrors()->assertRedirect();

        $this->assertAuthenticatedAs($user);
        $this->get(route('students.index'))->assertOk();
    }

    public function test_05_wrong_password_and_unknown_email_show_the_same_error(): void
    {
        $user = User::factory()->create(['password' => Hash::make(self::PASSWORD)]);

        $this->post('/login', ['email' => $user->email, 'password' => 'Incorrect-Test-2026!'])
            ->assertSessionHasErrors();
        $wrongPasswordMessage = session('errors')->first();
        $this->assertNotEmpty($wrongPasswordMessage);
        $this->assertGuest();

        $this->post('/login', ['email' => 'unknown@example.test', 'password' => 'Incorrect-Test-2026!'])
            ->assertSessionHasErrors();
        $this->assertSame($wrongPasswordMessage, session('errors')->first());
        $this->assertGuest();
    }

    public function test_06_guests_are_redirected_from_all_course_and_student_routes(): void
    {
        $owner = User::factory()->create();
        $course = $owner->courses()->create($this->courseData('Guest route check'));
        $student = Student::create([
            'name' => 'Mina',
            'email' => 'mina@example.test',
            'phone' => '9800000001',
        ]);

        foreach (['courses' => $course, 'students' => $student] as $resource => $record) {
            $this->get(route("$resource.index"))->assertRedirect(route('login'));
            $this->get(route("$resource.create"))->assertRedirect(route('login'));
            $this->post(route("$resource.store"), [])->assertRedirect(route('login'));
            $this->get(route("$resource.show", $record))->assertRedirect(route('login'));
            $this->get(route("$resource.edit", $record))->assertRedirect(route('login'));
            $this->put(route("$resource.update", $record), [])->assertRedirect(route('login'));
            $this->delete(route("$resource.destroy", $record))->assertRedirect(route('login'));
        }
        $this->assertDatabaseCount('courses', 1);
        $this->assertDatabaseCount('students', 1);
    }

    public function test_07_post_logout_clears_the_session_and_protects_both_resources(): void
    {
        $user = User::factory()->create(['password' => Hash::make(self::PASSWORD)]);
        $this->post('/login', ['email' => $user->email, 'password' => self::PASSWORD])
            ->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($user);
        $this->withCookie(session()->getName(), session()->getId());
        $this->withSession(['workshop_marker' => 'before logout']);
        session()->save();
        $this->get(route('courses.index'))->assertOk()->assertSessionHas('workshop_marker', 'before logout');
        $previousToken = session()->token();

        $this->post('/logout')->assertRedirect()->assertSessionMissing('workshop_marker');
        $this->assertGuest();
        $this->assertNotEmpty(session()->token());
        $this->assertNotSame($previousToken, session()->token());
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
    }

    public function test_08_logging_in_again_regenerates_the_session_id(): void
    {
        $user = User::factory()->create(['password' => Hash::make(self::PASSWORD)]);
        $credentials = ['email' => $user->email, 'password' => self::PASSWORD];

        $this->post('/login', $credentials)->assertSessionHasNoErrors();
        $firstLoginId = session()->getId();
        $cookieName = session()->getName();
        $this->withCookie($cookieName, $firstLoginId)->post('/logout')->assertRedirect();
        $loggedOutId = session()->getId();

        $this->withCookie($cookieName, $loggedOutId)->get('/login')->assertOk();
        $this->assertSame($loggedOutId, session()->getId(), 'The login form retained the guest session.');
        $this->post('/login', $credentials)->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($loggedOutId, session()->getId());
        $this->assertNotSame($firstLoginId, session()->getId());
    }

    public function test_09_the_stored_password_is_a_verifiable_hash(): void
    {
        $this->post('/register', $this->registrationData())->assertSessionHasNoErrors();
        $stored = User::where('email', 'river@example.test')->sole()->getRawOriginal('password');

        $this->assertNotSame(self::PASSWORD, $stored);
        $this->assertTrue(Hash::check(self::PASSWORD, $stored));
        $this->assertFalse(Hash::check('Another-Password', $stored));
    }

    public function test_10_regular_users_cannot_list_view_edit_update_or_delete_another_owners_course(): void
    {
        $viewer = User::factory()->create();
        $owner = User::factory()->create();
        $own = $viewer->courses()->create($this->courseData('Visible own course'));
        $other = $owner->courses()->create($this->courseData('Private course for another staff member'));

        $this->actingAs($viewer)->get(route('courses.index'))->assertOk()
            ->assertSeeText($own->name)->assertDontSeeText($other->name);
        $this->get(route('courses.show', $other))->assertForbidden();
        $this->get(route('courses.edit', $other))->assertForbidden();
        $this->put(route('courses.update', $other), $this->courseData('Attempted rename'))->assertForbidden();
        $this->delete(route('courses.destroy', $other))->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $other->id, 'name' => $other->name, 'user_id' => $owner->id]);
    }

    public function test_11_the_administrator_can_manage_courses_across_multiple_owners(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $firstOwner = User::factory()->create();
        $secondOwner = User::factory()->create();
        $first = $firstOwner->courses()->create($this->courseData('Design fundamentals'));
        $second = $secondOwner->courses()->create($this->courseData('Systems fundamentals'));

        $this->actingAs($admin)->get(route('courses.index'))->assertOk()
            ->assertSeeText($first->name)->assertSeeText($second->name);
        foreach ([$first, $second] as $course) {
            $this->get(route('courses.show', $course))->assertOk()->assertSeeText($course->name);
            $this->get(route('courses.edit', $course))->assertOk();
            $newName = $course->name.' updated';
            $this->put(route('courses.update', $course), $this->courseData($newName))
                ->assertSessionHasNoErrors()->assertRedirect();
            $this->assertDatabaseHas('courses', ['id' => $course->id, 'user_id' => $course->user_id, 'name' => $newName]);
            $this->delete(route('courses.destroy', $course))->assertRedirect();
            $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        }
        $this->post(route('courses.store'), $this->courseData('Admin-created course'))
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('courses', ['name' => 'Admin-created course', 'user_id' => $admin->id]);
    }

    public function test_12_new_courses_belong_to_the_signed_in_user_even_if_another_id_is_submitted(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($owner)->post(route('courses.store'), [
            ...$this->courseData('Practical PHP'),
            'user_id' => $other->id,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('courses', ['name' => 'Practical PHP', 'user_id' => $owner->id]);
        $this->assertSame($owner->id, $owner->courses()->sole()->user->id);
        $this->assertSame(0, $other->courses()->count());
    }

    public function test_13_students_remain_shared_between_staff_and_administrators(): void
    {
        $creator = User::factory()->create();
        $data = ['name' => 'Mina Shah', 'email' => 'mina@example.test', 'phone' => '9800000001'];

        foreach (['user', 'admin'] as $role) {
            $colleague = User::factory()->create(['role' => $role]);
            $this->actingAs($creator)->post(route('students.store'), $data)->assertSessionHasNoErrors()->assertRedirect();
            $student = Student::where('email', $data['email'])->sole();
            $this->actingAs($colleague)->getJson(route('students.data'))->assertOk()->assertJsonPath('students.0.name', $data['name']);
            $this->get(route('students.show', $student))->assertOk()->assertSeeText($data['name']);
            $this->get(route('students.edit', $student))->assertOk();
            $this->put(route('students.update', $student), [...$data, 'name' => 'Mina R. Shah'])
                ->assertSessionHasNoErrors()->assertRedirect();
            $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Mina R. Shah']);
            $this->delete(route('students.destroy', $student))->assertRedirect();
            $this->assertDatabaseMissing('students', ['id' => $student->id]);
        }
    }

    public function test_14_a_regular_owner_can_manage_their_own_course(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner)->post(route('courses.store'), $this->courseData('Weekly seminar'))
            ->assertSessionHasNoErrors()->assertRedirect();
        $course = $owner->courses()->sole();
        $this->get(route('courses.show', $course))->assertOk()->assertSeeText('Weekly seminar');
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), $this->courseData('Evening seminar'))
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Evening seminar']);
        $this->delete(route('courses.destroy', $course))->assertRedirect();
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_15_navigation_changes_after_login_and_logout_requires_post(): void
    {
        $this->get('/')->assertOk()->assertSee('/login')->assertSee('/register')->assertDontSee('/logout');
        $this->actingAs(User::factory()->create())->get(route('students.index'))->assertOk()
            ->assertSee('/courses')->assertSee('/students')->assertSee('/logout')
            ->assertDontSee('/login')->assertDontSee('/register');
        $this->get('/logout')->assertMethodNotAllowed();
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect();
        $this->assertGuest();
    }

    public function test_16_database_seeding_provisions_a_single_administrator(): void
    {
        config(['workshop.admin_email' => 'admin@example.test', 'workshop.admin_password' => self::PASSWORD]);
        $this->seed(DatabaseSeeder::class);
        $this->seed(AdminSeeder::class);
        $this->assertSame(1, User::where('role', 'admin')->count());
        $admin = User::where('role', 'admin')->sole();
        $this->assertNotEmpty($admin->email);
        $this->assertNotEmpty($admin->getRawOriginal('password'));
        $this->assertTrue(Hash::check(self::PASSWORD, $admin->getRawOriginal('password')));
    }
}
