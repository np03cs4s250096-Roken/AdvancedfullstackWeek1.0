<x-layouts.app title="Register">
    <section class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm md:p-8">
        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Join the institute</p>
        <h1 class="mt-1 text-2xl font-bold text-gray-900">Create an account</h1>
        <p class="mt-1 mb-6 text-sm text-gray-500">Register for view-only access to the institute directory.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/register">
            @csrf
            <div class="mb-4">
                <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="mb-4">
                <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="mb-4">
                <label for="password" class="mb-1 block text-sm font-medium text-gray-700">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" required
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Create account</button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            Already registered?
            <a href="/login" class="font-medium text-blue-600 hover:underline">Log in</a>
        </p>
    </section>
</x-layouts.app>
