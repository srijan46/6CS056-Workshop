<nav>
    <a href="{{ url('/') }}">Home</a>

    @guest
        <a href="{{ route('register') }}">Register</a>
        <a href="{{ route('login') }}">Login</a>
    @endguest

    @auth
        <a href="{{ url('/courses') }}">Courses</a>
        <a href="{{ url('/students') }}">Students</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    @endauth
</nav>