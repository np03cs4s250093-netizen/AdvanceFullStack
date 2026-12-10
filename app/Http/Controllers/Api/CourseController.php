<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return CourseResource::collection(Course::visibleTo($request->user())->get());
    }

    public function store(StoreCourseRequest $request): JsonResponse
    {
        $course = $request->user()->courses()->create($request->validated());

        return (new CourseResource($course->refresh()))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Course $course): CourseResource
    {
        Gate::authorize('view', $course);

        return new CourseResource($course);
    }

    public function update(UpdateCourseRequest $request, Course $course): CourseResource
    {
        Gate::authorize('update', $course);

        $course->update($request->validated());

        return new CourseResource($course->refresh());
    }

    public function destroy(Course $course): Response
    {
        Gate::authorize('delete', $course);

        $course->delete();

        return response()->noContent();
    }
}
