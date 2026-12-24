<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-semibold tracking-wide">Training Institute</a>

        <div class="flex flex-wrap items-center gap-1 sm:gap-2">
            <a href="{{ url('/') }}"
               class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->is('/') ? 'bg-gray-800' : '' }}">Home</a>

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('register') ? 'bg-gray-800' : '' }}">Register</a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('login') ? 'bg-gray-800' : '' }}">Login</a>
            @endguest

            @auth
                <a href="{{ url('/courses') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->is('courses*') ? 'bg-gray-800' : '' }}">Courses</a>
                <a href="{{ url('/students') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->is('students*') ? 'bg-gray-800' : '' }}">Students</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium hover:bg-red-700">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>