<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class WorkshopTwoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_students(): void
    {
        $this->get('/')->assertRedirect(route('students.index'));
    }

    public function test_duplicate_student_email_shows_error_and_keeps_input(): void
    {
        $student = Student::factory()->create(['email' => 'student@example.com']);

        $response = $this->from(route('students.create'))->post(route('students.store'), [
            'name' => 'New Student',
            'email' => $student->email,
            'phone' => '0123456789',
        ]);

        $response->assertRedirect(route('students.create'))
            ->assertSessionHasErrors(['email' => 'The email has already been taken.'])
            ->assertSessionHasInput('name', 'New Student');
        $this->assertDatabaseCount('students', 1);
        $this->withCookie(config('session.cookie'), session()->getId())
            ->get(route('students.create'))->assertOk()
            ->assertSee('The email has already been taken.')
            ->assertSee('value="New Student"', false);
    }

    public function test_update_cannot_take_another_students_email(): void
    {
        Student::factory()->create(['email' => 'taken@example.com']);
        $student = Student::factory()->create(['email' => 'original@example.com']);

        $this->from(route('students.edit', $student))->put(route('students.update', $student), [
            'name' => $student->name,
            'email' => 'taken@example.com',
            'phone' => $student->phone,
        ])->assertRedirect(route('students.edit', $student))->assertSessionHasErrors('email');

        $this->assertSame('original@example.com', $student->fresh()->email);
    }

    public function test_empty_student_form_does_not_create_a_record(): void
    {
        $this->from(route('students.create'))->post(route('students.store'), [])
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->assertDatabaseCount('students', 0);
    }

    public function test_student_edit_displays_date_and_detail_displays_age(): void
    {
        $this->travelTo(Carbon::parse('2026-12-07'));
        $student = Student::factory()->create(['date_of_birth' => '2000-01-02']);

        $this->get(route('students.edit', $student))->assertOk()
            ->assertSee('value="2000-01-02"', false);
        $this->get(route('students.show', $student))->assertOk()
            ->assertSee('02 Jan 2000')->assertSee('<strong>Age:</strong> 26', false);
    }

    public function test_missing_records_return_not_found(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('students.show', 9999))->assertNotFound();
        $this->get(route('students.edit', 9999))->assertNotFound();
        $this->put(route('students.update', 9999), [])->assertNotFound();
        $this->delete(route('students.destroy', 9999))->assertNotFound();
        $this->get(route('courses.show', 9999))->assertNotFound();
        $this->get(route('courses.edit', 9999))->assertNotFound();
        $this->put(route('courses.update', 9999), [])->assertNotFound();
        $this->delete(route('courses.destroy', 9999))->assertNotFound();
    }

    public function test_invalid_course_is_rejected_without_saving(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->from(route('courses.create'))->post(route('courses.store'), [
            'name' => '',
            'duration' => 0,
            'fee' => -1,
            'difficulty' => 'Unknown',
            'is_active' => 'invalid',
        ])->assertRedirect(route('courses.create'))
            ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty', 'is_active']);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_unchecking_active_deactivates_course(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $course = Course::factory()->state(['user_id' => $user->id])->create();

        $this->put(route('courses.update', $course), [
            'name' => $course->name,
            'duration' => 8,
            'fee' => '199.99',
            'difficulty' => 'Easy',
            'is_active' => '0',
        ])->assertRedirect(route('courses.show', $course))
            ->assertSessionHas('success', 'Course updated successfully!');

        $this->assertSame(false, $course->fresh()->is_active);
        $this->get(route('courses.edit', $course))->assertOk()
            ->assertSee('type="hidden" name="is_active" value="0"', false)
            ->assertDontSee('checked', false);
    }

    public function test_failed_course_update_keeps_unchecked_status_and_does_not_save(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $course = Course::factory()->state(['user_id' => $user->id])->create(['name' => 'PHP Basics']);

        $this->from(route('courses.edit', $course))->put(route('courses.update', $course), [
            'name' => 'Changed Name',
            'duration' => 0,
            'fee' => '199.99',
            'difficulty' => 'Easy',
            'is_active' => '0',
        ])->assertRedirect(route('courses.edit', $course))
            ->assertSessionHasErrors('duration')->assertSessionHasInput('is_active', '0');

        $this->assertSame('PHP Basics', $course->fresh()->name);
        $this->assertSame(true, $course->fresh()->is_active);
        $this->get(route('courses.edit', $course))->assertOk()
            ->assertSee('value="Changed Name"', false)->assertDontSee('checked', false);
    }

    public function test_student_and_course_pages_share_navigation_and_footer(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('students.index'))->assertOk()
            ->assertSee('Training Institute Management System')
            ->assertSee(route('courses.index'), false)
            ->assertSee('aria-current="page"', false);
        $this->get(route('courses.index'))->assertOk()
            ->assertSee('Training Institute Management System')
            ->assertSee(route('students.index'), false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_student_list_leaves_rows_to_javascript(): void
    {
        Student::factory()->create(['name' => '<script>alert(1)</script>']);

        $this->get(route('students.index'))->assertOk()
            ->assertSee('<tbody id="student-table-body"></tbody>', false)
            ->assertDontSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
