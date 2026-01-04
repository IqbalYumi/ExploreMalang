<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profile | Explore Malang</title>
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
            <li><a href="/destinasi" class="hover:text-emerald-500">Destinasi</a></li>
            <li><a href="/profile" class="text-emerald-500 font-semibold">Profile</a></li>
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
<section class="pt-32 pb-16 bg-white">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold text-slate-800 mb-4">
            Tentang Explore Malang
        </h2>
        <p class="text-slate-600 max-w-3xl mx-auto">
            Explore Malang adalah platform informasi destinasi wisata yang membantu
            pengguna menemukan tempat wisata terbaik di Kota Malang dengan tampilan
            modern, ringan, dan mudah digunakan.
        </p>
    </div>
</section>

<!-- Content -->
<section class="container mx-auto px-6 pb-24">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

        <!-- Card 1 -->
        <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl transition p-8 text-center">
            <div class="text-emerald-500 text-5xl mb-4">🌍</div>
            <h3 class="text-xl font-semibold text-slate-800 mb-2">Tujuan</h3>
            <p class="text-slate-600 text-sm">
                Menyediakan informasi wisata Malang secara lengkap dan mudah diakses
                oleh semua kalangan.
            </p>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl transition p-8 text-center">
            <div class="text-emerald-500 text-5xl mb-4">✨</div>
            <h3 class="text-xl font-semibold text-slate-800 mb-2">Visi</h3>
            <p class="text-slate-600 text-sm">
                Menjadi platform referensi wisata digital terbaik untuk Kota Malang
                dan sekitarnya.
            </p>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl transition p-8 text-center">
            <div class="text-emerald-500 text-5xl mb-4">🤝</div>
            <h3 class="text-xl font-semibold text-slate-800 mb-2">Misi</h3>
            <p class="text-slate-600 text-sm">
                Membantu wisatawan menemukan destinasi terbaik dengan tampilan modern
                dan user-friendly.
            </p>
        </div>

    </div>
</section>

<!-- Team Section -->
<section class="bg-white py-20">
    <div class="container mx-auto px-6 text-center">
        <h3 class="text-3xl font-bold text-slate-800 mb-10">
            Tim Pengembang
        </h3>

        <div class="flex flex-col md:flex-row justify-center gap-10">
            <div class="bg-slate-50 rounded-3xl p-8 w-64 shadow-sm">
                <div class="w-24 h-24 mx-auto rounded-full bg-emerald-100 flex items-center justify-center text-3xl">
                    👨‍💻
                </div>
                <h4 class="mt-4 font-semibold text-slate-800">Nama Kamu</h4>
                <p class="text-sm text-slate-500">Web Developer</p>
            </div>

            <div class="bg-slate-50 rounded-3xl p-8 w-64 shadow-sm">
                <div class="w-24 h-24 mx-auto rounded-full bg-emerald-100 flex items-center justify-center text-3xl">
                    🎨
                </div>
                <h4 class="mt-4 font-semibold text-slate-800">Nama Tim</h4>
                <p class="text-sm text-slate-500">UI / UX Designer</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
    © 2026 Explore Malang
</footer>

</body>
</html>
