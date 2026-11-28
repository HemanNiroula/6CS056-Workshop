<x-layouts.app title="Edit Student">
    <h1>Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST" class="form-card">
        @csrf
        @method('PUT')
        <x-students.form :student="$student" />

        <button type="submit" class="button">Update Student</button>
    </form>

    <p class="back-link"><a href="{{ route('students.index') }}">Back to Students</a></p>
</x-layouts.app>
