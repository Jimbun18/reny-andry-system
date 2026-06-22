<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Mode - Reny Andry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Lato', 'sans-serif'], serif: ['Playfair Display', 'serif'] }, colors: { brand: { gold: '#D4AF37', dark: '#0A0A0A' } } } } }
    </script>
</head>
<body class="bg-brand-dark text-white font-sans antialiased">
    
    <!-- Navbar Sederhana -->
    <header class="border-b border-white/10 bg-[#0a0a0a]">
        <div class="max-w-[1400px] mx-auto px-4 py-6 flex items-center justify-between">
            <a href="/" class="flex items-center gap-4">
                <span class="font-serif text-xl font-bold tracking-widest text-white leading-none">RENY ANDRY</span>
            </a>
            <a href="/" class="text-brand-gold text-xs font-bold tracking-widest uppercase hover:text-white transition">&larr; Kembali ke Beranda</a>
        </div>
    </header>

    <main class="py-20">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h1 class="font-serif text-4xl md:text-5xl font-bold mb-4">Semua Jurnal & Tren</h1>
                <p class="text-gray-400 font-light max-w-2xl mx-auto">Kumpulan artikel, tips mode, dan inspirasi gaya eksklusif dari meja redaksi Reny Andry.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($articles as $article)
                <!-- (Gunakan struktur card yang sama dengan yang ada di welcome.blade.php) -->
                <article class="group cursor-pointer flex flex-col h-full bg-[#111] border border-white/5 rounded-sm overflow-hidden hover:border-brand-gold/50 transition duration-300">
                    <div class="relative h-72 overflow-hidden bg-[#1a1a1a]">
                        @php
                            $imgArt = $article->image_url;
                            $finalImgArt = 'https://images.unsplash.com/photo-1550614000-4b95d4ed67fb?auto=format&fit=crop&w=600&q=80';
                            if (!empty($imgArt)) {
                                if (is_string($imgArt) && \Illuminate\Support\Str::startsWith($imgArt, '[')) {
                                    $parsed = json_decode($imgArt, true);
                                    if (is_array($parsed) && count($parsed) > 0) $imgArt = $parsed[0];
                                }
                                $finalImgArt = \Illuminate\Support\Str::startsWith($imgArt, ['http', 'https']) ? $imgArt : asset('storage/' . $imgArt);
                            }
                        @endphp
                        <img src="{{ $finalImgArt }}" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700 opacity-80 group-hover:opacity-100">
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="font-serif text-xl font-bold mb-3 text-white group-hover:text-brand-gold transition">{{ $article->judul }}</h3>
                        <p class="text-gray-400 text-sm line-clamp-3 font-light mb-6 flex-grow">{{ Str::limit(strip_tags($article->konten), 120) }}</p>
                        <a href="{{ route('blog.show', $article->id) }}" class="text-brand-gold font-bold text-xs tracking-widest uppercase hover:text-white transition w-max">Baca Selengkapnya &rarr;</a>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- Pagination Links -->
            <div class="mt-16 flex justify-center">
                {{ $articles->links() }}
            </div>
        </div>
    </main>
</body>
</html>