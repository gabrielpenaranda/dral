<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laboratorio Dr. Alf</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="absolute top-4 right-4 flex gap-3">
        @auth
            <a href="{{ url('/dralf') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">LabDrAlf</a>
        @else
            <a href="{{ route('login') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow">Login</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">Registro</a>
            @endif
        @endauth
    </div>

    <div class="text-center">
        <div class="mb-8">
            <img src="{{ asset('img/logo.png') }}" alt="Laboratorio DRALF C.A." class="mx-auto" style="max-width: 400px;">
        </div>
    </div>
</body>
</html>
