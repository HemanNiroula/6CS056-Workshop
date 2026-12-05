<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_courses_can_be_created_viewed_updated_and_deleted(): void
    {
        $courseData = [
            'name' => 'Laravel Basics',
            'description' => 'An introduction to Laravel.',
            'duration' => 8,
            'fee' => '250.00',
            'difficulty' => 'Easy',
            'is_active' => '1',
        ];

        $this->get('/courses/create')
            ->assertOk()
            ->assertSee('name="is_active" value="0"', false)
            ->assertSeeText('Training Institute Management System')
            ->assertSee(route('students.index'));

        $this->post('/courses', $courseData)
            ->assertRedirect('/courses')
            ->assertSessionHas('success');

        $course = Course::firstOrFail();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Laravel Basics',
            'is_active' => 1,
        ]);

        $this->get('/courses')
            ->assertOk()
            ->assertSee('Laravel Basics')
            ->assertSeeText('Training Institute Management System')
            ->assertSee(route('students.index'));

        $this->get("/courses/{$course->id}")
            ->assertOk()
            ->assertSee('An introduction to Laravel.')
            ->assertSeeText('Training Institute Management System');

        $this->get("/courses/{$course->id}/edit")
            ->assertOk()
            ->assertSeeText('Training Institute Management System');

        $this->put("/courses/{$course->id}", [
            ...$courseData,
            'name' => 'Laravel Fundamentals',
            'is_active' => '0',
        ])->assertRedirect("/courses/{$course->id}")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Laravel Fundamentals',
            'is_active' => 0,
        ]);

        $this->delete("/courses/{$course->id}")
            ->assertRedirect('/courses')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_invalid_course_data_returns_validation_errors(): void
    {
        $this->from('/courses/create')->post('/courses', [
            'name' => '',
            'description' => [],
            'duration' => 0,
            'fee' => 100000000,
            'difficulty' => 'Expert',
            'is_active' => 'invalid',
        ])->assertRedirect('/courses/create')
            ->assertSessionHasErrors([
                'name',
                'description',
                'duration',
                'fee',
                'difficulty',
                'is_active',
            ]);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_missing_course_returns_not_found(): void
    {
        $this->get(route('courses.show', 999999))->assertNotFound();
    }
}
