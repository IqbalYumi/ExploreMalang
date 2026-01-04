<!DOCTYPE html>
<html>
<head>
    <title>Admin Destinasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8">

<div class="flex justify-between mb-6">
    <h1 class="text-2xl font-bold">Daftar Destinasi</h1>
    <a href="/admin/destinasi/create"
       class="bg-black text-white px-4 py-2 rounded">
        + Tambah Destinasi
    </a>
</div>

<table class="w-full bg-white shadow rounded">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3">Nama</th>
            <th>Kategori</th>
            <th>Alamat</th>
        </tr>
    </thead>
    <tbody>
        @foreach($destinasi as $d)
        <tr class="border-t">
            <td class="p-3">{{ $d->nama }}</td>
            <td>{{ $d->kategori }}</td>
            <td>{{ $d->alamat }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
