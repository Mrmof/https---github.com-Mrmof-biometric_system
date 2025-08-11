<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title inertia>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Custom css --}}
    <link rel="stylesheet" href="/css/custom-app.css">

    <!-- Scripts -->
    @routes
    @viteReactRefresh
    @vite(['resources/js/app.tsx', "resources/js/Pages/{$page['component']}.tsx"])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    <script src="/js/jquery-3.5.0.min.js"></script>
    <script src="/js/bootstrap.bundle.js"></script>
    <script src="/js/es6-shim.js"></script>
    <script src="/js/websdk.client.bundle.min.js"></script>
    <script src="/js/fingerprint.sdk.min.js"></script>
    {{-- <script src="/js/custom.js"></script> --}}
    @inertia
</body>

</html>
