<x-layouts.app title="Create Student">
    <h1>Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST" class="form-card">
        @csrf
        <x-students.form :student="$student" />

        <button type="submit" class="button">Create Student</button>
    </form>

    <p class="back-link"><a href="{{ route('students.index') }}">Back to Students</a></p>
</x-layouts.app>
