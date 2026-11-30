<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>
    <div>
        @auth
            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>
            <a href="{{ route('courses.index') }}"
               class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>

            <form method="POST" action="/logout" style="display:inline">
                @csrf
                <button type="submit">Log Out</button>
            </form>
        @endauth

        @guest
            <a href="/register">Register</a>
            <a href="/login">Login</a>
        @endguest
    </div>
</nav>
