<x-layouts.app title="Create Student">
    <header class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Student directory</p>
            <h1 class="text-3xl font-bold text-gray-900">Add a student</h1>
            <p class="mt-1 text-gray-500">Add a student record to the institute directory.</p>
        </div>
        <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 md:w-auto">← All students</a>
    </header>

    <form action="{{ route('students.store') }}" method="POST" class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        @csrf
        <x-students.form :student="new \App\Models\Student()" />

        <div class="mt-6 flex flex-col gap-2 sm:flex-row">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Save student</button>
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
        </div>
    </form>
</x-layouts.app>
