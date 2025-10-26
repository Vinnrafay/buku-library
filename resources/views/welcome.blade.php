<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-r from-indigo-900 via-blue-900 to-purple-900 min-h-screen text-white">

    <!-- Header -->
    <header class="bg-indigo-800/60 backdrop-blur-sm shadow">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-white">Perpustakaan</h1>
            <nav>
                @guest
                    <a href="{{ route('login') }}" 
                       class="px-4 py-2 text-white bg-gradient-to-r from-indigo-600 to-purple-700 rounded hover:from-indigo-500 hover:to-purple-600 transition">Login</a>
                    <a href="{{ route('register') }}" 
                       class="px-4 py-2 ml-2 text-white bg-gradient-to-r from-indigo-600 to-purple-700 rounded hover:from-indigo-500 hover:to-purple-600 transition">Register</a>
                @else
                    <a href="{{ route('dashboard') }}" 
                       class="px-4 py-2 text-white bg-gradient-to-r from-indigo-600 to-purple-700 rounded hover:from-indigo-500 hover:to-purple-600 transition">Dashboard</a>
                @endguest
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center justify-center">
        <div class="text-center px-6">
            <h2 class="text-4xl font-bold mb-4">Selamat Datang di Perpustakaan</h2>
            <p class="text-lg mb-6 text-white/90">Temukan buku favoritmu, baca, dan pelajari hal baru setiap hari!</p>
            @guest
                <a href="{{ route('register') }}" 
                   class="px-6 py-3 text-white bg-gradient-to-r from-indigo-600 to-purple-700 rounded hover:from-indigo-500 hover:to-purple-600 transition">Daftar Sekarang</a>
            @endguest
        </div>
    </section>

</body>
</html>
