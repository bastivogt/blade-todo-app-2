<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @isset($styles)
        {{ $styles }}
    @endisset
    <title>{{ config('app.name', '') }} - @isset($title){{ $title }}@endisset</title>
</head>
<body>
    <x-flash-message />
    <x-nav-bar title="{{ config('app.name', '') }}" />
    <div class="container mx-auto py-16 px-4">
        {{ $slot }}
    </div>



    @isset($scripts)
        {{ $scripts }}
    @endisset
</body>
</html>