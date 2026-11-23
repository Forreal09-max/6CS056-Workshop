<nav>
    <a href="{{ route('students.index') }}"
       @if (request()->routeIs('students.*')) aria-current="true" @endif>Students</a>

    <a href="{{ route('courses.index') }}"
       @if (request()->routeIs('courses.*')) aria-current="true" @endif>Courses</a>
</nav>