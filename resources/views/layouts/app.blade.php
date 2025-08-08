<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Ikon Aplikasi -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Style tambahan -->
    <style>
        /* Gradasi biru ke hijau untuk background halaman */
        body {
            background: linear-gradient(135deg, #00c6ff 0%, #007e5a 100%);
            min-height: 100vh;
            margin: 0;
            color: black !important;
            font-family: 'Figtree', sans-serif;
        }

        /* Supaya semua teks tetap hitam */
        .text-white, .text-light {
            color: black !important;
        }

        /* Navbar fix */
        nav, .navbar, .bg-white, .navbar-light {
            background-color: rgba(255, 255, 255, 0.9) !important;
            color: black !important;
        }

        .navbar a, .navbar .nav-link, .dropdown-item {
            color: black !important;
        }

        .navbar a:hover, .navbar .nav-link:hover, .dropdown-item:hover {
            color: #007e5a !important;
        }

        /* Tombol logout atau tombol lain */
        .btn, .dropdown-toggle, .btn-outline-primary {
            color: black !important;
            border-color: black !important;
        }

        .btn:hover, .btn-outline-primary:hover {
            background-color: #007e5a !important;
            color: white !important;
        }

        /* Background transparan untuk komponen soft UI */
        .bg-gray-900, .bg-gray-800, .bg-dark {
            background-color: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-radius: 12px;
        }

        .bg-white, .card, .container, .shadow {
            background-color: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(8px);
            border-radius: 12px;
        }
    </style>
</head>
<body class="font-sans antialiased">

    <div class="min-h-screen">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
</body>
</html>
