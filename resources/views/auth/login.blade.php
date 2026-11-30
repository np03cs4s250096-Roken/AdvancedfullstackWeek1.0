<x-layouts.app title="Login">
    <h1>Login</h1>

    @if ($errors->any())
        <div style="color:red">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn">Login</button>
    </form>
</x-layouts.app>
