<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $metaTitle ?? 'Pizza Dough Calculator - Perfect Pizza Every Time' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'With this pizza dough calculator you will make the perfect pizza every time. Hit calculate and make your superb yeast or sourdough based dough.' }}">
    <meta name="keywords" content="pizza dough, pizza dough calculator, neapolitan pizza, pizza calculator, pizza sourdough, the bread code" />
    <link rel="canonical" href="https://pizza-calculator.the-bread-code.io/" />
    <meta property="og:image" content="{{ asset('images/share-image.webp') }}"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <link
        rel="preload"
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap"
        as="style"
        onload="this.onload=null;this.rel='stylesheet'"
    />
</head>
<body>
    @yield('content')

    @livewireScripts
    @stack('scripts')
</body>
</html>
