<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Explore Malang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite('resources/css/app.css')
</head>
<body class="bg-white text-slate-700">

<!-- Navbar -->
<nav class="fixed top-0 w-full z-50 backdrop-blur-md bg-white/60 border-b border-white/30">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-semibold text-slate-800">Explore Malang</h1>

        <ul class="hidden md:flex space-x-8 font-medium">
            <li><a href="/" class="hover:text-emerald-500">Home</a></li>
            <li><a href="/destinasi" class="hover:text-emerald-500">Destinasi</a></li>
            <li><a href="/profile" class="hover:text-emerald-500">Profile</a></li>
            <li><a href="/kontak" class="hover:text-emerald-500">Kontak</a></li>
        </ul>

        <div class="flex space-x-3">
            <a href="/login" class="px-4 py-2 rounded-lg hover:bg-white/70">Sign In</a>
            <a href="/register" class="px-4 py-2 rounded-lg bg-emerald-500 text-white hover:bg-emerald-600">
                Sign Up
            </a>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="min-h-screen flex items-center bg-gradient-to-b from-white to-slate-50 pt-28">
    <div class="container mx-auto px-6 grid md:grid-cols-2 gap-14 items-center">

        <!-- Text -->
        <div>
            <h2 class="text-5xl font-bold text-slate-800 mb-6">
                Jelajahi Keindahan <br>
                <span class="text-emerald-500">Malang Raya</span>
            </h2>
            <p class="text-slate-600 mb-8 max-w-lg">
                Temukan destinasi wisata ikonik dan penuh warna di Kota Malang.
            </p>
            <a href="/destinasi"
                class="inline-block px-6 py-3 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 shadow">
                Jelajahi Sekarang
            </a>
        </div>

        <!-- Image -->
        <div class="relative">
            <img
                src="https://blue.kumparan.com/image/upload/fl_progressive,fl_lossy,c_fill,f_auto,q_auto:best,w_1024/v1634025439/01jv64tkfskm12tc0gn5p996yz.jpg"
                alt="Kampung Pelangi Malang"
                class="rounded-3xl shadow-xl">
            <div class="absolute -bottom-6 -right-6 w-40 h-40 bg-emerald-300/30 rounded-full blur-3xl"></div>
        </div>

    </div>
</section>

<!-- Destinasi -->
<section class="container mx-auto px-6 py-20">
    <h3 class="text-3xl font-bold text-center mb-12 text-slate-800">
        Destinasi Unggulan
    </h3>

    <div class="grid md:grid-cols-3 gap-10">

        <!-- Kampung Pelangi -->
        <div class="bg-white rounded-3xl shadow hover:shadow-xl transition overflow-hidden">
            <img src="https://blue.kumparan.com/image/upload/fl_progressive,fl_lossy,c_fill,f_auto,q_auto:best,w_1024/v1634025439/01jv64tkfskm12tc0gn5p996yz.jpg"
                class="h-56 w-full object-cover">

            <div class="p-6">
                <h4 class="text-xl font-semibold text-slate-800 mb-2">
                    Kampung Pelangi Jodipan
                </h4>

                <p class="text-sm text-slate-600 mb-3">
                    Kampung wisata penuh warna yang menjadi ikon Kota Malang.
                </p>

                <p class="text-sm text-slate-500 mb-4">
                    📍 Gang 1 Jodipan, Kesatrian, Kec. Blimbing, Kota Malang, Jawa Timur
                </p>

                <a href="https://m.kumparan.com/jendela-dunia/kampung-pelangi-200-destinasi-wisata-menarik-dekat-sungai-cikapundung-2547YC7H9oe"
                   target="_blank"
                   class="text-emerald-600 font-medium hover:underline text-sm">
                    Lihat Artikel Lengkap →
                </a>
            </div>
        </div>

        <!-- Dummy Destinasi -->
        <div class="bg-white rounded-3xl shadow p-6 flex items-center justify-center text-slate-400">
            Destinasi lainnya
        </div>

        <div class="bg-white rounded-3xl shadow p-6 flex items-center justify-center text-slate-400">
            Destinasi lainnya
        </div>

    </div>
</section>

<!-- Footer -->
<footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
    © 2026 Explore Malang
</footer>

</body>
</html>
