<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>
    <div class="form-group list-search">
        <label for="student-search">Search students</label>
        <input type="search" id="student-search" placeholder="Search by name" maxlength="255"
            data-endpoint="{{ route('students.data', absolute: false) }}"
            aria-controls="student-table-body">
    </div>
    <p id="student-status" class="list-status" role="status"></p>
    <div class="table-wrapper" role="region" aria-label="Students" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body"></tbody>
        </table>
    </div>
    <nav class="pagination" id="student-pagination" aria-label="Student pages">
        <button type="button" id="student-previous" aria-controls="student-table-body" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" aria-controls="student-table-body" disabled>Next</button>
    </nav>
    <noscript>Enable JavaScript to load students.</noscript>

    <template id="student-row">
        <tr>
            <td data-field="id"></td>
            <td data-field="name"></td>
            <td data-field="email"></td>
            <td data-field="phone"></td>
            <td class="actions">
                <a href="{{ route('students.show', 'RECORD_ID') }}">View</a>
                <a href="{{ route('students.edit', 'RECORD_ID') }}">Edit</a>
                <x-delete-form :action="route('students.destroy', 'RECORD_ID')" />
            </td>
        </tr>
    </template>
    <script src="{{ asset('js/list-search.js') }}" defer></script>
</x-layouts.app>
