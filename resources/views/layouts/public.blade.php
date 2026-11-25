<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'SmilePro is een moderne tandartspraktijk voor persoonlijke mondzorg, overzichtelijk afsprakenbeheer en veilige patiëntservice.')">

    <title>@yield('title', 'SmilePro – Moderne Tandartspraktijk')</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-800">
    <x-public.navbar />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-public.footer />
</body>
</html>
