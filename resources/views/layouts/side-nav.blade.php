<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    @vite(["resources/css/app.css", "resources/js/app.js"])
    <title>{{ $title ?? "Page Title" }}</title>

    @fluxAppearance
</head>

<body class="flex">
    <x-app.sidebar />
    
    <div  class="w-full">
        {{ $slot }}

        <x-ui.mobile-view />

        @persist("music-player")
            <x-app.player />
        @endpersist
    </div>
    {{-- @persist("music-player")
        <x-app.player />
    @endpersist --}}
    @fluxScripts
</body>

</html>