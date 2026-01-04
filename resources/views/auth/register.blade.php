<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | Explore Malang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
    <h1 class="text-2xl font-bold text-center mb-6">Register</h1>

    <form method="POST" action="/register" class="space-y-4">
        @csrf

        <input type="text" name="name" placeholder="Nama"
            class="w-full border rounded-lg px-4 py-2">

        <input type="email" name="email" placeholder="Email"
            class="w-full border rounded-lg px-4 py-2">

        <input type="password" name="password" placeholder="Password"
            class="w-full border rounded-lg px-4 py-2">

        <input type="password" name="password_confirmation"
            placeholder="Konfirmasi Password"
            class="w-full border rounded-lg px-4 py-2">

        <button class="w-full bg-black text-white py-2 rounded-lg">
            Daftar
        </button>
    </form>

    <p class="text-center text-sm mt-4">
        Sudah punya akun?
        <a href="/login" class="text-blue-600">Login</a>
    </p>
</div>

</body>
</html>
