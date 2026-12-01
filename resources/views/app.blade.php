@use('App\Enums\AppearanceEnum')

<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    @class([AppearanceEnum::Dark->toFrontend() => $appearance->isDark()])
>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    @if ($appearance->isSystem())
        {{-- Runs before the styles and the app load, so a dark system shows no light flash. --}}
        <script>
            if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.classList.add('{{ AppearanceEnum::Dark->toFrontend() }}');
            }
        </script>
    @endif

    {{-- Painted before the styles load, so these copy the two backgrounds of app.css; change them together. --}}
    <style>
        html {
            background-color: #ffffff;
        }

        html.dark {
            background-color: #000000;
        }
    </style>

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
