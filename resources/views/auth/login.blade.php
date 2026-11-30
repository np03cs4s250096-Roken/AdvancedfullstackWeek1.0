<x-layouts.app title="Login">
    <section class="auth-card">
        <p class="eyebrow">Welcome back</p>
        <h1>Log in to your account</h1>
        <p class="page-description">Access the Training Institute management portal.</p>

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/login" class="auth-form">
            @csrf
            <div class="form-group">
                <label for="email">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn btn-wide">Log in</button>
        </form>
    </section>
</x-layouts.app>
