<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="icon" href="{{ asset('favicon.ico') }}" />

    @fonts
    @vite(['resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
    @head
    <x-inertia::head />
</head>
<body>
    <x-inertia::app />
    <div id="modal"></div>
</body>
</html>
