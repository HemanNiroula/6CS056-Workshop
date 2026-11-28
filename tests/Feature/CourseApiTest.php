<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_collection_returns_wrapped_resources(): void
    {
        $course = Course::create([
            'name' => 'API Foundations',
            'duration' => 6,
            'fee' => '199.50',
            'difficulty' => 'Easy',
        ]);

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'name',
                    'description',
                    'duration',
                    'fee',
                    'difficulty',
                    'is_active',
                ]],
            ])
            ->assertJsonPath('data.0.id', $course->id)
            ->assertJsonPath('data.0.fee', '199.50')
            ->assertJsonPath('data.0.is_active', true);
    }

    public function test_valid_course_payload_creates_a_resource_with_a_false_active_status(): void
    {
        $this->postJson('/api/courses', [
            'name' => 'API Foundations',
            'description' => 'A fictional course for API testing.',
            'duration' => 6,
            'fee' => '199.50',
            'difficulty' => 'Easy',
            'is_active' => false,
        ])->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'description',
                    'duration',
                    'fee',
                    'difficulty',
                    'is_active',
                ],
            ])
            ->assertJsonPath('data.name', 'API Foundations')
            ->assertJsonPath('data.fee', '199.50')
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('courses', [
            'name' => 'API Foundations',
            'is_active' => 0,
        ]);
    }

    public function test_course_can_be_retrieved_by_id(): void
    {
        $course = Course::create([
            'name' => 'Resource Basics',
            'duration' => 4,
            'fee' => '120.00',
            'difficulty' => 'Medium',
        ]);

        $this->getJson("/api/courses/{$course->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $course->id)
            ->assertJsonPath('data.name', 'Resource Basics')
            ->assertJsonPath('data.is_active', true);
    }

    public function test_course_can_be_updated_and_saved_inactive(): void
    {
        $course = Course::create([
            'name' => 'Update Course',
            'duration' => 4,
            'fee' => '120.00',
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $this->putJson("/api/courses/{$course->id}", [
            'name' => 'Updated Course',
            'description' => 'Updated description.',
            'duration' => 8,
            'fee' => '250.00',
            'difficulty' => 'Hard',
            'is_active' => false,
        ])->assertOk()
            ->assertJsonPath('data.name', 'Updated Course')
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course',
            'is_active' => 0,
        ]);
    }

    public function test_course_update_requires_mandatory_fields(): void
    {
        $course = Course::create([
            'name' => 'Original Course',
            'duration' => 4,
            'fee' => '120.00',
            'difficulty' => 'Easy',
        ]);

        $this->putJson("/api/courses/{$course->id}", [
            'name' => 'Partial Update',
        ])->assertStatus(422)
            ->assertJsonValidationErrors([
                'duration',
                'fee',
                'difficulty',
                'is_active',
            ]);

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Original Course',
        ]);
    }

    public function test_invalid_course_payload_returns_json_validation_errors(): void
    {
        $this->postJson('/api/courses', [
            'name' => '',
            'duration' => 0,
            'fee' => 100000000,
            'difficulty' => 'Expert',
            'is_active' => 'not-a-boolean',
        ])->assertStatus(422)
            ->assertJsonValidationErrors([
                'name',
                'duration',
                'fee',
                'difficulty',
                'is_active',
            ]);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_missing_course_returns_not_found(): void
    {
        $this->getJson('/api/courses/999999')->assertNotFound();
    }

    public function test_deleting_course_returns_no_content_with_an_empty_body(): void
    {
        $course = Course::create([
            'name' => 'Delete Course',
            'duration' => 4,
            'fee' => '120.00',
            'difficulty' => 'Easy',
        ]);

        $response = $this->deleteJson("/api/courses/{$course->id}")
            ->assertNoContent();

        $this->assertSame('', $response->getContent());
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
