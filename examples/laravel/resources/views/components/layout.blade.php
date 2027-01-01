@props(['title'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @stack('styles')
</head>
<body>
    <h1>{{ $title }}</h1>

    @if (session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    {{ $slot }}

    @stack('scripts')
</body>
</html>
