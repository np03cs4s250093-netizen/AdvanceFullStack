<nav class="navbar" aria-label="Main navigation">
    <a href="{{ route('students.index') }}" class="brand">Training Institute</a>
    <div>
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}"
            @if(request()->routeIs('students.*')) aria-current="page" @endif>Students</a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"
            @if(request()->routeIs('courses.*')) aria-current="page" @endif>Courses</a>
    </div>
</nav>
