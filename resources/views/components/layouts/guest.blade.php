{{-- Unauthenticated pages (login). --}}
@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="flex min-h-screen items-center justify-center bg-background-secondary p-5 text-fg">
    {{ $slot }}
</body>
</html>
