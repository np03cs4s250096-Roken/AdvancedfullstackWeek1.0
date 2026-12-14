<x-layouts.app title="Edit Course">
    <header class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Course catalog</p>
        <h1 class="text-3xl font-bold text-gray-900">Edit Course</h1>
    </header>

    <form action="{{ route('courses.update', $course) }}" method="POST" class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        @csrf
        @method('PUT')
        <x-courses.form :course="$course" />

        <div class="mt-6 flex flex-col gap-2 sm:flex-row">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Update Course</button>
            <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
        </div>
    </form>
</x-layouts.app>
