<nav class="bg-slate-900 px-4 py-4 text-white sm:px-6 lg:px-8" aria-label="Main navigation">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-white">Training Institute</a>
    <div class="flex flex-wrap items-center gap-2 text-sm">
        @guest
            <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center rounded-lg px-4 py-2.5 font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white aria-[current=page]:bg-blue-600 aria-[current=page]:text-white focus-visible:outline-2 focus-visible:outline-white" @if(request()->routeIs('register')) aria-current="page" @endif>Register</a>
            <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-lg px-4 py-2.5 font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white aria-[current=page]:bg-blue-600 aria-[current=page]:text-white focus-visible:outline-2 focus-visible:outline-white" @if(request()->routeIs('login')) aria-current="page" @endif>Login</a>
        @endguest
        @auth
            <a href="{{ route('courses.index') }}" class="inline-flex min-h-11 items-center rounded-lg px-4 py-2.5 font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white aria-[current=page]:bg-blue-600 aria-[current=page]:text-white focus-visible:outline-2 focus-visible:outline-white" @if(request()->routeIs('courses.*')) aria-current="page" @endif>Courses</a>
            <a href="{{ route('students.index') }}" class="inline-flex min-h-11 items-center rounded-lg px-4 py-2.5 font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white aria-[current=page]:bg-blue-600 aria-[current=page]:text-white focus-visible:outline-2 focus-visible:outline-white" @if(request()->routeIs('students.*')) aria-current="page" @endif>Students</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="min-h-11 cursor-pointer rounded-lg px-4 py-2.5 font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white focus-visible:outline-2 focus-visible:outline-white" type="submit">Log out</button>
            </form>
        @endauth
    </div>
    </div>
</nav>
