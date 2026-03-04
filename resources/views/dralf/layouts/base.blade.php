<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    @include('dralf.layouts._nav')

    <div id="app">
        <div class="pt-20">
            @include('layouts._errors')
            @include('layouts._message')
        </div>

        <div class="pt-4">
            @yield('content')
        </div>
    </div>

    @section('javascripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('.notification .delete').forEach(($delete) => {
                    $notification = $delete.parentNode;
                    $delete.addEventListener('click', () => {
                        $notification.remove();
                    });
                });
            });
        </script>
        <script>
            document.querySelectorAll('.confirmation').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    if (!confirm('Esta seguro de ejecutar esta acción?')) {
                        e.preventDefault();
                    }
                });
            });
        </script>
    @show
</body>
</html>
