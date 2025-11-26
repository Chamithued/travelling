<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Travelling')</title>

    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
    @include('layouts.navbar')
    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        @include('layouts.sidebar')

        {{-- MAIN CONTENT --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

    </div>
</body>
</html>