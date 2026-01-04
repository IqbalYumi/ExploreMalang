<!DOCTYPE html>
<html>
<head>
    <title>Tambah Destinasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 bg-gray-100">

<h1 class="text-2xl font-bold mb-6">Tambah Destinasi</h1>

<form method="POST" action="/admin/destinasi" enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow space-y-4">
    @csrf

    <input type="text" name="nama" placeholder="Nama Destinasi"
        class="w-full border px-4 py-2 rounded">

    <input type="text" name="kategori" placeholder="Kategori"
        class="w-full border px-4 py-2 rounded">

    <textarea name="deskripsi" placeholder="Deskripsi"
        class="w-full border px-4 py-2 rounded"></textarea>

    <input type="text" name="alamat" placeholder="Alamat"
        class="w-full border px-4 py-2 rounded">

    <input type="file" name="gambar" class="w-full">

    <button class="bg-black text-white px-6 py-2 rounded">
        Simpan
    </button>
</form>

</body>
</html>
