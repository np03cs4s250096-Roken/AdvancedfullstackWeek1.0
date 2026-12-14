<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 md:flex-row md:items-center md:justify-between md:px-6">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold">TI</span>
            <span class="flex flex-col leading-tight">
                <strong class="text-base">Training Institute</strong>
                <small class="text-xs text-gray-400">Management portal</small>
            </span>
        </a>
        <div class="flex flex-wrap items-center gap-2">
        @auth
            @if(auth()->user()?->role === 'admin') {{-- students-admin-only --}}
        <a href="{{ route('students.index') }}"
               class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                Students
            </a>
        @endif
            <a href="{{ route('courses.index') }}"
               class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                Courses
            </a>

            <span class="rounded-full border border-gray-600 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-gray-300">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'View only' }}</span>

            <form method="POST" action="/logout" class="inline">
                @csrf
                <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700">Log out</button>
            </form>
        @endauth

        @guest
            <a href="/register" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700">Register</a>
            <a href="/login" class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium hover:bg-blue-700">Log in</a>
        @endguest
        </div>
    </div>
</nav>
