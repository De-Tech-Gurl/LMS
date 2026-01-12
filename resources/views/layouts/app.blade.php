<!DOCTYPE html>
<<<<<<< HEAD
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{
        darkMode: localStorage.getItem('theme') === 'dark',
        toggle() {
            this.darkMode = !this.darkMode;
            localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
        }
      }"
      x-bind:class="{ 'dark': darkMode }">
=======
<html lang="en">
>>>>>>> 4408a419119e0dd162f12c862ae91b1d36b2b5ac
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

<<<<<<< HEAD
    <title>AsproHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white dark:bg-slate-900 text-gray-900 dark:text-gray-100">

    {{-- NAVBAR --}}
    <x-navbar />

    {{-- PAGE CONTENT --}}
    <main>
        {{ $slot }}
    </main>

=======
    <title>
        @yield('title', config('app.name', 'AsproHubs'))
    </title>

    <meta name="description" content="@yield('meta_description', 'Professional training and e-learning platform')">
    link

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    {{-- Global Navigation --}}
    <x-navbar />

    {{-- Page Content --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer (optional global footer later) --}}
    {{-- <x-footer /> --}}

>>>>>>> 4408a419119e0dd162f12c862ae91b1d36b2b5ac
</body>
</html>
