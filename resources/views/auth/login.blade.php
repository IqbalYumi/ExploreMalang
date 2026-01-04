<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Explore Malang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
    <h1 class="text-2xl font-bold text-center mb-6">Login</h1>

    <form method="POST" action="/login" class="space-y-4">
        @csrf

        <input type="email" name="email" placeholder="Email"
            class="w-full border rounded-lg px-4 py-2">

        <input type="password" name="password" placeholder="Password"
            class="w-full border rounded-lg px-4 py-2">

        <button class="w-full bg-black text-white py-2 rounded-lg">
            Login
        </button>
    </form>

    <p class="text-center text-sm mt-4">
        Belum punya akun?
        <a href="/register" class="text-blue-600">Daftar</a>
    </p>
</div>

</body>
</html>
