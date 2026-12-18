<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Sanskar Vaily Public School, Nandra — MP Board school from Nursery to Class 12, English & Hindi medium.">

        <title>{{ $title ?? __('Sanskar Vaily Public School, Nandra — Nursery to Class 12') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-white">
        {{ $slot }}

        @livewireScripts
    </body>
</html>
