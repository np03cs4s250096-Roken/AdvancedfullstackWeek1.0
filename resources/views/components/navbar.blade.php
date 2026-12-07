<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-mark">TI</span>
            <span class="brand-copy">
                <strong>Training Institute</strong>
                <small>Management portal</small>
            </span>
        </a>
        <div class="nav-links">
        @auth
            @if(auth()->user()?->role === 'admin') {{-- students-admin-only --}}
        <a href="{{ route('students.index') }}"
               class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>
        @endif
            <a href="{{ route('courses.index') }}"
               class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>

            <span class="role-badge">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'View only' }}</span>

            <form method="POST" action="/logout" class="logout-form">
                @csrf
                <button type="submit" class="nav-logout">Log out</button>
            </form>
        @endauth

        @guest
            <a href="/register" class="nav-link">Register</a>
            <a href="/login" class="nav-link nav-login">Log in</a>
        @endguest
        </div>
    </div>
</nav>
