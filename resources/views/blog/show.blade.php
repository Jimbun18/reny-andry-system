<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->judul }} - Reny Andry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Lato', 'sans-serif'], serif: ['Playfair Display', 'serif'] }, colors: { brand: { gold: '#D4AF37', dark: '#0A0A0A' } } } } }
    </script>
    <!-- Tambahan style untuk merapikan isi konten HTML dari Rich Text Editor -->
    <style>
        .prose p { margin-bottom: 1.5em; line-height: 1.8; color: #d1d5db; font-weight: 300; }
        .prose h2, .prose h3 { font-family: 'Playfair Display', serif; color: white; margin-top: 2em; margin-bottom: 0.5em; font-weight: bold; }
        .prose ul, .prose ol { margin-left: 1.5em; margin-bottom: 1.5em; color: #d1d5db; }
        .prose li { margin-bottom: 0.5em; }
    </style>
</head>
<body class="bg-brand-dark text-white font-sans antialiased">
    
    <!-- Navbar Sederhana -->
    <header class="border-b border-white/10 bg-[#0a0a0a]">
        <div class="max-w-[1400px] mx-auto px-4 py-6 flex items-center justify-between">
            <a href="/" class="flex items-center gap-4">
                <span class="font-serif text-xl font-bold tracking-widest text-white leading-none">RENY ANDRY</span>
            </a>
            <a href="{{ route('blog.index') }}" class="text-brand-gold text-xs font-bold tracking-widest uppercase hover:text-white transition">&larr; Kembali ke Jurnal</a>
        </div>
    </header>

    <main class="py-16">
        <article class="max-w-3xl mx-auto px-4 sm:px-6">
            <!-- Header Artikel -->
            <div class="text-center mb-10">
                <span class="text-brand-gold text-[10px] font-bold tracking-widest uppercase border border-brand-gold/30 px-3 py-1 rounded-sm">{{ $article->kategori ?? 'FASHION' }}</span>
                <h1 class="font-serif text-3xl md:text-5xl font-bold mt-6 mb-4 leading-tight">{{ $article->judul }}</h1>
                <p class="text-gray-500 text-sm">Diterbitkan pada {{ $article->created_at->format('d M Y') }}</p>
            </div>

            <!-- Gambar Utama -->
            @php
                $imgArt = $article->image_url;
                $finalImgArt = 'https://images.unsplash.com/photo-1550614000-4b95d4ed67fb?auto=format&fit=crop&w=1200&q=80';
                if (!empty($imgArt)) {
                    if (is_string($imgArt) && \Illuminate\Support\Str::startsWith($imgArt, '[')) {
                        $parsed = json_decode($imgArt, true);
                        if (is_array($parsed) && count($parsed) > 0) $imgArt = $parsed[0];
                    }
                    $finalImgArt = \Illuminate\Support\Str::startsWith($imgArt, ['http', 'https']) ? $imgArt : asset('storage/' . $imgArt);
                }
            @endphp
            <div class="w-full aspect-video bg-[#1a1a1a] mb-12 rounded-sm overflow-hidden">
                <img src="{{ $finalImgArt }}" alt="{{ $article->judul }}" class="w-full h-full object-cover">
            </div>

            <!-- Isi Konten dari Database -->
            <div class="prose max-w-none text-lg">
                {!! $article->konten !!}
            </div>
            
            <!-- Bagian Footer Artikel -->
            <div class="border-t border-white/10 mt-16 pt-8 text-center">
                <p class="text-gray-400 text-sm mb-4">Bagikan artikel ini</p>
                <div class="flex justify-center gap-4">
                    <!-- Tombol Share WA -->
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($article->judul . ' - ' . url()->current()) }}" target="_blank" class="w-10 h-10 rounded-full border border-gray-600 flex items-center justify-center hover:border-[#25D366] hover:text-[#25D366] transition">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                    </a>
                </div>
            </div>
        </article>
    </main>
</body>
</html>