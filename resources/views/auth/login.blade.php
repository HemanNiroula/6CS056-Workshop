<x-layouts.app title="Login">
    <h1>Login</h1>

    <form action="{{ route('login.store') }}" method="POST" class="form-card">
        @csrf

        <x-form-input name="email" label="Email" type="email" autocomplete="username" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />

        <button type="submit" class="button">Login</button>
    </form>

    <p>Don't have an account? <a href="{{ route('register') }}">Register here</a></p>
</x-layouts.app>
