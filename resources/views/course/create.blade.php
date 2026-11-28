<x-layouts.app title="Create Course">
    <h1>Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST" class="form-card">
        @csrf
        @include('course._form', ['course' => $course])

        <button type="submit" class="button">Create Course</button>
    </form>

    <p class="back-link"><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</x-layouts.app>
