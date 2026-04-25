<!DOCTYPE html>
<html lang="id">

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="UTF-8">
  <title>GlowSkincare Store</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- Navbar -->
<nav class="bg-white shadow-md sticky top-0 z-50 border-b border-gray-200">
  <div class="container mx-auto px-4 py-3 flex justify-between items-center">

    <!-- Logo + Nama -->
    <div class="flex items-center space-x-2 hover:scale-105 transition duration-300">

      <img
        src="img/logo.png"
        alt="Logo Skincare"
        class="w-10 h-10">

      <h1 class="text-xl font-bold text-pink-600 tracking-wide">
        GlowSkincare
      </h1>

    </div>

    <!-- Menu -->
    <ul class="flex space-x-8 font-semibold">

      <li>
        <a href="index.php"
        class="hover:text-pink-600 hover:underline transition">
        BERANDA
        </a>
      </li>

      <li>
        <a href="produk.php"
        class="hover:text-pink-600 hover:underline transition">
        PRODUK
        </a>
      </li>

      <li>
        <a href="kontak.php"
        class="hover:text-pink-600 hover:underline transition">
        KONTAK
        </a>
      </li>

    </ul>

  </div>
</nav>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-pink-500 via-pink-400 to-pink-300 text-white py-16 text-center">



<h2 class="text-4xl font-bold mb-4">
✨ Kulit Sehat dan Cerah Dimulai dari Sini
</h2>

<p class="mb-6 text-lg">
Temukan produk skincare terbaik untuk perawatan wajahmu
</p>

<a href="produk.php"
class="bg-white text-pink-600 px-6 py-3 rounded-lg font-semibold shadow-lg hover:bg-pink-100 transition">
Lihat Produk
</a>

</section>

<!-- Produk -->
<section class="container mx-auto px-4 py-12">

  <!-- Judul -->
  <div class="text-center mb-10">

    <h3 class="text-3xl font-bold text-pink-600">
      Produk Skincare Terlaris
    </h3>

    <p class="text-gray-500 mt-2">
      Rekomendasi produk perawatan kulit terbaik
    </p>

  </div>

  <!-- Grid Produk -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

    <!-- produk 1 -->
    <div class="bg-white rounded-2xl shadow-lg p-5 hover:shadow-2xl transition">

      <img src="img/skincare1.jpg"
           class="rounded-xl mb-4 w-full h-52 object-cover">

      <h4 class="font-semibold text-lg">
        Facial Wash Brightening
      </h4>

      <p class="text-pink-600 font-bold mt-1">
        Rp 75.000
      </p>

      <button class="mt-4 w-full bg-pink-600 text-white py-2 rounded-lg hover:bg-pink-700">
        Detail
      </button>

    </div>

    <!-- produk 2 -->
    <div class="bg-white rounded-2xl shadow-lg p-5 hover:shadow-2xl transition">

      <img src="img/skincaregs.jpg"
           class="rounded-xl mb-4 w-full h-52 object-cover">

      <h4 class="font-semibold text-lg">
        Serum Vitamin C
      </h4>

      <p class="text-pink-600 font-bold mt-1">
        Rp 120.000
      </p>

      <button class="mt-4 w-full bg-pink-600 text-white py-2 rounded-lg hover:bg-pink-700">
        Detail
      </button>

    </div>

    <!-- produk 3 -->
    <div class="bg-white rounded-2xl shadow-lg p-5 hover:shadow-2xl transition">

      <img src="img/skincaregse.jpg"
           class="rounded-xl mb-4 w-full h-52 object-cover">

      <h4 class="font-semibold text-lg">
        Moisturizer Hydrating
      </h4>

      <p class="text-pink-600 font-bold mt-1">
        Rp 95.000
      </p>

      <button class="mt-4 w-full bg-pink-600 text-white py-2 rounded-lg hover:bg-pink-700">
        Detail
      </button>

    </div>

  </div>

</section>

<!-- Info Toko -->
<div class="container mx-auto text-center mb-10">

  <div class="mt-6 bg-white shadow-md rounded-xl p-6 max-w-xl mx-auto">

    <h2 class="text-2xl font-bold text-pink-600 mb-2">
      Store Offline GlowSkincare
    </h2>

    <p class="text-gray-600 mb-3">
      Silakan kunjungi alamat berikut:
    </p>

    <p class="font-semibold text-gray-800">
      📍 Jl. Cilebut Barat  
      Kabupaten Bogor
    </p>

    <div class="mt-4 text-sm text-gray-500">

      <p>
        Jam Operasional:
        <span class="font-medium text-gray-700">
          09.00 - 21.00 WIB
        </span>
      </p>

    </div>

  </div>

</div>

<!-- Footer -->
<footer class="bg-gray-800 text-white text-center py-4">

  <p>
    &copy; 2026 GlowSkincare. All rights reserved.
  </p>

</footer>

</body>
</html>