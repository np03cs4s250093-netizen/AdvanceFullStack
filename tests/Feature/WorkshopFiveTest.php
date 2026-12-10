<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopFiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_requires_a_session_and_course_api_requires_authentication(): void
    {
        $this->get(route('courses.search'))->assertRedirect(route('login'));
        $this->getJson(route('courses.search'))->assertUnauthorized();
        $this->getJson(route('api.courses.index'))->assertUnauthorized();
    }

    public function test_course_search_only_returns_matching_courses_owned_by_the_signed_in_user(): void
    {
        $user = User::factory()->create();
        $ownedCourse = Course::factory()->create(['user_id' => $user->id, 'name' => 'Intro to Laravel']);
        $otherCourse = Course::factory()->create(['user_id' => User::factory()->create()->id, 'name' => 'Laravel APIs']);
        Course::factory()->create(['user_id' => $user->id, 'name' => 'Databases']);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('courses.index'));
        $this->getJson(route('courses.search', ['search' => 'laravel']))
            ->assertOk()->assertJsonCount(1)->assertJsonPath('0.id', $ownedCourse->id);
        $this->getJson(route('courses.search', ['search' => '']))->assertOk()->assertJsonCount(2);
        $this->getJson(route('courses.search', ['search' => 'missing']))->assertOk()->assertExactJson([]);
        $this->get(route('courses.show', $otherCourse))->assertNotFound();
        $this->get(route('courses.edit', $otherCourse))->assertNotFound();
        $this->delete(route('courses.destroy', $otherCourse))->assertNotFound();
        $this->withToken($user->createToken('workshop-test')->plainTextToken)
            ->getJson(route('api.courses.show', $otherCourse))->assertNotFound();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_search_courses_across_owners_and_view_legacy_courses(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $legacyCourse = Course::factory()->create(['name' => 'Laravel Basics']);
        Course::factory()->create(['user_id' => User::factory()->create()->id, 'name' => 'Laravel APIs']);

        $this->actingAs($admin)->getJson(route('courses.search', ['search' => 'laravel']))
            ->assertOk()->assertJsonCount(2);
        $this->get(route('courses.show', $legacyCourse))->assertOk();
    }

    public function test_student_data_paginates_the_filtered_results_in_id_order(): void
    {
        $matches = Student::factory()->count(6)->create(['name' => 'John Smith']);
        Student::factory()->create(['name' => 'Jane Smith']);

        $this->getJson(route('students.data', ['search' => 'john']))
            ->assertOk()
            ->assertJsonCount(5, 'students')
            ->assertJsonPath('students.0.id', $matches[0]->id)
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('students.data', ['search' => 'john', 'page' => 2]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.id', $matches[5]->id)
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('students.data', ['search' => 'missing', 'page' => 2]))
            ->assertOk()->assertExactJson(['students' => [], 'current_page' => 1, 'last_page' => 1]);

        $this->getJson(route('students.data', ['page' => 0]))
            ->assertUnprocessable()->assertJsonValidationErrors('page');
    }
}
