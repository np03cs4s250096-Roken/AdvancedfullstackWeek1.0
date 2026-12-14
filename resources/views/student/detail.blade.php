<x-layouts.app title="Student Details">
    <header class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Student profile</p>
            <h1 class="text-3xl font-bold text-gray-900">{{ $student->name }}</h1>
            <p class="mt-1 text-gray-500">Student information managed by the institute.</p>
        </div>
        <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 md:w-auto">← All students</a>
    </header>

    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div><span class="block text-sm text-gray-500">Email</span><strong class="text-lg text-gray-900 break-words">{{ $student->email }}</strong></div>
            <div><span class="block text-sm text-gray-500">Phone</span><strong class="text-lg text-gray-900">{{ $student->phone }}</strong></div>
            <div><span class="block text-sm text-gray-500">Date of birth</span><strong class="text-lg text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</strong></div>
            <div><span class="block text-sm text-gray-500">Age</span><strong class="text-lg text-gray-900">{{ $student->age ?? 'Not available' }}</strong></div>
            <div class="md:col-span-2"><span class="block text-sm text-gray-500">Address</span><strong class="text-lg text-gray-900">{{ $student->address ?: 'Not provided' }}</strong></div>
        </div>
        @can('manage-records')
            <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-gray-200 pt-4">
                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                <x-delete-form :action="route('students.destroy', $student)" />
            </div>
        @endcan
    </section>
</x-layouts.app>
