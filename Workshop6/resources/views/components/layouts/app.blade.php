@props(['title' => 'Home'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900">
    <x-navbar />
    <main class="mx-auto flex w-full flex-1 max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="w-full">
        <x-alert />
        {{ $slot }}
        </div>
    </main>
    <x-footer />
</body>
</html>