<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    @vite(["resources/css/app.css", "resources/js/app.js"])
    <title>{{ $title ?? "Page Title" }}</title>
    @fluxAppearance
</head>

<body class="min-h-screen">

    <x-app.header />

    <flux:main class="mb-14">
        {{ $slot }}
        <x-ui.mobile-view />
    </flux:main>

    @persist("music-player")
        <x-app.player />
    @endpersist

    @fluxScripts

</body>

</html>
