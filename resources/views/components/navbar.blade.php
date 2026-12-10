<nav class="navbar" aria-label="Main navigation">
    <a href="{{ route('students.index') }}" class="brand">Training Institute</a>
    <div>
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}"
            @if(request()->routeIs('students.*')) aria-current="page" @endif>Students</a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"
            @if(request()->routeIs('courses.*')) aria-current="page" @endif>Courses</a>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-button">Sign out</button>
            </form>
        @else
            <a href="{{ route('login') }}">Sign in</a>
        @endauth
    </div>
</nav>
