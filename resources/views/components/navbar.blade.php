<nav class="navbar">
    <div class="navbar-content">
        <a class="brand" href="{{ route('students.index') }}">Training Institute</a>
        <div class="navbar-links">
            <a href="{{ route('students.index') }}"
               @class(['active' => request()->routeIs('students.*')])>Students</a>
            <a href="{{ route('courses.index') }}"
               @class(['active' => request()->routeIs('courses.*')])>Courses</a>
        </div>
    </div>
</nav>
