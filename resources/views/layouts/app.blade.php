<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion des inondations & permis de construire')</title>

    <script>
        window.apiToken = "{{ session('api_token') }}";
        window.csrfToken = "{{ csrf_token() }}";
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar />
    
    <main class="min-h-[calc(100vh-64px)]">
        @yield('content')
    </main>
    
    <x-footer />
    @stack('scripts')
</body>
</html>