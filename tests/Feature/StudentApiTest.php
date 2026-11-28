<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_collection_returns_wrapped_resources(): void
    {
        $student = Student::create([
            'name' => 'Morgan Student',
            'email' => 'morgan@example.test',
            'phone' => '555-0200',
        ]);

        $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'name',
                    'email',
                    'phone',
                    'address',
                    'date_of_birth',
                    'age',
                ]],
            ])
            ->assertJsonPath('data.0.id', $student->id)
            ->assertJsonPath('data.0.name', 'Morgan Student');
    }

    public function test_valid_student_payload_creates_a_wrapped_resource(): void
    {
        $this->travelTo('2026-11-28 12:00:00');

        $this->postJson('/api/students', [
            'name' => 'Alex Student',
            'email' => 'alex@example.test',
            'phone' => '555-0201',
            'address' => '1 Example Lane',
            'date_of_birth' => '2000-11-29',
        ])->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'email',
                    'phone',
                    'address',
                    'date_of_birth',
                    'age',
                ],
            ])
            ->assertJsonPath('data.name', 'Alex Student')
            ->assertJsonPath('data.date_of_birth', '2000-11-29')
            ->assertJsonPath('data.age', 25);

        $this->assertDatabaseHas('students', [
            'email' => 'alex@example.test',
        ]);
    }

    public function test_student_can_be_retrieved_by_id(): void
    {
        $student = Student::create([
            'name' => 'Jordan Student',
            'email' => 'jordan@example.test',
            'phone' => '555-0202',
        ]);

        $this->getJson("/api/students/{$student->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $student->id)
            ->assertJsonPath('data.name', 'Jordan Student')
            ->assertJsonPath('data.date_of_birth', null)
            ->assertJsonPath('data.age', null);
    }

    public function test_student_can_be_updated_without_changing_their_email(): void
    {
        $student = Student::create([
            'name' => 'Casey Student',
            'email' => 'casey@example.test',
            'phone' => '555-0203',
        ]);

        $this->putJson("/api/students/{$student->id}", [
            'name' => 'Casey Updated',
            'email' => 'casey@example.test',
            'phone' => '555-0204',
            'address' => null,
            'date_of_birth' => null,
        ])->assertOk()
            ->assertJsonPath('data.name', 'Casey Updated')
            ->assertJsonPath('data.email', 'casey@example.test');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Casey Updated',
            'email' => 'casey@example.test',
            'phone' => '555-0204',
        ]);
    }

    public function test_student_update_requires_mandatory_fields(): void
    {
        $student = Student::create([
            'name' => 'Original Student',
            'email' => 'original@example.test',
            'phone' => '555-0208',
        ]);

        $this->putJson("/api/students/{$student->id}", [
            'name' => 'Partial Update',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'phone']);

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Original Student',
        ]);
    }

    public function test_invalid_student_payload_returns_json_validation_errors(): void
    {
        $this->postJson('/api/students', [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        $this->assertDatabaseCount('students', 0);
    }

    public function test_duplicate_student_email_returns_unprocessable_entity(): void
    {
        Student::create([
            'name' => 'First Student',
            'email' => 'duplicate@example.test',
            'phone' => '555-0205',
        ]);

        $this->postJson('/api/students', [
            'name' => 'Second Student',
            'email' => 'duplicate@example.test',
            'phone' => '555-0206',
        ])->assertStatus(422)
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('students', 1);
    }

    public function test_missing_student_returns_not_found(): void
    {
        $this->getJson('/api/students/999999')->assertNotFound();
    }

    public function test_deleting_student_returns_no_content_with_an_empty_body(): void
    {
        $student = Student::create([
            'name' => 'Delete Student',
            'email' => 'delete@example.test',
            'phone' => '555-0207',
        ]);

        $response = $this->deleteJson("/api/students/{$student->id}")
            ->assertNoContent();

        $this->assertSame('', $response->getContent());
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
