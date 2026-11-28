@props(['title' => 'Training Institute Management System'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Training Institute Management System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <x-navbar />

    <main class="container">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
