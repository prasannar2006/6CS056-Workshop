<header class="topbar">
    <a class="brand" href="{{ route('students.index') }}"><span class="brand-mark">N</span><span>Northstar <small>Institute</small></span></a>
    <nav class="nav" aria-label="Main navigation">
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">Students</a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
        <a href="{{ route('devices.index') }}" class="{{ request()->routeIs('devices.*') ? 'active' : '' }}">Device tools</a>
    </nav>
</header>
