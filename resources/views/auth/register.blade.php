<x-layouts.app title="Register">
    <h1>Register</h1>

    <form action="{{ route('register.store') }}" method="POST" class="form-card">
        @csrf

        <x-form-input name="name" label="Name" autocomplete="name" required />
        <x-form-input name="email" label="Email" type="email" autocomplete="username" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />
        <x-form-input name="password_confirmation" label="Confirm Password" type="password" autocomplete="new-password" required />

        <button type="submit" class="button">Register</button>
    </form>

    <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
</x-layouts.app>
