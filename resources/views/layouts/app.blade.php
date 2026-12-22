<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('styles')
    <title>{{ config('app.name', '') }} - @yield('title', '')</title>
</head>
<body>
    <div class="container mx-auto py-16 px-4">
        @yield('content')
    </div>
    @yield('scripts')
</body>
</html>