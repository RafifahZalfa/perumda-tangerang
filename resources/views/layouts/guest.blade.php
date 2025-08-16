<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Autentikasi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <p class="fixed top-0 left-0 bg-yellow-300 px-2 text-sm z-50">LAYOUT ACTIVE</p>
    @yield('content')
</body>

