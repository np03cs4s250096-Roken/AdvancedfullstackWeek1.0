<x-layouts.app title="Course Details">
    <header class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Course details</p>
            <h1 class="text-3xl font-bold text-gray-900">{{ $course->name }}</h1>
            <p class="mt-1 text-gray-500">{{ $course->description ?: 'Program information and enrollment details.' }}</p>
        </div>
        <a href="{{ route('courses.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 md:w-auto">← All courses</a>
    </header>

    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div><span class="block text-sm text-gray-500">Duration</span><strong class="text-lg text-gray-900">{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</strong></div>
            <div><span class="block text-sm text-gray-500">Course fee</span><strong class="text-lg text-gray-900">{{ number_format($course->fee, 2) }}</strong></div>
            <div><span class="block text-sm text-gray-500">Difficulty</span><strong class="text-lg text-gray-900">{{ $course->difficulty }}</strong></div>
            <div><span class="block text-sm text-gray-500">Status</span><strong class="text-lg text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</strong></div>
        </div>
        @can('manage-records')
            <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-gray-200 pt-4">
                <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                <x-delete-form :action="route('courses.destroy', $course)" />
            </div>
        @endcan
    </section>
</x-layouts.app>
