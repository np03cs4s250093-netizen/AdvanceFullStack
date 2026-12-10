<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CoursePolicy
{
    public function view(User $user, Course $course): Response
    {
        return $user->is_admin || $user->id === $course->user_id
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function update(User $user, Course $course): Response
    {
        return $this->view($user, $course);
    }

    public function delete(User $user, Course $course): Response
    {
        return $this->view($user, $course);
    }
}
