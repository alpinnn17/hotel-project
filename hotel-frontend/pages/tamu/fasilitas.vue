<template>
  <div>
    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 text-center">Fasilitas Hotel</h1>
    <p class="text-gray-500 text-center max-w-2xl mx-auto mb-12">Nikmati berbagai fasilitas terbaik yang kami sediakan untuk kenyamanan Anda</p>

    <!-- Fasilitas Umum -->
    <div class="mb-12">
      <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">🏨 Fasilitas Umum</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
          <div class="text-4xl mb-3">🏊</div>
          <h3 class="font-semibold text-lg">Kolam Renang</h3>
          <p class="text-gray-500 text-sm mt-2">Kolam renang outdoor dengan pemandangan kota</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
          <div class="text-4xl mb-3">💪</div>
          <h3 class="font-semibold text-lg">Fitness Center</h3>
          <p class="text-gray-500 text-sm mt-2">Peralatan gym modern lengkap</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
          <div class="text-4xl mb-3">🍽️</div>
          <h3 class="font-semibold text-lg">Restoran</h3>
          <p class="text-gray-500 text-sm mt-2">Menu internasional dan lokal</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
          <div class="text-4xl mb-3">🅿️</div>
          <h3 class="font-semibold text-lg">Parkir Gratis</h3>
          <p class="text-gray-500 text-sm mt-2">Area parkir luas dan aman</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
          <div class="text-4xl mb-3">📶</div>
          <h3 class="font-semibold text-lg">WiFi Gratis</h3>
          <p class="text-gray-500 text-sm mt-2">Akses internet cepat 24 jam</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
          <div class="text-4xl mb-3">🧺</div>
          <h3 class="font-semibold text-lg">Laundry</h3>
          <p class="text-gray-500 text-sm mt-2">Layanan cuci dan setrika</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
          <div class="text-4xl mb-3">🚗</div>
          <h3 class="font-semibold text-lg">Rental Mobil</h3>
          <p class="text-gray-500 text-sm mt-2">Sewa mobil untuk perjalanan Anda</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
          <div class="text-4xl mb-3">🎤</div>
          <h3 class="font-semibold text-lg">Meeting Room</h3>
          <p class="text-gray-500 text-sm mt-2">Ruang rapat kapasitas 50 orang</p>
        </div>
      </div>
    </div>

    <!-- Fasilitas Lainnya -->
    <div>
      <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">⭐ Fasilitas Lainnya</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-start gap-4 hover:shadow-md transition">
          <div class="text-3xl">🛡️</div>
          <div>
            <h3 class="font-semibold text-lg">Keamanan 24 Jam</h3>
            <p class="text-gray-500 text-sm">Petugas keamanan dan CCTV di seluruh area hotel</p>
          </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-start gap-4 hover:shadow-md transition">
          <div class="text-3xl">👨‍👩‍👧‍👦</div>
          <div>
            <h3 class="font-semibold text-lg">Family Friendly</h3>
            <p class="text-gray-500 text-sm">Fasilitas ramah anak dan keluarga</p>
          </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-start gap-4 hover:shadow-md transition">
          <div class="text-3xl">♿</div>
          <div>
            <h3 class="font-semibold text-lg">Akses Kursi Roda</h3>
            <p class="text-gray-500 text-sm">Fasilitas ramah disabilitas</p>
          </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-start gap-4 hover:shadow-md transition">
          <div class="text-3xl">🕐</div>
          <div>
            <h3 class="font-semibold text-lg">Reception 24 Jam</h3>
            <p class="text-gray-500 text-sm">Layanan resepsionis non-stop</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// HAPUS definePageMeta({ layout: false })
// Biarkan kosong, akan otomatis pakai layout default

// HAPUS juga navbar, dropdown, logout, karena sudah di layout default
</script>