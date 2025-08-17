<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> @yield('title', 'Anasayfa')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 flex flex-col min-h-screen">

<!-- Navbar -->
<nav class="bg-indigo-600 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <!-- Logo -->
        <a href="/" class="text-lg font-bold flex items-center gap-2">
            🎓 <span>Kabul Mektup Otomasyonu</span>
        </a>

        <!-- Menü -->
        <div class="space-x-4">
            <a href="/home" class="hover:text-gray-200">Anasayfa</a>
            <a href="/application" class="hover:text-gray-200">Başvurular</a>
            <a href="/acceptance" class="hover:text-gray-200">Kabul Mektupları</a>
            <a href="/about" class="hover:text-gray-200">Hakkımda</a>
            <a href="/contact" class="hover:text-gray-200">İletişim</a>
        </div>
    </div>
</nav>

<!-- Content -->
<main class="flex-grow max-w-7xl mx-auto px-4 py-10">
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 mt-10">
    <div class="max-w-7xl mx-auto px-4 py-6 text-center">
        <p>&copy; {{ date('Y') }} Kabul Mektup Otomasyonu | Tüm Hakları Saklıdır</p>
    </div>
</footer>

</body>
</html>
