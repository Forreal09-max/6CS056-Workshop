<nav class="site-nav" aria-label="Main navigation">
    <a href="{{ route('home') }}" class="site-name">Training Institute</a>
    <div class="nav-links">
        @guest
            <a href="{{ route('register') }}" @if(request()->routeIs('register')) aria-current="page" @endif>Register</a>
            <a href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Login</a>
        @endguest
        @auth
            <a href="{{ route('courses.index') }}" @if(request()->routeIs('courses.*')) aria-current="page" @endif>Courses</a>
            <a href="{{ route('students.index') }}" @if(request()->routeIs('students.*')) aria-current="page" @endif>Students</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="nav-logout" type="submit">Log out</button>
            </form>
        @endauth
    </div>
</nav>
