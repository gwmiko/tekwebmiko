<?php
include "koneksi.php";

/* ambil id dari URL */
if (!isset($_GET['id'])) {
    die("ID produk tidak ditemukan");
}

$id = $_GET['id'];

/* ambil data produk */
$data = mysqli_query($koneksi,
    "SELECT * FROM produk WHERE id_produk='$id'");

$row = mysqli_fetch_assoc($data);

if (!$row) {
    die("Data produk tidak ditemukan");
}

/* proses update */
if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($koneksi,
        "UPDATE produk SET
        nama_produk='$nama',
        harga_produk='$harga',
        deskripsi='$deskripsi'
        WHERE id_produk='$id'");

    header("Location: produk.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk Skincare - GlowSkincare</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-lg">

    <h1 class="text-2xl font-bold text-pink-600 mb-6 text-center">
        Edit Produk Skincare
    </h1>

    <form method="POST">

        <!-- Nama Produk -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">
                Nama Produk Skincare
            </label>

            <input type="text"
                   name="nama"
                   value="<?= $row['nama_produk']; ?>"
                   required
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-500">
        </div>

        <!-- Harga -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">
                Harga Produk
            </label>

            <input type="number"
                   name="harga"
                   value="<?= $row['harga_produk']; ?>"
                   required
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-500">
        </div>

        <!-- Deskripsi -->
        <div class="mb-6">
            <label class="block font-semibold mb-1">
                Deskripsi Produk
            </label>

            <textarea name="deskripsi"
                      rows="3"
                      class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-500"><?= $row['deskripsi']; ?></textarea>
        </div>

        <!-- Tombol -->
        <div class="flex justify-between">

            <a href="produk.php"
               class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">
               Kembali
            </a>

            <button type="submit"
                    name="update"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-lg shadow-md">
                    Update Produk
            </button>

        </div>

    </form>

</div>

</body>
</html>