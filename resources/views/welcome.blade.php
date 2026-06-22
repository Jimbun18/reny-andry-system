<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reny Andry - Premium Fashion Boutique & Custom Tailoring</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Lato', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        brand: {
                            gold: '#D4AF37',
                            dark: '#0A0A0A',
                            cream: '#F9F6F0',
                            gray: '#1F1F1F'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased selection:bg-brand-gold selection:text-white bg-brand-dark text-white overflow-x-hidden">

    <!-- NAVBAR (SUDAH DIRAPIKAN & SATU BARIS) -->
    <header class="fixed top-0 w-full z-50 border-b border-white/10 bg-brand-dark/80 backdrop-blur-md">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-20 lg:h-24 flex items-center justify-between">
            
            <a href="/" class="flex items-center gap-4 flex-shrink-0">
                <img src="{{ asset('images/logo-reny.png') }}" alt="Logo Reny Andry" class="h-10 lg:h-12 w-auto object-contain">
                <div class="hidden sm:flex flex-col">
                    <span class="font-serif text-lg lg:text-xl font-bold tracking-widest text-white leading-none">RENY</span>
                    <span class="font-serif text-lg lg:text-xl font-bold tracking-widest text-white leading-none">ANDRY</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center space-x-6 xl:space-x-8">
                <a href="/" class="text-brand-gold text-sm font-bold tracking-wide border-b border-brand-gold pb-1">Home</a>
                <a href="#tentang" class="text-gray-300 hover:text-brand-gold text-sm font-semibold tracking-wide transition">Tentang Kami</a>
                <a href="#layanan" class="text-gray-300 hover:text-brand-gold text-sm font-semibold tracking-wide transition">Layanan</a>
                <a href="#koleksi" class="text-gray-300 hover:text-brand-gold text-sm font-semibold tracking-wide transition">Koleksi</a>
                <a href="#testimoni" class="text-gray-300 hover:text-brand-gold text-sm font-semibold tracking-wide transition">Testimoni</a>
                <a href="#blog" class="text-gray-300 hover:text-brand-gold text-sm font-semibold tracking-wide transition">Blog</a>
                <a href="#kontak" class="text-gray-300 hover:text-brand-gold text-sm font-semibold tracking-wide transition">Kontak</a>
            </nav>

            <div class="hidden lg:flex items-center gap-5 flex-shrink-0">
                <a href="#layanan" class="flex items-center gap-2 border border-brand-gold text-white px-5 py-2.5 text-xs font-bold tracking-widest hover:bg-brand-gold hover:text-brand-dark transition duration-300">
                    <svg class="w-4 h-4 text-brand-gold hover:text-brand-dark transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    RESERVASI SEKARANG
                </a>
            </div>

            <button class="lg:hidden text-white">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>
    </header>

    <!-- HERO SECTION (TANPA ICON BINTANG-BINTANG) -->
    <main>
        <section class="relative h-screen flex items-center pt-20">
            <!-- Slider Background Container -->
            <div id="hero-slider" class="absolute inset-0 z-0 bg-cover bg-center bg-no-repeat transition-all duration-1000 ease-in-out" 
                 style="background-image: url('https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=1920&q=80');">
                <div class="absolute inset-0 bg-brand-dark/70"></div>
            </div>
            
            <div class="relative z-10 w-full max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Teks kecil di atas H1 -->
                <div class="inline-flex items-center gap-2 border border-brand-gold/50 rounded-sm px-4 py-1.5 mb-8 bg-brand-dark/50 backdrop-blur-sm">
                    <span class="text-brand-gold text-xs font-bold tracking-widest uppercase">The House of Luxury Couture</span>
                </div>
                
                <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl font-bold text-white leading-tight mb-8 max-w-4xl">
                    Wujudkan Penampilan Terbaik Anda Bersama Reny Andry
                </h1>
                
                <p class="text-gray-300 text-base md:text-lg mb-12 max-w-2xl leading-relaxed font-light">
                    Melayani pembuatan busana pengantin custom, jahit kebaya wisuda, gaun pesta eksklusif, batik pria slim-fit, serta penyewaan kebaya tradisional dengan kualitas butik bintang lima.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('reservasi.form') }}" class="flex items-center justify-center gap-2 bg-brand-gold text-brand-dark px-8 py-4 text-sm font-bold tracking-widest hover:bg-white transition duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        JADWALKAN KONSULTASI GRATIS
                    </a>
                    <a href="#koleksi" class="flex items-center justify-center gap-2 border border-gray-500 text-white px-8 py-4 text-sm font-bold tracking-widest hover:border-brand-gold hover:text-brand-gold transition duration-300 bg-brand-dark/50 backdrop-blur-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        LIHAT KOLEKSI TERBARU
                    </a>
                </div>
            </div>
        </section>

        <!-- SISA SECTION TENTANG KAMI, ARTIKEL, DLL... (BIARKAN SEPERTI SEBELUMNYA) -->
        <!-- TENTANG KAMI SECTION (HALAMAN 2) -->
        <section id="tentang" class="py-24 bg-brand-cream text-brand-dark">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
                    
                    <!-- Kiri: Gambar dan Kartu Info -->
                    <div class="relative mt-10 lg:mt-0">
                        <!-- Garis Dekoratif -->
                        <div class="absolute -top-6 -left-6 w-32 h-32 border-t-2 border-l-2 border-brand-gold z-0"></div>
                        <div class="absolute -bottom-6 -right-6 w-32 h-32 border-b-2 border-r-2 border-brand-gold z-0"></div>
                        
                        <!-- Gambar Utama -->
                        <div class="relative z-10 w-full md:w-4/5 ml-auto mr-auto lg:ml-0 overflow-hidden rounded-sm shadow-2xl">
                            <img src="https://images.unsplash.com/photo-1550614000-4b95d4ed67fb?auto=format&fit=crop&w=800&q=80" alt="Koleksi Pakaian Butik" class="w-full h-auto object-cover object-center aspect-[4/5]">
                        </div>
                        
                        <!-- Floating Card Gelap -->
                        <div class="absolute -bottom-10 lg:bottom-10 left-0 md:-left-10 lg:-left-12 bg-brand-dark text-white p-8 rounded-sm shadow-2xl z-20 w-[90%] md:w-[80%] border border-white/5">
                            <div class="flex items-center gap-4 mb-6">
                                <img src="https://ui-avatars.com/api/?name=Reny+Andry&background=D4AF37&color=fff&size=60" alt="Reny Andry" class="rounded-full w-14 h-14 object-cover border-2 border-brand-gold">
                                <div>
                                    <h4 class="font-serif text-brand-gold font-bold text-lg">Reny Andry</h4>
                                    <p class="text-gray-400 text-xs tracking-wider">Founder & Head Fashion Designer</p>
                                </div>
                            </div>
                            <p class="font-serif italic text-gray-300 text-sm leading-relaxed">
                                "Kecantikan sejati busana terungkap ketika ia menceritakan keanggunan pemakainya pada pandangan pertama."
                            </p>
                        </div>
                    </div>
                    
                    <!-- Kanan: Konten Teks -->
                    <div class="mt-20 lg:mt-0">
                        <p class="text-brand-gold font-bold tracking-widest text-xs uppercase mb-4">The House of Luxury Couture</p>
                        <h2 class="font-serif text-4xl md:text-5xl font-bold text-brand-dark mb-8">Tentang Reny Andry</h2>
                        
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Reny Andry lahir dari gairah mendalam untuk mempersembahkan mahakarya adibusana terpercaya di Indonesia. Kami memadukan kearifan lokal kerajinan batik tulis pusaka dengan siluet kebaya modern yang memesona.
                        </p>
                        <p class="text-gray-500 mb-12 text-sm leading-relaxed font-light">
                            Butik kami melayani pembuatan busana custom made pas badan, rental kebaya wisuda wisudawati, serta penyediaan kain sutera batik tulis terkurasi secara langsung. Setiap goresan jahitannya melambangkan ketelitian, keunikan motif, serta kepuasan personal bagi momen sakral yang tak terlupakan.
                        </p>
                        
                        <!-- Fitur 3 Kolom -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                            <div>
                                <div class="w-10 h-10 border border-brand-gold rounded-full flex items-center justify-center mb-4 bg-white shadow-sm">
                                    <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"></path></svg>
                                </div>
                                <h4 class="font-serif font-bold text-brand-dark text-md mb-2">Desain Couture Kustom</h4>
                                <p class="text-gray-500 text-xs leading-relaxed">Setiap kebaya, gaun, dan kemeja dirancang spesifik sesuai lekukan lingkar badan dan karakter personal wajah Anda.</p>
                            </div>
                            <div>
                                <div class="w-10 h-10 border border-brand-gold rounded-full flex items-center justify-center mb-4 bg-white shadow-sm">
                                    <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                </div>
                                <h4 class="font-serif font-bold text-brand-dark text-md mb-2">Standar Jahitan Butik</h4>
                                <p class="text-gray-500 text-xs leading-relaxed">Tidak ada sisa jahitan berantakan. Kami mengaplikasikan kupnat dalam, furing berpori halus, serta susunan renda menyatu rapi.</p>
                            </div>
                            <div>
                                <div class="w-10 h-10 border border-brand-gold rounded-full flex items-center justify-center mb-4 bg-white shadow-sm">
                                    <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                </div>
                                <h4 class="font-serif font-bold text-brand-dark text-md mb-2">Konsultasi Fitting Personal</h4>
                                <p class="text-gray-500 text-xs leading-relaxed">Konsultasikan impian mode Anda langsung bersama Desainer Utama kami, Ibu Reny Andry, untuk rekomendasi paling anggun.</p>
                            </div>
                        </div>
                        
                        <!-- Banner Garansi -->
                        <div class="bg-white p-4 flex items-center gap-4 shadow-sm border-l-4 border-brand-gold">
                            <svg class="w-6 h-6 text-brand-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            <span class="text-brand-dark font-bold text-xs md:text-sm tracking-wide">GARANSI JAHITAN SEMPURNA: GARANSI PAS DI TUBUH & PENGURANGAN SASIS FITTING 2X</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tombol Scroll to Top (Dekorasi Pojok Kanan Bawah) -->
            <a href="#" class="fixed bottom-8 right-8 w-12 h-12 bg-brand-dark rounded-full flex items-center justify-center text-brand-gold hover:bg-brand-gold hover:text-white transition shadow-lg z-50">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
            </a>
        </section>

        <!-- LAYANAN SECTION (DESAIN GRID PREMIUM) -->
        <section id="layanan" class="py-24 bg-[#141414] text-white border-t border-white/5">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Judul Section -->
                <div class="text-center mb-16 flex flex-col items-center">
                    <span class="bg-[#1a1a1a] border border-brand-gold/30 text-brand-gold text-[10px] font-bold tracking-widest uppercase px-4 py-1.5 rounded-full mb-6">Exquisite Services Catalog</span>
                    <h2 class="font-serif text-4xl md:text-5xl font-bold mb-5">Layanan Terbaik Reny Andry</h2>
                    <p class="text-gray-400 font-light text-sm max-w-2xl text-center leading-relaxed">
                        Dedikasi kami tercermin pada keleluasaan personalisasi desain, kualitas jahit butik kelas atas, serta pilihan sewa eksklusif untuk setiap momen bersejarah Anda.
                    </p>
                </div>

                <!-- Grid 6 Layanan -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <!-- Card 1: Custom Busana -->
                    <div class="bg-[#1a1a1a] border border-white/5 p-8 rounded-xl hover:border-brand-gold/40 transition duration-300 flex flex-col h-full group">
                        <div class="flex justify-between items-start mb-8">
                            <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center border border-white/10 group-hover:bg-brand-gold/10 transition">
                                <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"></path></svg>
                            </div>
                            <span class="border border-brand-gold/20 text-brand-gold text-[9px] font-bold tracking-widest uppercase px-2 py-1 rounded">Couture Design</span>
                        </div>
                        <h3 class="font-serif text-2xl font-bold mb-3">Custom Busana</h3>
                        <p class="text-gray-400 font-light text-sm leading-relaxed mb-8 flex-grow">Desain gaun, dress kustom, asimetris draping, busana lamaran, dan setelan formal eksklusif dirancang pas lingkar tubuh.</p>
                        <button onclick="openModal('Custom Busana')" class="text-brand-gold text-xs font-bold tracking-widest uppercase hover:text-white transition flex items-center gap-2 w-max mt-auto">
                            PESAN LAYANAN &rarr;
                        </button>
                    </div>

                    <!-- Card 2: Jahit Kebaya Premium -->
                    <div class="bg-[#1a1a1a] border border-white/5 p-8 rounded-xl hover:border-brand-gold/40 transition duration-300 flex flex-col h-full group">
                        <div class="flex justify-between items-start mb-8">
                            <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center border border-white/10 group-hover:bg-brand-gold/10 transition">
                                <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            </div>
                            <span class="border border-brand-gold/20 text-brand-gold text-[9px] font-bold tracking-widest uppercase px-2 py-1 rounded">Best Seller</span>
                        </div>
                        <h3 class="font-serif text-2xl font-bold mb-3">Jahit Kebaya Premium</h3>
                        <p class="text-gray-400 font-light text-sm leading-relaxed mb-8 flex-grow">Kebaya wisuda anggun, kebaya lamaran brokat mutiara, hingga kebaya agung akad nikah tradisional bertabur swarovski.</p>
                        <button onclick="openModal('Jahit Kebaya Premium')" class="text-brand-gold text-xs font-bold tracking-widest uppercase hover:text-white transition flex items-center gap-2 w-max mt-auto">
                            PESAN LAYANAN &rarr;
                        </button>
                    </div>

                    <!-- Card 3: Jahit Batik Eksklusif -->
                    <div class="bg-[#1a1a1a] border border-white/5 p-8 rounded-xl hover:border-brand-gold/40 transition duration-300 flex flex-col h-full group">
                        <div class="flex justify-between items-start mb-8">
                            <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center border border-white/10 group-hover:bg-brand-gold/10 transition">
                                <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <span class="border border-brand-gold/20 text-brand-gold text-[9px] font-bold tracking-widest uppercase px-2 py-1 rounded">Symmetrical Fitting</span>
                        </div>
                        <h3 class="font-serif text-2xl font-bold mb-3">Jahit Batik Eksklusif</h3>
                        <p class="text-gray-400 font-light text-sm leading-relaxed mb-8 flex-grow">Penyusunan pola kemeja batik pria slim-fit furing trikot dengan potongan motif berulang menyambung sempurna di saku dan kancing.</p>
                        <button onclick="openModal('Jahit Batik Eksklusif')" class="text-brand-gold text-xs font-bold tracking-widest uppercase hover:text-white transition flex items-center gap-2 w-max mt-auto">
                            PESAN LAYANAN &rarr;
                        </button>
                    </div>

                    <!-- Card 4: Sewa Kebaya Pengantin -->
                    <div class="bg-[#1a1a1a] border border-white/5 p-8 rounded-xl hover:border-brand-gold/40 transition duration-300 flex flex-col h-full group">
                        <div class="flex justify-between items-start mb-8">
                            <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center border border-white/10 group-hover:bg-brand-gold/10 transition">
                                <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            </div>
                            <span class="border border-brand-gold/20 text-brand-gold text-[9px] font-bold tracking-widest uppercase px-2 py-1 rounded">Packages Available</span>
                        </div>
                        <h3 class="font-serif text-2xl font-bold mb-3">Sewa Kebaya Pengantin</h3>
                        <p class="text-gray-400 font-light text-sm leading-relaxed mb-8 flex-grow">Sewa kebaya akad nikah, kebaya pengantin siraman, kebaya lamaran pastel terlengkap dengan fitting penyesuaian tubuh gratis.</p>
                        <button onclick="openModal('Sewa Kebaya Pengantin')" class="text-brand-gold text-xs font-bold tracking-widest uppercase hover:text-white transition flex items-center gap-2 w-max mt-auto">
                            PESAN LAYANAN &rarr;
                        </button>
                    </div>

                    <!-- Card 5: Sewa Kebaya Koleksi Wisuda -->
                    <div class="bg-[#1a1a1a] border border-white/5 p-8 rounded-xl hover:border-brand-gold/40 transition duration-300 flex flex-col h-full group">
                        <div class="flex justify-between items-start mb-8">
                            <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center border border-white/10 group-hover:bg-brand-gold/10 transition">
                                <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                            </div>
                            <span class="border border-brand-gold/20 text-brand-gold text-[9px] font-bold tracking-widest uppercase px-2 py-1 rounded">Affordable Luxe</span>
                        </div>
                        <h3 class="font-serif text-2xl font-bold mb-3">Sewa Kebaya Koleksi Wisuda</h3>
                        <p class="text-gray-400 font-light text-sm leading-relaxed mb-8 flex-grow">Pilihan sewa gaun mini, rok plisket batik, kebaya brokat cantik siap pakai untuk mahasiswa wisudawan serta pendamping orang tua.</p>
                        <button onclick="openModal('Sewa Kebaya Koleksi Wisuda')" class="text-brand-gold text-xs font-bold tracking-widest uppercase hover:text-white transition flex items-center gap-2 w-max mt-auto">
                            PESAN LAYANAN &rarr;
                        </button>
                    </div>

                    <!-- Card 6: Katalog Kain Batik Tulis -->
                    <div class="bg-[#1a1a1a] border border-white/5 p-8 rounded-xl hover:border-brand-gold/40 transition duration-300 flex flex-col h-full group">
                        <div class="flex justify-between items-start mb-8">
                            <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center border border-white/10 group-hover:bg-brand-gold/10 transition">
                                <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            </div>
                            <span class="border border-brand-gold/20 text-brand-gold text-[9px] font-bold tracking-widest uppercase px-2 py-1 rounded">100% Traditional Handcrafted</span>
                        </div>
                        <h3 class="font-serif text-2xl font-bold mb-3">Katalog Kain Batik Tulis</h3>
                        <p class="text-gray-400 font-light text-sm leading-relaxed mb-8 flex-grow">Koleksi eksklusif kain batik tulis canting sutra alam Solo, batik cap kombinasi, dan kain katun primis asli untuk seragam.</p>
                        <button onclick="openModal('Katalog Kain Batik Tulis')" class="text-brand-gold text-xs font-bold tracking-widest uppercase hover:text-white transition flex items-center gap-2 w-max mt-auto">
                            PESAN LAYANAN &rarr;
                        </button>
                    </div>

                </div>
            </div>
        </section>

        <!-- CATALOG / KOLEKSI SECTION (DARK THEME - 1:1 SQUARE & DROPDOWN FILTER) -->
        <section id="koleksi" class="py-24 bg-[#0F0F0F] text-white border-t border-white/5 relative overflow-hidden">
            <!-- Aksen latar belakang abstrak -->
            <div class="absolute -top-40 -left-40 w-96 h-96 bg-brand-gold/5 rounded-full blur-3xl opacity-50"></div>
            
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                
                <!-- Judul Section -->
                <div class="text-center mb-12 flex flex-col items-center">
                    <span class="border border-brand-gold/30 text-brand-gold text-[10px] font-bold tracking-widest uppercase px-4 py-1.5 rounded-full mb-6 bg-black">Exquisite Couture Catalog</span>
                    <h2 class="font-serif text-4xl md:text-5xl font-bold mb-5 text-white">Koleksi Eksklusif Reny Andry</h2>
                    <p class="text-gray-400 font-light text-sm max-w-2xl text-center leading-relaxed">
                        Menghadirkan keanggunan sejati melalui perpaduan desain modern dan keahlian jahit tangan kelas dunia. Temukan busana impian Anda untuk setiap momen istimewa.
                    </p>
                </div>

                <!-- FILTER DROPDOWN ELEGAN -->
                <div class="flex justify-center mb-16 relative z-20">
                    <div class="relative w-full max-w-xs">
                        <select id="koleksi-filter" class="w-full bg-[#161616] border border-brand-gold/40 text-brand-gold text-sm font-bold tracking-widest uppercase px-6 py-4 rounded-sm appearance-none focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold cursor-pointer transition duration-300 shadow-lg">
                            <option value="all">Semua Koleksi</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat }}">{{ strtoupper($cat) }}</option>
                            @endforeach
                        </select>
                        <!-- Ikon Panah Dropdown -->
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-brand-gold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- PRODUCT GRID -->
                @if($products->count() > 0)
                <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    
                    @foreach($products as $product)
                    <div class="product-item group bg-[#161616] border border-white/5 rounded-sm overflow-hidden hover:border-brand-gold/50 transition-all duration-500 transform hover:-translate-y-1 shadow-xl"
                         data-category='@json($product->kategori)'>
                        
                        <!-- Area Gambar (RASIO 1:1 SQUARE) -->
                        <div class="relative aspect-square overflow-hidden bg-[#0a0a0a] border-b border-white/5">
                            @php
                                $imageUrl = $product->image_url; // Pastikan nama kolom database-mu 'image_url'
                                $finalImage = 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80'; // Gambar Default jika kosong
                                
                                if (!empty($imageUrl)) {
                                    // Jaga-jaga jika Filament menyimpannya sebagai format JSON/Array
                                    if (is_string($imageUrl) && Str::startsWith($imageUrl, '[')) {
                                        $parsed = json_decode($imageUrl, true);
                                        if (is_array($parsed) && count($parsed) > 0) {
                                            $imageUrl = $parsed[0];
                                        }
                                    }

                                    // Cek apakah itu link luar (http) atau file lokal dari storage
                                    if (Str::startsWith($imageUrl, ['http', 'https'])) {
                                        $finalImage = $imageUrl;
                                    } else {
                                        $finalImage = asset('storage/' . $imageUrl);
                                    }
                                }
                            @endphp
                            
                            <img src="{{ $finalImage }}" 
                                 alt="{{ $product->nama }}" 
                                 class="w-full h-full object-cover object-top transform group-hover:scale-105 transition duration-700 opacity-90 group-hover:opacity-100">
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-[#161616] via-transparent to-transparent opacity-0 group-hover:opacity-80 transition duration-500"></div>
                            
                            <!-- Tag Ukuran -->
                            @if($product->ukuran)
                            <div class="absolute top-4 left-4 bg-brand-gold text-[#111] text-[10px] font-bold px-3 py-1.5 rounded-sm tracking-wider shadow-md">
                                FIT: {{ strtoupper($product->ukuran) }}
                            </div>
                            @endif
                        </div>
                        
                        <!-- Detail Produk -->
                        <div class="p-7">
                            <div class="flex justify-between items-start mb-3 gap-4">
                                <h3 class="font-serif text-xl font-bold text-white leading-tight group-hover:text-brand-gold transition duration-300">
                                    {{ $product->nama }}
                                </h3>
                            </div>
                            
                            <p class="text-gray-400 font-light text-xs leading-relaxed mb-6 line-clamp-2">
                                {{ $product->deskripsi ?? 'Mahakarya busana eksklusif dengan detail jahitan presisi khas Reny Andry.' }}
                            </p>
                            
                            <div class="border-t border-white/10 pt-5 flex items-center justify-between">
                                <span class="text-brand-gold font-bold text-lg">
                                    {{ 'Rp ' . number_format($product->harga, 0, ',', '.') }}
                                </span>
                                <a href="https://wa.me/6281388129886?text={{ urlencode('Halo Reny Andry, saya tertarik dengan produk: ' . $product->nama) }}" 
                                   target="_blank"
                                   class="inline-flex items-center gap-2 text-white border border-white/20 px-4 py-2 text-[10px] font-bold tracking-widest uppercase hover:bg-brand-gold hover:border-brand-gold hover:text-brand-dark transition rounded-sm">
                                    Tanya Detail
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>

                <!-- TOMBOL LIHAT LAINNYA -->
                @if($products->count() > 6)
                <div class="text-center mt-20" id="load-more-container">
                    <button id="load-more-btn" class="inline-flex items-center gap-3 border border-brand-gold text-brand-gold px-12 py-4 text-sm font-bold tracking-widest hover:bg-brand-gold hover:text-brand-dark transition-all duration-300 group shadow-lg rounded-sm">
                        <svg class="w-4 h-4 transform group-hover:rotate-180 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        LIHAT KOLEKSI LAINNYA
                    </button>
                </div>
                @endif

                @else
                <!-- Kosong -->
                <div class="text-center py-20 border border-dashed border-white/10 rounded-sm">
                    <p class="text-gray-500 font-light text-sm">Belum ada koleksi yang diunggah ke katalog.</p>
                </div>
                @endif
            </div>
        </section>

        <style>
            .product-item.hidden-by-limit, .product-item.hidden-by-filter { display: none !important; }
        </style>

        <!-- JAVASCRIPT DROPDOWN FILTER & LOAD MORE -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const grid = document.getElementById('product-grid');
                if (!grid) return;

                const allProducts = Array.from(grid.querySelectorAll('.product-item'));
                const filterDropdown = document.getElementById('koleksi-filter');
                const loadMoreBtn = document.getElementById('load-more-btn');
                const loadMoreContainer = document.getElementById('load-more-container');
                
                const INITIAL_LIMIT = 6;
                let currentFilter = 'all';

                function applyFilterAndLimit() {
                    allProducts.forEach(el => el.classList.remove('hidden-by-filter', 'hidden-by-limit'));

                    let filteredItems = allProducts;
                    if (currentFilter !== 'all') {
                        filteredItems = allProducts.filter(el => {
                            try {
                                const categories = JSON.parse(el.getAttribute('data-category'));
                                if (categories && Array.isArray(categories) && categories.includes(currentFilter)) {
                                    return true;
                                }
                            } catch (e) {}
                            el.classList.add('hidden-by-filter');
                            return false; 
                        });
                    }

                    filteredItems.forEach((el, index) => {
                        if (index >= INITIAL_LIMIT) el.classList.add('hidden-by-limit');
                    });

                    if (loadMoreContainer) {
                        loadMoreContainer.classList.toggle('hidden', filteredItems.length <= INITIAL_LIMIT);
                    }
                }

                if (filterDropdown) {
                    filterDropdown.addEventListener('change', function() {
                        currentFilter = this.value;
                        applyFilterAndLimit();
                    });
                }

                if (loadMoreBtn) {
                    loadMoreBtn.addEventListener('click', function() {
                        grid.querySelectorAll('.product-item:not(.hidden-by-filter).hidden-by-limit').forEach(el => {
                            el.classList.remove('hidden-by-limit');
                        });
                        if (loadMoreContainer) loadMoreContainer.classList.add('hidden');
                    });
                }

                applyFilterAndLimit();
            });
        </script>

        <!-- BLOG & ARTIKEL SECTION (TERKONEKSI CMS) -->
        @if($articles->count() > 0)
        <section id="blog" class="py-24 bg-[#0a0a0a] border-t border-white/5">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Judul Dibuat Rata Tengah -->
                <div class="text-center mb-16 flex flex-col items-center">
                    <span class="text-brand-gold text-[10px] font-bold tracking-widest uppercase mb-3 border border-brand-gold/30 px-4 py-1.5 rounded-full bg-black">Jurnal Mode</span>
                    <h2 class="font-serif text-4xl md:text-5xl font-bold text-white">Artikel & Tren</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($articles as $article)
                    <article class="group cursor-pointer flex flex-col h-full bg-[#111] border border-white/5 rounded-sm overflow-hidden hover:border-brand-gold/50 transition duration-300">
                        <!-- Area Gambar -->
                        <div class="relative h-72 overflow-hidden bg-[#1a1a1a]">
                            @php
                                $imgArt = $article->image_url;
                                $finalImgArt = 'https://images.unsplash.com/photo-1550614000-4b95d4ed67fb?auto=format&fit=crop&w=600&q=80';
                                
                                if (!empty($imgArt)) {
                                    if (is_string($imgArt) && \Illuminate\Support\Str::startsWith($imgArt, '[')) {
                                        $parsed = json_decode($imgArt, true);
                                        if (is_array($parsed) && count($parsed) > 0) $imgArt = $parsed[0];
                                    }
                                    if (\Illuminate\Support\Str::startsWith($imgArt, ['http', 'https'])) {
                                        $finalImgArt = $imgArt;
                                    } else {
                                        $finalImgArt = asset('storage/' . $imgArt);
                                    }
                                }
                            @endphp
                            <img src="{{ $finalImgArt }}" alt="{{ $article->judul }}" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700 opacity-80 group-hover:opacity-100">
                            <div class="absolute top-4 left-4 bg-brand-gold text-brand-dark px-3 py-1 text-[10px] font-bold tracking-wider uppercase shadow-md">
                                {{ $article->kategori ?? 'FASHION' }}
                            </div>
                        </div>
                        
                        <!-- Konten Artikel -->
                        <div class="p-6 flex flex-col flex-grow">
                            <a href="{{ route('blog.show', $article->id) }}" class="block">
                                <h3 class="font-serif text-2xl font-bold mb-3 text-white group-hover:text-brand-gold transition leading-tight line-clamp-2">{{ $article->judul }}</h3>
                            </a>
                            <p class="text-gray-400 text-sm line-clamp-3 font-light leading-relaxed mb-6 flex-grow">
                                {{ Str::limit(strip_tags($article->konten), 120) }}
                            </p>
                            <!-- Tombol Baca Selengkapnya -->
                            <a href="{{ route('blog.show', $article->id) }}" class="inline-block mt-auto text-brand-gold font-bold text-xs tracking-widest uppercase hover:text-white transition w-max border-b border-brand-gold hover:border-white pb-1">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                    @endforeach
                </div>

                <!-- Tombol Lihat Semua Artikel -->
                <div class="text-center mt-16">
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-3 border border-gray-600 text-gray-300 px-10 py-3 text-sm font-bold tracking-widest hover:border-brand-gold hover:text-brand-gold transition-all duration-300 group rounded-sm bg-black/50">
                        LIHAT SEMUA JURNAL
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>
        </section>
        @endif

        <!-- FAQ SECTION (TERKONEKSI CMS) -->
        @if($faqs->count() > 0)
        <section class="py-24 bg-brand-cream text-brand-dark">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="font-serif text-4xl font-bold mb-4">Pertanyaan Umum</h2>
                    <p class="text-gray-500 text-sm">Informasi seputar proses pemesanan dan layanan kami.</p>
                </div>
                
                <div class="space-y-4">
                    @foreach($faqs as $faq)
                    <details class="group bg-white border border-gray-200 p-6 [&_summary::-webkit-details-marker]:hidden shadow-sm">
                        <summary class="flex justify-between items-center font-bold cursor-pointer list-none">
                            <span class="font-serif text-lg text-brand-dark">{{ $faq->pertanyaan }}</span>
                            <span class="transition group-open:rotate-180 text-brand-gold">
                                <svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                            </span>
                        </summary>
                        <p class="text-gray-600 mt-4 leading-relaxed font-light text-sm">
                            {{ $faq->jawaban }}
                        </p>
                    </details>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- KONTAK & FOOTER SECTION -->
        <footer id="kontak" class="bg-brand-dark border-t border-brand-gold/30 pt-20 pb-8 relative overflow-hidden">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 text-left mb-16">
                    <!-- Brand Info -->
                    <div class="lg:col-span-1">
                        <div class="flex flex-col mb-6">
                            <span class="font-serif text-2xl font-bold tracking-widest text-white leading-none">RENY</span>
                            <span class="font-serif text-2xl font-bold tracking-widest text-brand-gold leading-none">ANDRY</span>
                        </div>
                        <p class="text-gray-400 font-light text-sm leading-relaxed mb-6">Menghadirkan keanggunan sejati dalam setiap jahitan. Spesialis gaun eksklusif untuk momen paling berharga Anda.</p>
                        <div class="flex gap-4">
                            <!-- Social Icons -->
                            <a href="#" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white hover:bg-brand-gold hover:border-brand-gold transition"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
                        </div>
                    </div>

                    <!-- Layanan Link -->
                    <div>
                        <h4 class="text-white font-bold tracking-widest text-xs uppercase mb-6">Pintasan Layanan</h4>
                        <ul class="space-y-3">
                            <li><a href="#layanan" class="text-gray-400 hover:text-brand-gold text-sm transition">Custom Kebaya</a></li>
                            <li><a href="#layanan" class="text-gray-400 hover:text-brand-gold text-sm transition">Gaun Pengantin</a></li>
                            <li><a href="#layanan" class="text-gray-400 hover:text-brand-gold text-sm transition">Sewa Kebaya Wisuda</a></li>
                            <li><a href="#koleksi" class="text-gray-400 hover:text-brand-gold text-sm transition">Koleksi Kain Batik</a></li>
                        </ul>
                    </div>

                    <!-- Kontak & Lokasi -->
                    <div class="lg:col-span-2">
                        <h4 class="text-white font-bold tracking-widest text-xs uppercase mb-6">Kunjungi Butik Kami</h4>
                        <div class="flex flex-col sm:flex-row gap-8">
                            <div class="flex-1">
                                <p class="text-brand-gold font-serif text-lg mb-2">Purwokerto, Banyumas</p>
                                <p class="text-gray-400 font-light text-sm leading-relaxed mb-4">
                                    Jawa Tengah, Indonesia.<br>
                                    Melayani konsultasi langsung dan pengukuran presisi.
                                </p>
                                <a href="https://wa.me/6281234567890" target="_blank" class="inline-block border border-brand-gold text-brand-gold px-6 py-2 text-xs font-bold tracking-widest hover:bg-brand-gold hover:text-brand-dark transition">
                                    HUBUNGI WHATSAPP
                                </a>
                            </div>
                            <!-- Placeholder Maps -->
                            <div class="flex-1 h-32 bg-gray-800 flex items-center justify-center border border-white/10">
                                <span class="text-gray-500 text-xs tracking-widest uppercase">Peta Google Maps</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row items-center justify-between">
                    <p class="text-gray-600 text-xs">&copy; {{ date('Y') }} Reny Andry Boutique. All rights reserved.</p>
                    <div class="flex gap-4 mt-4 md:mt-0">
                        <a href="#" class="text-gray-600 hover:text-white text-xs transition">Privacy Policy</a>
                        <a href="#" class="text-gray-600 hover:text-white text-xs transition">Terms of Service</a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- SISA KONTEN (Artikel, Testimoni, FAQ, Footer) dari kode sebelumnya biarkan di bawah sini -->
        
    </main>

    <!-- MODAL RESERVASI (HIDDEN BY DEFAULT) -->
    <div id="reservationModal" class="fixed inset-0 z-[100] hidden items-center justify-center">
        <!-- Overlay Gelap (Klik untuk menutup) -->
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>

        <!-- Box Modal -->
        <div class="relative bg-brand-cream w-full max-w-lg mx-4 rounded-xl shadow-2xl overflow-y-auto max-h-[90vh]">
            <div class="p-8 md:p-10 text-brand-dark">
                <!-- Header Modal -->
                <div class="text-center mb-8">
                    <p class="text-brand-gold font-bold tracking-widest text-[10px] uppercase mb-2">Exquisite Tailoring & Rental</p>
                    <h3 class="font-serif text-3xl font-bold mb-2">Reservasi Konsultasi Butik</h3>
                    <p class="text-gray-500 text-xs font-light">Jadwalkan janji fitting, ukur badan, atau konsultasi personal dengan Ibu Reny Andry.</p>
                </div>

                <!-- Form Terhubung ke Logic Reservasi -->
                <form action="{{ route('reservasi.store') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-bold tracking-widest text-brand-dark uppercase mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input type="text" name="nama_lengkap" required class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold" placeholder="Contoh: Sarah Amanda">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold tracking-widest text-brand-dark uppercase mb-2">Nomor Whatsapp</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <input type="tel" name="whatsapp" required class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold" placeholder="Contoh: 081234567xxx">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold tracking-widest text-brand-dark uppercase mb-2">Jenis Layanan</label>
                        <select id="jenis_layanan_modal" name="jenis_layanan" required class="block w-full pl-3 pr-10 py-3 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold appearance-none">
                            <option value="" disabled selected>Pilih Layanan</option>
                            <option value="Custom Busana">Custom Busana</option>
                            <option value="Jahit Kebaya Premium">Jahit Kebaya Premium</option>
                            <option value="Jahit Batik Eksklusif">Jahit Batik Eksklusif</option>
                            <option value="Sewa Kebaya Pengantin">Sewa Kebaya Pengantin</option>
                            <option value="Sewa Kebaya Koleksi Wisuda">Sewa Kebaya Koleksi Wisuda</option>
                            <option value="Katalog Kain Batik Tulis">Pembelian Kain Batik</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold tracking-widest text-brand-dark uppercase mb-2">Tanggal Janji</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <input type="date" name="tanggal_acara" required class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold tracking-widest text-brand-dark uppercase mb-2">Waktu / Jam</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <select name="waktu_jam" required class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold appearance-none">
                                    <option value="10:00 WIB">10:00 WIB</option>
                                    <option value="11:00 WIB">11:00 WIB</option>
                                    <option value="13:00 WIB">13:00 WIB</option>
                                    <option value="14:00 WIB">14:00 WIB</option>
                                    <option value="15:00 WIB">15:00 WIB</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold tracking-widest text-brand-dark uppercase mb-2">Catatan Model (Opsional)</label>
                        <div class="relative">
                            <div class="absolute top-3 left-3 pointer-events-none">
                                <svg class="h-4 w-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            </div>
                            <textarea name="catatan" rows="3" class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold" placeholder="Contoh: Jahit kebaya modern kerah sabrina untuk lamaran tanggal 18 Juli..."></textarea>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4 pt-4">
                        <button type="button" onclick="closeModal()" class="w-1/2 py-3 border border-gray-300 text-brand-dark text-xs font-bold tracking-widest uppercase rounded-lg hover:bg-gray-50 transition">
                            KEMBALI
                        </button>
                        <button type="submit" class="w-1/2 py-3 bg-[#1a1a1a] text-white text-xs font-bold tracking-widest uppercase rounded-lg hover:bg-brand-gold hover:text-brand-dark transition duration-300 shadow-lg">
                            KIRIM RESERVASI !
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Javascript untuk Auto Slider Background -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const heroSlider = document.getElementById('hero-slider');
            
            // Siapkan 3 URL gambar latar belakang bernuansa butik elegan
            const backgroundImages = [
                "url('https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=1920&q=80')", // Gaun elegan
                "url('https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=1920&q=80')", // Proses jahit/fitting
                "url('https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1920&q=80')"  // Suasana Butik Fashion
            ];
            
            let currentIndex = 0;
            
            // Fungsi untuk mengganti gambar secara berulang setiap 5 detik
            setInterval(() => {
                currentIndex = (currentIndex + 1) % backgroundImages.length;
                heroSlider.style.backgroundImage = backgroundImages[currentIndex];
            }, 5000); // 5000ms = 5 detik
        });

        // FUNGSI UNTUK MENGENDALIKAN MODAL RESERVASI
        function openModal(serviceName) {
            const modal = document.getElementById('reservationModal');
            const selectLayanan = document.getElementById('jenis_layanan_modal');
            
            // Otomatis memilih layanan di dropdown sesuai kartu yang diklik
            if(serviceName && selectLayanan) {
                // Loop untuk mencari opsi yang cocok
                for(let i = 0; i < selectLayanan.options.length; i++) {
                    if(selectLayanan.options[i].value === serviceName) {
                        selectLayanan.selectedIndex = i;
                        break;
                    }
                }
            }
            
            // Tampilkan modal dan kunci scroll latar belakang
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden'; 
        }

        function closeModal() {
            const modal = document.getElementById('reservationModal');
            // Sembunyikan modal dan kembalikan scroll
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

    </script>
    <!-- FLOATING WHATSAPP BUTTON -->
    <a href="https://wa.me/6281234567890" target="_blank" class="fixed bottom-8 right-8 w-14 h-14 bg-[#25D366] rounded-full flex items-center justify-center text-white hover:bg-green-600 hover:scale-110 transition duration-300 shadow-2xl z-50">
        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
        </svg>
    </a>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const grid = document.getElementById('product-grid');
            if (!grid) return; // Keluar jika grid tidak ada (produk kosong)

            const allProducts = Array.from(grid.querySelectorAll('.product-item'));
            const filterBtns = document.querySelectorAll('.filter-btn');
            const loadMoreBtn = document.getElementById('load-more-btn');
            const loadMoreContainer = document.getElementById('load-more-container');
            
            // Konfigurasi
            const INITIAL_LIMIT = 6;
            let currentFilter = 'all';

            // --- FUNGSI UTAMA: MENYARING PRODUK ---
            function applyFilterAndLimit() {
                // 1. Reset semua status penyembunyian
                allProducts.forEach(el => {
                    el.classList.remove('hidden-by-filter', 'hidden-by-limit');
                });

                // 2. Terapkan Filter Kategori (Mengecek format JSON Array)
                let filteredItems = allProducts;
                if (currentFilter !== 'all') {
                    filteredItems = allProducts.filter(el => {
                        // Ambil data-category JSON dan ubah kembali jadi array Javascript
                        try {
                            const categories = JSON.parse(el.getAttribute('data-category'));
                            // Cek apakah kategori yang dipilih ADA di dalam array produk
                            if (categories && Array.isArray(categories) && categories.includes(currentFilter)) {
                                return true; // Cocok
                            }
                        } catch (e) { console.error("Error parsing category JSON", e); }
                        
                        // Tidak cocok -> Beri class sembunyi filter
                        el.classList.add('hidden-by-filter');
                        return false; 
                    });
                }

                // 3. Terapkan Limit 6 Kartu Awal (Hanya pada item yang lolos filter)
                let visibleCount = 0;
                filteredItems.forEach((el, index) => {
                    if (index >= INITIAL_LIMIT) {
                        el.classList.add('hidden-by-limit'); // Sembunyikan item ke-7 keatas
                    } else {
                        visibleCount++;
                    }
                });

                // 4. Atur Tampilan Tombol "Lihat Lainnya"
                // Tombol hanya muncul jika jumlah item yang lolos filter LEBIH BANYAK dari limit 6
                if (loadMoreContainer) {
                    if (filteredItems.length > INITIAL_LIMIT) {
                        loadMoreContainer.classList.remove('hidden');
                    } else {
                        loadMoreContainer.classList.add('hidden');
                    }
                }
            }

            // --- EVENT: KLIK TOMBOL FILTER ---
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Update tampilan tombol aktif
                    filterBtns.forEach(b => {
                        b.classList.remove('active', 'border-brand-gold', 'text-brand-gold');
                        b.classList.add('border-transparent', 'text-gray-400');
                        b.classList.remove('text-white', 'font-bold');
                        b.classList.add('font-semibold');
                    });
                    this.classList.add('active', 'border-brand-gold', 'text-brand-gold');
                    this.classList.remove('border-transparent', 'text-gray-400', 'font-semibold');
                    this.classList.add('text-white', 'font-bold');

                    // Set filter baru dan jalankan fungsi utama
                    currentFilter = this.getAttribute('data-filter');
                    applyFilterAndLimit();
                });
            });

            // --- EVENT: KLIK TOMBOL LIHAT LAINNYA ---
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    // Temukan item yang lolos filter TAPI disembunyikan oleh limit 6
                    const hiddenItemsInCurrentFilter = grid.querySelectorAll('.product-item:not(.hidden-by-filter).hidden-by-limit');
                    
                    hiddenItemsInCurrentFilter.forEach(el => {
                        // Munculkan kembali dengan animasi halus (opsional dengan Tailwind transition)
                        el.classList.remove('hidden-by-limit');
                    });

                    // Sembunyikan tombolnya karena semua sudah tampil
                    if (loadMoreContainer) loadMoreContainer.classList.add('hidden');
                });
            }

            // Jalankan fungsi limit 6 saat halaman pertama dimuat
            applyFilterAndLimit();
        });
    </script>
</body>
</html>