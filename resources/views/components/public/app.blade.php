@props(['title'=>null])
@php(
    $currentRoute = Route::currentRouteName()
)
    <!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords"
          content="Jiri, évaluation, évalué, projets, contacts">
    <meta name="author" content="Lisa-Marie Kreins">
    <meta name="description" content="La page de Jiri">
    <title>{{ $title ?? 'Jiri' }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="public-body body-style background-public">
@if( !str_starts_with($currentRoute, 'auth.'))
    <x-navigation.navigation></x-navigation.navigation>
@endif

<main class="public-main" id="content">
    {{ $slot }}
</main>

<x-public.footer></x-public.footer>

</body>
</html>
