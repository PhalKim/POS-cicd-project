<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ __('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.ts'])
    </head>
    <body class="bg-slate-50 text-slate-900 antialiased">
        <div id="app"></div>
    </body>
</html>
