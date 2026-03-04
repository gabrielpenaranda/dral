<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laboratorio Dr. Alf</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div id="app">
        <nav class="bg-white shadow-md fixed w-full z-50">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center">
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('img/logo-100.png') }}" alt="Laboratorio Dr. Alf" class="h-10">
                        </a>
                    </div>

                    <button class="md:hidden text-gray-600 focus:outline-none" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <div class="hidden md:flex items-center space-x-4">
                        @guest
                            <a class="text-gray-600 hover:text-gray-900" href="{{ route('login') }}">{{ __('Login') }}</a>
                            @if (Route::has('register'))
                                <a class="text-gray-600 hover:text-gray-900" href="{{ route('register') }}">{{ __('Registro') }}</a>
                            @endif
                        @else
                            <div x-data="{ dropdown: false }" class="relative">
                                <button x-on:click="dropdown = !dropdown" class="flex items-center text-gray-600 hover:text-gray-900 focus:outline-none">
                                    {{ Auth::user()->name }}
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="dropdown" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1" @click.outside="dropdown = false">
                                    <a class="block px-4 py-2 text-gray-700 hover:bg-gray-100" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>

        <main class="pt-20 pb-8">
            @yield('content')
        </main>
    </div>
</body>
</html>
