<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Cek Informasi Pariwisata</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full bg-gradient-to-r from-[#004A99] to-[#00ADEF] shadow-lg z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo-bps.png') }}" alt="Logo" class="h-10 w-10 rounded-full bg-white p-1 shadow-md">
                    <h1 class="text-white text-xl font-extrabold tracking-wide">
                        Cek <span class="text-yellow-300">Informasi</span> Pariwisata
                    </h1>
                </div>

                <!-- Menu Desktop -->
                <div class="hidden md:flex space-x-8 items-center font-semibold">
                    <a href="/" class="relative text-white after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-[2px] after:bg-yellow-300 after:transition-all hover:after:w-full">
                        Beranda
                    </a>
                    <a href="{{ route('hotel') }}" class="relative text-white after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-[2px] after:bg-yellow-300 after:transition-all hover:after:w-full">
                        Hotel
                    </a>
                    <a href="{{ route('wisata') }}" class="relative text-white after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-[2px] after:bg-yellow-300 after:transition-all hover:after:w-full">
                        Objek Wisata
                    </a>
                    <a href="#" class="relative text-white after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-[2px] after:bg-yellow-300 after:transition-all hover:after:w-full">
                        Login
                    </a>
                    <a href="#" class="relative text-white after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-[2px] after:bg-yellow-300 after:transition-all hover:after:w-full">
                        Hubungi Kami
                    </a>
                </div>

                <!-- Mobile Hamburger -->
                <div class="md:hidden">
                    <button id="menu-btn" class="focus:outline-none text-white">
                        <svg id="menu-open" class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="menu-close" class="hidden w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-gradient-to-b from-[#004A99] to-[#00ADEF] overflow-hidden transition-all duration-500">
            <a href="/" class="block px-6 py-3 text-white font-medium hover:bg-white/10">Beranda</a>
            <a href="#" class="block px-6 py-3 text-white font-medium hover:bg-white/10">Hotel</a>
            <a href="#" class="block px-6 py-3 text-white font-medium hover:bg-white/10">Objek Wisata</a>
            <a href="#" class="block px-6 py-3 text-white font-medium hover:bg-white/10">Login</a>
            <a href="#" class="block px-6 py-3 text-white font-medium hover:bg-white/10">Hubungi Kami</a>
        </div>
    </nav>

    <!-- Konten -->
    <main class="pt-20">
        @yield('content')
    </main>

        {{-- Taruh footer di bawah --}}
        @include('partials.Footer')

    <!-- Script Toggle -->
    <script>
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('menu-open');
        const closeIcon = document.getElementById('menu-close');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
            openIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });
    </script>

</body>
</html>
