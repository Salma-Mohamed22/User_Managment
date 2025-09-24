<!doctype html>
<html lang="en" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'User Management')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-papBk..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        html, body {
            height: 100%;
        }
    </style>
</head>
<body class=" text-gray-900 dark:text-gray-100 flex flex-col min-h-screen">

    <x-navbar />

    <main class="max-w-8xl mx-auto p-4 flex-grow w-full">
        @yield('content')
    </main>

</body>
@stack('scripts')
</html>