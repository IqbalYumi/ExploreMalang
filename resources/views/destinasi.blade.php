<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Destinasi Wisata | Explore Malang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 text-slate-700">

<!-- Navbar -->
<nav class="fixed top-0 w-full z-50 backdrop-blur-md bg-white/70 border-b border-slate-200">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-semibold text-slate-800">Explore Malang</h1>

        <ul class="hidden md:flex space-x-8 font-medium">
            <li><a href="/" class="hover:text-emerald-500">Home</a></li>
            <li><a href="/destinasi" class="text-emerald-500 font-semibold">Destinasi</a></li>
            <li><a href="/profile" class="hover:text-emerald-500">Profile</a></li>
            <li><a href="/kontak" class="hover:text-emerald-500">Kontak</a></li>
        </ul>

        <div class="flex space-x-3">
            <a href="/login" class="px-4 py-2 rounded-lg hover:bg-slate-100">Sign In</a>
            <a href="/register"
               class="px-4 py-2 rounded-lg bg-emerald-500 text-white hover:bg-emerald-600">
                Sign Up
            </a>
        </div>
    </div>
</nav>

<!-- Header -->
<section class="pt-32 pb-10 bg-white">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold text-slate-800 mb-4">
            Destinasi Wisata
        </h2>
        <p class="text-slate-600 max-w-2xl mx-auto">
            Cari dan temukan destinasi wisata favoritmu di Malang.
        </p>
    </div>
</section>

<!-- Search Bar -->
<section class="container mx-auto px-6 mb-14">
    <div class="max-w-xl mx-auto">
        <input
            type="text"
            id="searchInput"
            placeholder="Cari destinasi wisata..."
            class="w-full px-5 py-3 rounded-2xl border border-slate-300 focus:ring-2 focus:ring-emerald-400 focus:outline-none shadow-sm">
    </div>
</section>

<!-- Destinasi List -->
<section class="container mx-auto px-6 pb-24">
    <div id="destinasiList" class="grid grid-cols-1 md:grid-cols-3 gap-10">

        @forelse($destinasi as $item)
        <div class="destinasi-item bg-white rounded-3xl shadow-sm hover:shadow-xl transition overflow-hidden"
             data-nama="{{ strtolower($item->nama) }}"
             data-kategori="{{ strtolower($item->kategori) }}">
            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" class="w-full h-56 object-cover">

            <div class="p-6">
                <h3 class="text-xl font-semibold text-slate-800 mb-2">
                    {{ $item->nama }}
                </h3>

                <p class="text-sm text-slate-600 mb-2">
                    {{ $item->deskripsi }}
                </p>

                <p class="text-sm text-slate-500 mb-4">
                    📍 {{ $item->lokasi }}
                </p>

                <span class="inline-block text-xs px-3 py-1 bg-emerald-100 text-emerald-600 rounded-full">
                    {{ $item->kategori }}
                </span>
            </div>
        </div>
        @empty
        <p class="text-center text-gray-500 col-span-3">Belum ada destinasi.</p>
        @endforelse

    </div>
</section>

<!-- Footer -->
<footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
    © 2026 Explore Malang
</footer>

<!-- Search Script -->
<script>
    const searchInput = document.getElementById('searchInput');
    const items = document.querySelectorAll('.destinasi-item');

    searchInput.addEventListener('keyup', function () {
        const keyword = searchInput.value.toLowerCase();

        items.forEach(item => {
            const nama = item.dataset.nama;
            const kategori = item.dataset.kategori;

            if (nama.includes(keyword) || kategori.includes(keyword)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>

</body>
</html>
