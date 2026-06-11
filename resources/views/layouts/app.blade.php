<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SportSpace - Kemudahan Berolahraga')</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="Sewa lapangan olahraga terdekatmu secara online dengan mudah, aman, dan realtime di SportSpace.">
    <meta name="keywords" content="booking lapangan, sewa lapangan, futsal, badminton, basket, gym, tenis, jakarta">
    
    <!-- Fonts (Instrument Sans is loaded by Vite Bunny Fonts) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen font-sans flex flex-col antialiased">

    <!-- Header / Navbar -->
    <header class="sticky top-0 z-40 bg-slate-900/80 backdrop-blur-md border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        <span class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center font-bold text-slate-950 text-2xl shadow-lg shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-300">S</span>
                        <span class="font-extrabold text-xl tracking-tight text-white group-hover:text-emerald-400 transition-colors">SPORT<span class="text-emerald-500 group-hover:text-white">SPACE</span></span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-slate-300 hover:text-emerald-400 px-3 py-2 text-sm font-medium transition-colors">Home</a>
                    <a href="{{ route('booking') }}" class="text-slate-300 hover:text-emerald-400 px-3 py-2 text-sm font-medium transition-colors">Pesan Lapangan</a>
                    <a href="{{ route('home') }}#fitur" class="text-slate-300 hover:text-emerald-400 px-3 py-2 text-sm font-medium transition-colors">Fitur</a>
                    <a href="{{ route('home') }}#lokasi" class="text-slate-300 hover:text-emerald-400 px-3 py-2 text-sm font-medium transition-colors">Lokasi</a>
                    <a href="{{ route('admin.dashboard') }}" class="text-emerald-400 hover:text-emerald-300 px-3 py-2 text-sm font-medium border border-emerald-500/30 rounded-lg bg-emerald-500/5 hover:bg-emerald-500/10 transition-all">Admin Panel</a>
                </nav>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden">
                    <button type="button" onclick="toggleMobileMenu()" class="text-slate-400 hover:text-white focus:outline-none focus:text-white" aria-controls="mobile-menu" aria-expanded="false">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden md:hidden bg-slate-900 border-b border-slate-800" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('home') }}" class="text-slate-300 hover:text-emerald-400 block px-3 py-2 rounded-md text-base font-medium">Home</a>
                <a href="{{ route('booking') }}" class="text-slate-300 hover:text-emerald-400 block px-3 py-2 rounded-md text-base font-medium">Pesan Lapangan</a>
                <a href="{{ route('home') }}#fitur" class="text-slate-300 hover:text-emerald-400 block px-3 py-2 rounded-md text-base font-medium">Fitur</a>
                <a href="{{ route('home') }}#lokasi" class="text-slate-300 hover:text-emerald-400 block px-3 py-2 rounded-md text-base font-medium">Lokasi</a>
                <a href="{{ route('admin.dashboard') }}" class="text-emerald-400 hover:text-emerald-300 block px-3 py-2 rounded-md text-base font-medium bg-emerald-500/5 border border-emerald-500/20">Admin Panel</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-800 py-12 mt-12 text-slate-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-emerald-500 flex items-center justify-center font-bold text-slate-950 text-lg">S</span>
                        <span class="font-bold text-lg text-white">SPORT<span class="text-emerald-500">SPACE</span></span>
                    </div>
                    <p class="text-sm">
                        Menemukan dan menyewa lapangan olahraga terdekatmu jadi lebih mudah, cepat, dan aman.
                    </p>
                    <p class="text-sm font-semibold text-emerald-400">Kemudahan Berolahraga!</p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-semibold mb-4">Navigasi</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ route('booking') }}" class="hover:text-white transition-colors">Pesan Lapangan</a></li>
                        <li><a href="{{ route('home') }}#fitur" class="hover:text-white transition-colors">Fitur Utama</a></li>
                        <li><a href="{{ route('home') }}#lokasi" class="hover:text-white transition-colors">Lokasi Populer</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-white font-semibold mb-4">Kontak</h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>0812-3456-7890</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>support@sportspace.co.id</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            <span>@sportspace</span>
                        </li>
                    </ul>
                </div>

                <!-- Info Badges -->
                <div>
                    <h3 class="text-white font-semibold mb-4">Statistik</h3>
                    <div class="space-y-4">
                        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 flex items-center justify-between">
                            <div>
                                <div class="text-emerald-400 font-extrabold text-xl">10+</div>
                                <div class="text-xs uppercase tracking-wider text-slate-500">Lokasi Aktif</div>
                            </div>
                            <div class="h-10 w-px bg-slate-800"></div>
                            <div>
                                <div class="text-emerald-400 font-extrabold text-xl">1,000+</div>
                                <div class="text-xs uppercase tracking-wider text-slate-500">Member / Bulan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="border-slate-800 my-8">
            
            <div class="flex flex-col sm:flex-row items-center justify-between text-sm text-slate-500">
                <p>&copy; {{ date('Y') }} SportSpace Indonesia. Hak Cipta Dilindungi.</p>
                <div class="flex gap-4 mt-4 sm:mt-0">
                    <a href="#" class="hover:text-white">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JS Mobile Menu Toggle -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('menu-icon');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                icon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
            } else {
                menu.classList.add('hidden');
                icon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
            }
        }
    </script>
</body>
</html>
