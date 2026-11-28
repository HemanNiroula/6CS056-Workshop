<x-layouts.app title="Course Details">
    <h1>Course Details</h1>

    <section class="detail-card">
        <p><strong>ID:</strong> {{ $course->id }}</p>
        <p><strong>Name:</strong> {{ $course->name }}</p>
        <p><strong>Description:</strong> {{ $course->description ?: 'Not provided' }}</p>
        <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
        <p><strong>Fee:</strong> {{ $course->fee }}</p>
        <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
        <p><strong>Status:</strong> {{ $course->is_active ? 'Active' : 'Inactive' }}</p>
    </section>

    <p>
        <a class="button" href="{{ route('courses.edit', $course) }}">Edit Course</a>
        <a class="back-link" href="{{ route('courses.index') }}">Back to Courses</a>
    </p>
</x-layouts.app>
