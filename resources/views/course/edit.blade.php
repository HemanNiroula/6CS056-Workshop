<x-layouts.app title="Edit Course">
    <h1>Edit Course</h1>

    <form action="{{ route('courses.update', $course) }}" method="POST" class="form-card">
        @csrf
        @method('PUT')
        @include('course._form', ['course' => $course])

        <button type="submit" class="button">Update Course</button>
    </form>

    <p class="back-link"><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</x-layouts.app>
