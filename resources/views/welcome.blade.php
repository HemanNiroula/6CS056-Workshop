<x-layouts.app title="Home">
    <h1>Training Institute Management System</h1>

    @auth
        <p>Manage your courses and access the shared student directory.</p>
    @else
        <p>Register or log in to manage courses and student records.</p>
    @endauth
</x-layouts.app>
