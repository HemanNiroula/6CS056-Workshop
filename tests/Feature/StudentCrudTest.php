<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_students_can_be_created_viewed_updated_and_deleted(): void
    {
        $studentData = [
            'name' => 'Taylor Student',
            'email' => 'taylor@example.test',
            'phone' => '555-0100',
            'address' => '12 Workshop Road',
            'date_of_birth' => '2000-11-28',
        ];

        $this->get(route('students.create'))
            ->assertOk()
            ->assertSeeText('Training Institute Management System');

        $this->post(route('students.store'), $studentData)
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success');

        $student = Student::query()->firstOrFail();

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'taylor@example.test',
        ]);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('Training Institute Management System')
            ->assertSee('Taylor Student')
            ->assertSee(route('courses.index'));

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSeeText('28 Nov 2000')
            ->assertSeeText('Training Institute Management System');

        $this->get(route('students.edit', $student))
            ->assertOk()
            ->assertSee('value="2000-11-28"', false)
            ->assertSeeText('Training Institute Management System');

        $this->put(route('students.update', $student), [
            ...$studentData,
            'name' => 'Taylor Updated',
        ])->assertRedirect(route('students.show', $student))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Taylor Updated',
            'email' => 'taylor@example.test',
        ]);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_duplicate_student_email_is_rejected_but_own_email_can_be_kept(): void
    {
        $student = Student::create([
            'name' => 'Existing Student',
            'email' => 'existing@example.test',
            'phone' => '555-0101',
        ]);

        $this->from(route('students.create'))
            ->post(route('students.store'), [
                'name' => 'Another Student',
                'email' => 'existing@example.test',
                'phone' => '555-0102',
            ])->assertRedirect(route('students.create'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('students', 1);

        $this->put(route('students.update', $student), [
            'name' => 'Existing Student Updated',
            'email' => 'existing@example.test',
            'phone' => '555-0101',
        ])->assertRedirect(route('students.show', $student))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'existing@example.test',
            'name' => 'Existing Student Updated',
        ]);
    }

    public function test_student_age_is_calculated_and_missing_date_of_birth_is_empty(): void
    {
        $this->travelTo('2026-11-28 12:00:00');

        $studentWithBirthDate = Student::create([
            'name' => 'Older Student',
            'email' => 'older@example.test',
            'phone' => '555-0103',
            'date_of_birth' => '2000-11-29',
        ]);
        $studentWithoutBirthDate = Student::create([
            'name' => 'Student Without Birth Date',
            'email' => 'no-birth-date@example.test',
            'phone' => '555-0104',
        ]);

        $this->get(route('students.show', $studentWithBirthDate))
            ->assertOk()
            ->assertSeeText('Age: 25');

        $this->get(route('students.show', $studentWithoutBirthDate))
            ->assertOk()
            ->assertSeeText('Age: Not provided');
    }

    public function test_missing_student_returns_not_found(): void
    {
        $this->get(route('students.show', 999999))->assertNotFound();
    }
}
