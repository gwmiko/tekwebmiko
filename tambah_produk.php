<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($koneksi,
        "INSERT INTO produk
        (nama_produk, harga_produk, deskripsi)
        VALUES
        ('$nama', '$harga', '$deskripsi')"
    );

    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Produk Skincare</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-lg">

    <h1 class="text-2xl font-bold text-pink-600 mb-6 text-center">
        Tambah Produk Skincare
    </h1>

    <form method="POST">

        <!-- Nama Produk -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">
                Nama Produk
            </label>

            <input type="text"
                   name="nama"
                   required
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-500">
        </div>

        <!-- Harga -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">
                Harga
            </label>

            <input type="number"
                   name="harga"
                   required
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-500">
        </div>

        <!-- Deskripsi -->
        <div class="mb-6">
            <label class="block font-semibold mb-1">
                Deskripsi
            </label>

            <textarea name="deskripsi"
                      rows="3"
                      class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-500"></textarea>
        </div>

        <!-- Tombol -->
        <div class="flex justify-between">

            <a href="produk.php"
               class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">
               Kembali
            </a>

            <button type="submit"
                    name="simpan"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-lg">
                    Simpan
            </button>

        </div>

    </form>

</div>

</body>
</html>