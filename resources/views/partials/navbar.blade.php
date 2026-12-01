<header class="topbar">
    <a class="brand" href="{{ auth()->check() ? route('students.index') : route('login') }}"><span class="brand-mark">N</span><span>Northstar <small>Institute</small></span></a>
    <nav class="nav" aria-label="Main navigation">
        @guest
            <a href="{{ route('register') }}" class="{{ request()->routeIs('register*') ? 'active' : '' }}">Register</a>
            <a href="{{ route('login') }}" class="{{ request()->routeIs('login*') ? 'active' : '' }}">Login</a>
        @endguest
        @auth
            <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
            <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">Students</a>
            <a href="{{ route('devices.index') }}" class="{{ request()->routeIs('devices.*') ? 'active' : '' }}">Device tools</a>
            <form method="POST" action="{{ route('logout') }}" class="nav-logout">
                @csrf
                <button type="submit" class="nav-logout-button">Log out</button>
            </form>
        @endauth
    </nav>
</header>
