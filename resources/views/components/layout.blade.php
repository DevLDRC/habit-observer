<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        {{ config('app.name') }}
    </title>

    @vite('resources/css/app.css')
</head>

<body class="bg-app bg-slate-950">
    <x-header />

    <div>
        <div class="divisor-laser"></div>
        <div class="min-h-screen py-10">
            {{ $slot }}
        </div>
        <div class="divisor-laser"></div>
    </div>

    <x-footer />

    <script type="module" src="{{ Vite::asset('resources/js/app.js') }}"></script>
</body>

</html>
