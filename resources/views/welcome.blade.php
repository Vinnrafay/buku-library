<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 dark:bg-gray-900 min-h-screen text-gray-900 dark:text-gray-100">

    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-semibold text-indigo-600 dark:text-indigo-400">Perpustakaan Digital</h1>
            <nav class="flex items-center gap-4">
                @guest
                    <a href="{{ route('login') }}" 
                       class="px-5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-md hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" 
                       class="px-5 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition">
                        Daftar
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" 
                       class="px-5 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition">
                        Dashboard
                    </a>
                @endguest
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center justify-center px-6">
        <div class="text-center max-w-2xl">
            <h2 class="text-4xl font-bold mb-4 text-gray-800 dark:text-gray-100">Selamat Datang di Perpustakaan Digital</h2>
            <p class="text-lg mb-8 text-gray-600 dark:text-gray-400 leading-relaxed">
                Jelajahi koleksi buku berkualitas, pinjam dengan mudah, dan perluas wawasan Anda kapan saja.
            </p>
            @guest
                <a href="{{ route('register') }}" 
                   class="inline-flex items-center gap-2 px-6 py-3 text-base font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition">
                    <i class="fa-solid fa-user-plus"></i> Daftar Sekarang
                </a>
            @endguest
        </div>
    </section>

</body>
</html>