<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak | Explore Malang</title>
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
            <li><a href="/profile" class="hover:text-emerald-500">Profile</a></li>
            <li><a href="/kontak" class="text-emerald-500 font-semibold">Kontak</a></li>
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
            Hubungi Kami
        </h2>
        <p class="text-slate-600 max-w-2xl mx-auto">
            Punya pertanyaan, saran, atau ingin bekerja sama?
            Jangan ragu untuk menghubungi kami.
        </p>
    </div>
</section>

<!-- Content -->
<section class="container mx-auto px-6 pb-24">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

        <!-- Info -->
        <div class="bg-white rounded-3xl shadow-sm p-8">
            <h3 class="text-2xl font-semibold text-slate-800 mb-6">
                Informasi Kontak
            </h3>

            <div class="space-y-5 text-slate-600">
                <p>📍 Kota Malang, Jawa Timur</p>
                <p>📧 exploremalang@gmail.com</p>
                <p>📞 +62 812-3456-7890</p>
            </div>

            <div class="mt-8">
                <h4 class="font-semibold text-slate-800 mb-4">Ikuti Kami</h4>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center hover:bg-emerald-200">🌐</a>
                    <a href="#" class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center hover:bg-emerald-200">📷</a>
                    <a href="#" class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center hover:bg-emerald-200">💬</a>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-3xl shadow-sm p-8">
            <h3 class="text-2xl font-semibold text-slate-800 mb-6">
                Kirim Pesan
            </h3>

            <form action="#" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Nama</label>
                    <input type="text"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Pesan</label>
                    <textarea rows="5"
                              class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-400 focus:outline-none"></textarea>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-emerald-500 text-white font-semibold hover:bg-emerald-600 transition">
                    Kirim Pesan
                </button>
            </form>
        </div>

    </div>
</section>

<!-- Footer -->
<footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
    © 2026 Explore Malang
</footer>

</body>
</html>
