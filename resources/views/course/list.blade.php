<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    <div class="form-group list-search">
        <label for="course-search">Search courses</label>
        <input type="search" id="course-search" placeholder="Search by name" maxlength="255"
            data-endpoint="{{ route('courses.search', absolute: false) }}"
            aria-controls="course-results">
    </div>
    <p id="course-status" class="list-status" role="status"></p>
    <div class="table-wrapper" role="region" aria-label="Courses" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Fee</th>
                    <th scope="col">Difficulty</th>
                    <th scope="col">Active</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="actions">
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <template id="course-row">
        <tr>
            <td data-field="id"></td>
            <td data-field="name"></td>
            <td data-field="duration"></td>
            <td data-field="fee"></td>
            <td data-field="difficulty"></td>
            <td data-field="is_active"></td>
            <td class="actions">
                <a href="{{ route('courses.show', 'RECORD_ID') }}">View</a>
                <a href="{{ route('courses.edit', 'RECORD_ID') }}">Edit</a>
                <x-delete-form :action="route('courses.destroy', 'RECORD_ID')" />
            </td>
        </tr>
    </template>
    <script src="{{ asset('js/list-search.js') }}" defer></script>
</x-layouts.app>
