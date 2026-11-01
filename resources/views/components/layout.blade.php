@props([
    'title' => 'Laracasts'
    ])

    <!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        nav > a {
            color: mediumpurple;
        }
    </style>
</head>
<body class="bg-[#f6efe9]">
@include('partials.navigation')

<main>
    {{ $slot }}
</main>
</body>
</html>
