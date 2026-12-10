<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopThreeTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_api_crud(): void
    {
        $student = [
            'name' => 'Taylor Green',
            'email' => 'taylor@example.test',
            'phone' => '01234567890',
            'date_of_birth' => '2004-05-20',
        ];

        $id = $this->postJson('/api/students', $student)
            ->assertCreated()
            ->assertJsonPath('data.date_of_birth', '2004-05-20')
            ->json('data.id');

        $this->getJson('/api/students')->assertOk()->assertJsonPath('data.0.id', $id);
        $this->getJson("/api/students/$id")->assertOk()->assertJsonPath('data.email', $student['email']);

        $student['name'] = 'Taylor Jones';
        $this->putJson("/api/students/$id", $student)
            ->assertOk()
            ->assertJsonPath('data.name', 'Taylor Jones');
        $this->assertDatabaseHas('students', ['id' => $id, 'name' => 'Taylor Jones']);

        $this->deleteJson("/api/students/$id")->assertNoContent();
        $this->assertDatabaseMissing('students', ['id' => $id]);
        $this->getJson("/api/students/$id")->assertNotFound();
    }

    public function test_student_api_rejects_duplicate_emails(): void
    {
        $student = Student::factory()->create();
        $otherStudent = Student::factory()->create();
        $data = ['name' => 'Taylor Green', 'phone' => '01234567890', 'email' => $student->email];

        $this->postJson('/api/students', $data)->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->putJson("/api/students/$otherStudent->id", $data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_course_api_crud(): void
    {
        $token = User::factory()->create()->createToken('workshop-test');
        $this->withToken($token->plainTextToken);

        $course = ['name' => 'PHP Basics', 'duration' => 4, 'fee' => 19.99, 'difficulty' => 'Easy'];

        $id = $this->postJson('/api/courses', $course)
            ->assertCreated()
            ->assertJsonPath('data.is_active', true)
            ->json('data.id');

        $this->getJson('/api/courses')->assertOk()->assertJsonPath('data.0.id', $id);
        $this->getJson("/api/courses/$id")->assertOk()->assertJsonPath('data.fee', '19.99');

        $course['is_active'] = false;
        $this->patchJson("/api/courses/$id", $course)
            ->assertOk()
            ->assertJsonPath('data.is_active', false);
        $this->assertDatabaseHas('courses', ['id' => $id, 'is_active' => false]);

        $this->deleteJson("/api/courses/$id")->assertNoContent();
        $this->assertDatabaseMissing('courses', ['id' => $id]);
        $this->getJson("/api/courses/$id")->assertNotFound();
    }

    public function test_course_api_rejects_invalid_input(): void
    {
        $token = User::factory()->create()->createToken('workshop-test');
        $this->withToken($token->plainTextToken);

        $this->post('/api/courses', ['duration' => 0, 'fee' => -1, 'difficulty' => 'Unknown'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);
    }
}
