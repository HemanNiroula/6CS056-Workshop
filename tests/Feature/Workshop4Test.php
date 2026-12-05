<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4Test extends TestCase
{
    use RefreshDatabase;

    public function test_tc01_successful_registration(): void
    {
        $this->get('/register')->assertOk();
        $this->post('/register', $this->registration())->assertRedirect('/courses');
        $this->assertAuthenticatedAs(User::whereEmail('maya.patel@example.test')->sole());
        $this->get('/courses')->assertOk()->assertSee('Logout');
        $this->get('/register')->assertRedirect('/courses');
    }

    public function test_tc02_registration_validation(): void
    {
        User::factory()->create(['email' => 'alex.morgan@example.test']);
        $this->postJson('/register', [])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password', 'password_confirmation']);

        foreach ([
            ['email', 'alex.morgan@example.test', 'email'],
            ['email', 'invalid-email', 'email'],
            ['password_confirmation', 'different-password', 'password'],
            ['password', ['invalid'], 'password'],
            ['name', str_repeat('A', 256), 'name'],
        ] as [$field, $value, $error]) {
            $this->postJson('/register', $this->registration([$field => $value]))
                ->assertUnprocessable()->assertJsonValidationErrors($error);
        }

        foreach ([str_repeat('a', 73), "Password\0example"] as $password) {
            $this->postJson('/register', $this->registration([
                'password' => $password,
                'password_confirmation' => $password,
            ]))->assertUnprocessable()->assertJsonValidationErrors('password');
        }

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_tc03_default_role_and_privilege_escalation_prevention(): void
    {
        $this->post('/register', $this->registration(['role' => 'admin']))->assertRedirect('/courses');
        $this->assertSame('user', auth()->user()->role);
        $this->assertDatabaseHas('users', ['email' => 'maya.patel@example.test', 'role' => 'user']);
    }

    public function test_tc04_successful_login(): void
    {
        $user = User::factory()->create();
        $this->get('/students')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Register');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/students');
        $this->assertAuthenticatedAs($user);
        $this->get('/login')->assertRedirect('/courses');
        $this->get('/')->assertOk()->assertSee(route('courses.index'), false);
    }

    public function test_tc05_invalid_login_credentials(): void
    {
        $user = User::factory()->create();

        foreach ([$user->email, 'unknown@example.test'] as $email) {
            $this->from('/login')->post('/login', ['email' => $email, 'password' => 'incorrect'])
                ->assertRedirect('/login')
                ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.'])
                ->assertSessionMissing('_old_input.password');
        }

        $this->postJson('/login', ['email' => 'bad-email', 'password' => []])
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_tc06_protected_course_and_student_routes(): void
    {
        $this->get('/')->assertOk();
        $this->post('/logout')->assertRedirect('/login');

        foreach (['courses', 'students'] as $resource) {
            foreach ([
                ['GET', ''], ['GET', '/create'], ['POST', ''], ['GET', '/1'],
                ['GET', '/1/edit'], ['PUT', '/1'], ['PATCH', '/1'], ['DELETE', '/1'],
            ] as [$method, $path]) {
                $this->call($method, "/$resource$path")->assertRedirect('/login');
            }
        }
    }

    public function test_tc07_logout_invalidates_session_and_blocks_protected_routes(): void
    {
        $this->actingAs(User::factory()->create())->withSession(['marker' => true]);
        $session = $this->app['session.store'];
        $previousToken = $session->token();
        $previousId = $session->getId();

        $this->get('/logout')->assertMethodNotAllowed();
        $this->post('/logout')->assertRedirect('/login')->assertSessionMissing('marker');
        $this->assertNotSame($previousId, $session->getId());
        $this->assertNotSame($previousToken, $session->token());
        $this->assertGuest();
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
    }

    public function test_tc08_session_id_regenerates_after_login(): void
    {
        $user = User::factory()->create();
        $this->withSession(['marker' => true]);
        $session = $this->app['session.store'];
        $previousId = $session->getId();
        $previousToken = $session->token();

        $this->withCookie($session->getName(), $previousId)
            ->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/courses')->assertSessionHas('marker', true);

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousId, $session->getId());
        $this->assertNotSame($previousToken, $session->token());
    }

    public function test_tc09_password_is_stored_as_a_hash(): void
    {
        $this->post('/register', $this->registration())->assertRedirect('/courses');
        $user = User::whereEmail('maya.patel@example.test')->sole();

        $this->assertNotSame('WorkshopPassword123', $user->password);
        $this->assertTrue(Hash::check('WorkshopPassword123', $user->password));
    }

    public function test_password_that_resembles_a_hash_is_treated_as_plain_text(): void
    {
        $password = Hash::make('ExamplePassword123');

        $this->post('/register', $this->registration([
            'password' => $password,
            'password_confirmation' => $password,
        ]))->assertRedirect('/courses');

        $user = User::whereEmail('maya.patel@example.test')->sole();

        $this->assertNotSame($password, $user->password);
        $this->assertTrue(Hash::check($password, $user->password));
    }

    public function test_tc10_owner_isolation(): void
    {
        [$owner, $other] = User::factory()->count(2)->create();
        $course = $owner->courses()->create($this->courseData('Big Data'));
        $visible = $other->courses()->create($this->courseData('Web Development'));
        $uri = route('courses.show', $course);

        $this->actingAs($other)->get('/courses')->assertOk()->assertSee($visible->name)->assertDontSee($course->name);
        $this->get($uri)->assertForbidden();
        $this->get("$uri/edit")->assertForbidden();
        $this->put($uri, $this->courseData('Data Analytics'))->assertForbidden();
        $this->delete($uri)->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Big Data', 'user_id' => $owner->id]);
    }

    public function test_tc11_administrator_can_manage_all_courses(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);
        $admin = User::whereEmail('admin@example.com')->sole();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));

        [$firstOwner, $secondOwner] = User::factory()->count(2)->create();
        $first = $firstOwner->courses()->create($this->courseData('Artificial Intelligence'));
        $second = $secondOwner->courses()->create($this->courseData('Cyber Security'));
        $firstUri = route('courses.show', $first);
        $secondUri = route('courses.show', $second);

        $this->actingAs($admin)->get('/courses')->assertOk()->assertSee($first->name)->assertSee($second->name);
        $this->get($firstUri)->assertOk();
        $this->get("$secondUri/edit")->assertOk();
        $this->put($firstUri, $this->courseData('Applied Artificial Intelligence') + ['user_id' => $admin->id])->assertRedirect($firstUri);
        $this->assertDatabaseHas('courses', ['id' => $first->id, 'name' => 'Applied Artificial Intelligence', 'user_id' => $firstOwner->id]);
        $this->delete($secondUri)->assertRedirect('/courses');
        $this->assertModelMissing($second);
        $this->get('/courses/create')->assertOk();
        $this->post('/courses', $this->courseData('Software Engineering'))->assertRedirect('/courses');
        $this->assertDatabaseHas('courses', ['name' => 'Software Engineering', 'user_id' => $admin->id]);
    }

    public function test_tc12_course_creation_uses_the_authenticated_owner(): void
    {
        [$user, $other] = User::factory()->count(2)->create();
        $this->actingAs($user)->post('/courses', $this->courseData('Database Management') + ['user_id' => $other->id])
            ->assertRedirect('/courses');

        $this->assertSame($user->id, $user->courses()->sole()->user->id);
        $this->assertDatabaseHas('courses', ['name' => 'Database Management', 'user_id' => $user->id]);
    }

    public function test_regular_user_can_manage_own_course(): void
    {
        [$user, $other] = User::factory()->count(2)->create();
        $this->actingAs($user)->get('/courses/create')->assertOk();
        $this->post('/courses', $this->courseData('Web Development'))->assertRedirect('/courses');
        $course = $user->courses()->sole();
        $uri = route('courses.show', $course);

        $this->get($uri)->assertOk()->assertSee('Web Development');
        $this->get("$uri/edit")->assertOk();
        $this->put($uri, $this->courseData('Advanced Web Development') + ['user_id' => $other->id])->assertRedirect($uri);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Advanced Web Development', 'user_id' => $user->id]);
        $this->delete($uri)->assertRedirect('/courses');
        $this->assertModelMissing($course);
    }

    public function test_students_are_shared_between_authenticated_users(): void
    {
        [$first, $second] = User::factory()->count(2)->create();
        $data = ['name' => 'Aisha Khan', 'email' => 'aisha.khan@example.test', 'phone' => '01632 960101'];

        $this->actingAs($first)->get('/students/create')->assertOk();
        $this->post('/students', $data)->assertRedirect('/students');
        $student = Student::whereEmail($data['email'])->sole();
        $uri = route('students.show', $student);

        $this->actingAs($second)->get('/students')->assertOk()->assertSee('Aisha Khan');
        $this->get($uri)->assertOk();
        $this->get("$uri/edit")->assertOk();
        $this->put($uri, array_replace($data, ['name' => 'Aisha Rahman']))->assertRedirect($uri);
        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Aisha Rahman']);
        $this->delete($uri)->assertRedirect('/students');
        $this->assertModelMissing($student);
    }

    private function registration(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Maya Patel',
            'email' => 'maya.patel@example.test',
            'password' => 'WorkshopPassword123',
            'password_confirmation' => 'WorkshopPassword123',
        ], $overrides);
    }

    private function courseData(string $name): array
    {
        return ['name' => $name, 'duration' => 12, 'fee' => 325, 'difficulty' => 'Medium', 'is_active' => true];
    }
}
