<nav class="navbar">
    <div class="navbar-content">
        <a class="brand" href="{{ url('/') }}">Training Institute</a>
        <div class="navbar-links">
            @auth
                <a href="{{ route('students.index') }}"
                   @class(['active' => request()->routeIs('students.*')])>Students</a>
                <a href="{{ route('courses.index') }}"
                   @class(['active' => request()->routeIs('courses.*')])>Courses</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="button">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   @class(['active' => request()->routeIs('register', 'register.*')])>Register</a>
                <a href="{{ route('login') }}"
                   @class(['active' => request()->routeIs('login', 'login.*')])>Login</a>
            @endguest
        </div>
    </div>
</nav>
