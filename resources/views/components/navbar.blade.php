<nav class="bg-white dark:bg-slate-900 shadow-sm">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-16">

            <a href="{{ route('home') }}" class="flex items-center">
                <span class="sr-only">AsproHub home</span>
                <span x-bind:class="darkMode ? 'inline-flex items-center p-1 rounded bg-brand-600' : 'inline-flex items-center p-1 rounded bg-transparent'" class="transition-colors duration-200">
                    <img src="{{ asset('build/assets/logo.png') }}" alt="AsproHub logo" class="h-8 w-auto object-contain" />
                </span>
            </a>

            {{-- Links --}}
            <div class="hidden md:flex space-x-6 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-brand-600">
                    Home
                </a>
                <a href="#" class="text-gray-700 dark:text-gray-300 hover:text-brand-600">
                    About
                </a>
                <a href="#" class="text-gray-700 dark:text-gray-300 hover:text-brand-600">
                    Courses
                </a>
                <a href="#" class="text-gray-700 dark:text-gray-300 hover:text-brand-600">
                    Blog
                </a>
                <a href="#" class="text-gray-700 dark:text-gray-300 hover:text-brand-600">
                    Contact
                </a>
            </div>

            {{-- Right --}}
            <div class="flex items-center space-x-4">

                {{-- Dark Mode Toggle --}}
                <button @click="toggle"
                        x-bind:class="darkMode ? 'p-2 rounded-md bg-slate-800 hover:bg-slate-700 text-white' : 'p-2 rounded-md bg-white hover:bg-gray-50 text-gray-700'"
                        class="transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-600">
                    <span class="sr-only">Toggle dark mode</span>
                    <svg x-show="!darkMode" xmlns="http://www.w3.org/2000/svg" x-bind:class="!darkMode ? 'h-5 w-5 text-gray-700' : 'h-5 w-5 text-white'" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36 6.36l-1.41-1.41M6.05 6.05L4.64 4.64M16.95 7.05L18.36 5.64M7.05 17.95L5.64 19.36" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8a4 4 0 100 8 4 4 0 000-8z" />
                    </svg>
                    <svg x-show="darkMode" xmlns="http://www.w3.org/2000/svg" x-bind:class="darkMode ? 'h-5 w-5 text-white' : 'h-5 w-5 text-gray-700'" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                    </svg>
                </button>

                {{-- Auth --}}
                @guest
                    <a href="{{ route('login') }}"
                       class="bg-brand-600 text-white px-4 py-2 rounded-md text-sm hover:bg-brand-700">
                        Sign In
                    </a>
                @endguest

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-sm text-gray-700 dark:text-gray-300">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>

        </div>
    </div>
</nav>
