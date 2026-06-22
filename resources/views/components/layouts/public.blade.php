<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reny Andry - Custom Tailor & Kebaya</title>
    <!-- SEO Meta Tags -->
    <meta name="description" content="Layanan jahit custom, sewa kebaya, dan konsultasi styling oleh Reny Andry.">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- INJEKSI TAILWIND CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#0f172a',
                            accent: '#d97706',
                            light: '#f8fafc'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        html { scroll-behavior: smooth; }
        /* Mencegah icon berkedip saat dimuat */
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased bg-brand-dark text-brand-light selection:bg-brand-accent selection:text-white">

    <!-- Navbar Sticky (Tambahan variabel mobileMenuOpen) -->
    <nav x-data="{ scrolled: false, mobileMenuOpen: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20) ? true : false"
         :class="{ 'bg-brand-dark/90 backdrop-blur-md shadow-lg': scrolled || mobileMenuOpen, 'bg-transparent': !scrolled && !mobileMenuOpen }"
         class="fixed top-0 w-full z-50 transition-all duration-300">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="/" class="font-serif text-2xl font-bold tracking-wider text-white">
                        RENY <span class="text-brand-accent">ANDRY</span>
                    </a>
                </div>
                
                <!-- Desktop Menu (Disembunyikan di Mobile) -->
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="text-gray-300 hover:text-brand-accent transition-colors duration-300 text-sm font-medium tracking-wide">Home</a>
                    <a href="#koleksi" class="text-gray-300 hover:text-brand-accent transition-colors duration-300 text-sm font-medium tracking-wide">Koleksi</a>
                    <a href="#layanan" class="text-gray-300 hover:text-brand-accent transition-colors duration-300 text-sm font-medium tracking-wide">Layanan</a>
                    <a href="#tentang" class="text-gray-300 hover:text-brand-accent transition-colors duration-300 text-sm font-medium tracking-wide">Tentang</a>
                </div>

                <!-- CTA Button Desktop -->
                <div class="hidden md:flex">
                    <a href="#reservasi" class="px-6 py-2 rounded-full bg-brand-accent text-white text-sm font-semibold hover:bg-yellow-600 transform hover:scale-105 transition-all duration-300 shadow-[0_0_15px_rgba(217,119,6,0.5)]">
                        Pesan Layanan
                    </a>
                </div>

                <!-- Hamburger Button (Hanya Muncul di Mobile) -->
                <div class="flex items-center md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" 
                            type="button" 
                            class="text-gray-300 hover:text-white focus:outline-none p-2"
                            aria-controls="mobile-menu" 
                            aria-expanded="false">
                        <span class="sr-only">Buka menu utama</span>
                        
                        <!-- Icon Hamburger (Muncul jika menu tertutup) -->
                        <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        
                        <!-- Icon X / Close (Muncul jika menu terbuka) -->
                        <svg x-cloak x-show="mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-cloak 
             x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             @click.away="mobileMenuOpen = false"
             id="mobile-menu" 
             class="md:hidden absolute top-20 left-0 w-full bg-brand-dark/95 backdrop-blur-lg border-b border-gray-800 shadow-xl">
            
            <div class="px-4 pt-2 pb-6 space-y-2 text-center flex flex-col">
                <a @click="mobileMenuOpen = false" href="#home" class="block px-3 py-3 text-base font-medium text-gray-300 hover:text-brand-accent hover:bg-white/5 rounded-lg transition-colors">Home</a>
                <a @click="mobileMenuOpen = false" href="#koleksi" class="block px-3 py-3 text-base font-medium text-gray-300 hover:text-brand-accent hover:bg-white/5 rounded-lg transition-colors">Koleksi</a>
                <a @click="mobileMenuOpen = false" href="#layanan" class="block px-3 py-3 text-base font-medium text-gray-300 hover:text-brand-accent hover:bg-white/5 rounded-lg transition-colors">Layanan</a>
                <a @click="mobileMenuOpen = false" href="#tentang" class="block px-3 py-3 text-base font-medium text-gray-300 hover:text-brand-accent hover:bg-white/5 rounded-lg transition-colors">Tentang</a>
                
                <div class="pt-4 mt-2 border-t border-gray-800">
                    <a @click="mobileMenuOpen = false" href="#reservasi" class="block w-full px-6 py-3 rounded-full bg-brand-accent text-white font-semibold hover:bg-yellow-600 transition-colors">
                        Pesan Layanan
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-black/50 py-12 border-t border-gray-800 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="font-serif text-2xl mb-4">RENY ANDRY</h2>
            <p class="text-gray-400 text-sm mb-6">Purwokerto, Jawa Tengah</p>
            <p class="text-gray-500 text-xs">&copy; {{ date('Y') }} Reny Andry. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>