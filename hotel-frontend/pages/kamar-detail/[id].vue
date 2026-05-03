<template>
  <div class="min-h-screen bg-white">
    <!-- Navbar Public -->
    <nav class="fixed top-0 left-0 right-0 bg-white/90 backdrop-blur-md shadow-sm z-50">
      <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <NuxtLink to="/" class="flex items-center gap-2">
          <div class="w-10 h-10 bg-gradient-to-r from-purple-600 to-blue-500 rounded-xl flex items-center justify-center">
            <span class="text-white font-bold text-xl">H</span>
          </div>
          <span class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-blue-500 bg-clip-text text-transparent">Alfin Hotel</span>
        </NuxtLink>

        <div class="hidden md:flex items-center gap-8">
          <NuxtLink to="/" class="text-gray-600 hover:text-purple-600 transition">Home</NuxtLink>
          <NuxtLink to="/kamar" class="text-gray-600 hover:text-purple-600 transition">Kamar</NuxtLink>
          <NuxtLink to="/tamu/fasilitas" class="text-gray-600 hover:text-purple-600 transition">Fasilitas</NuxtLink>
          <NuxtLink to="/kontak" class="text-gray-600 hover:text-purple-600 transition">Kontak</NuxtLink>
        </div>

        <div class="flex items-center gap-3">
          <NuxtLink to="/cek-pesanan" class="text-gray-500 hover:text-purple-600 transition text-sm">🔍 Cek Pesanan</NuxtLink>
          <NuxtLink to="/login" class="px-4 py-2 text-purple-600 border border-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition">Login</NuxtLink>
        </div>
      </div>
    </nav>

    <!-- Konten utama - tanpa padding top karena sudah ditangani layout -->
    <main class="container mx-auto px-6 pb-12">
      <!-- Tombol Back Modern -->
      <div class="mb-6 pt-4">
        <button 
          @click="router.back()" 
          class="group flex items-center gap-2 text-purple-600 hover:text-purple-700 transition-all duration-300"
        >
          <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
          </svg>
          <span class="font-medium">Kembali ke Daftar Kamar</span>
        </button>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto"></div>
      </div>

      <!-- Detail Kamar -->
      <div v-else>
        <!-- Header Kamar -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
          <div class="grid md:grid-cols-2 gap-8 p-6">
            <!-- Gambar Kamar -->
            <div class="relative">
              <img :src="kamar.foto ? `http://localhost:8000/${kamar.foto}` : 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3'" class="w-full rounded-lg shadow-md">
              <div class="absolute top-4 right-4 bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                Populer
              </div>
            </div>

            <!-- Info Utama -->
            <div>
              <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ kamar.nama_tipe }}</h1>
              <div class="flex items-center gap-2 mb-4">
                <div class="flex text-yellow-400">
                  <span>★★★★★</span>
                </div>
                <span class="text-gray-500 text-sm">(120 ulasan)</span>
              </div>
              <p class="text-gray-600 mb-6">{{ kamar.deskripsi }}</p>

              <!-- Harga -->
              <div class="bg-purple-50 rounded-lg p-4 mb-6">
                <div class="flex justify-between items-center">
                  <div>
                    <p class="text-gray-500 text-sm">Harga per malam</p>
                    <p class="text-3xl font-bold text-purple-600">Rp {{ formatRupiah(kamar.harga) }}</p>
                  </div>
                  <div class="text-right">
                    <p class="text-gray-500 text-sm">Sudah termasuk</p>
                    <p class="text-sm font-semibold">✅ Pajak & Layanan</p>
                  </div>
                </div>
              </div>

              <button @click="pesanSekarang" class="w-full bg-purple-600 text-white py-3 rounded-lg hover:bg-purple-700 transition font-semibold text-lg">
                ✨ Pesan Sekarang
              </button>
              <p class="text-center text-gray-400 text-xs mt-3">Tanpa biaya tambahan • Pembayaran aman</p>
            </div>
          </div>
        </div>

        <!-- Fasilitas Kamar -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
          <div class="bg-gray-50 px-6 py-3 border-b">
            <h3 class="font-semibold text-gray-800 text-lg">✨ Fasilitas Kamar</h3>
          </div>
          <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
              <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="text-2xl">❄️</span>
                <div><p class="font-medium text-gray-800">AC</p><p class="text-xs text-gray-500">Pendingin ruangan</p></div>
              </div>
              <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="text-2xl">📺</span>
                <div><p class="font-medium text-gray-800">TV LED 32 inch</p><p class="text-xs text-gray-500">Channel TV kabel</p></div>
              </div>
              <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="text-2xl">📶</span>
                <div><p class="font-medium text-gray-800">WiFi Cepat</p><p class="text-xs text-gray-500">Internet 24 jam</p></div>
              </div>
              <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="text-2xl">🚿</span>
                <div><p class="font-medium text-gray-800">Kamar Mandi Pribadi</p><p class="text-xs text-gray-500">Shower + Water Heater</p></div>
              </div>
              <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="text-2xl">🚪</span>
                <div><p class="font-medium text-gray-800">Lemari Pakaian</p><p class="text-xs text-gray-500">Hanger tersedia</p></div>
              </div>
              <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <span class="text-2xl">☕</span>
                <div><p class="font-medium text-gray-800">Teh & Kopi</p><p class="text-xs text-gray-500">Tersedia di kamar</p></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Kebijakan Kamar -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
          <div class="bg-gray-50 px-6 py-3 border-b">
            <h3 class="font-semibold text-gray-800 text-lg">📋 Kebijakan Kamar</h3>
          </div>
          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="flex items-start gap-3"><span class="text-xl">🕐</span><div><p class="font-medium">Check-in / Check-out</p><p class="text-sm text-gray-500">Check-in: 14:00 • Check-out: 12:00</p></div></div>
              <div class="flex items-start gap-3"><span class="text-xl">👥</span><div><p class="font-medium">Kapasitas</p><p class="text-sm text-gray-500">Maksimal {{ kamar.kapasitas || 2 }} orang per kamar</p></div></div>
              <div class="flex items-start gap-3"><span class="text-xl">🚭</span><div><p class="font-medium">Merokok</p><p class="text-sm text-gray-500">Dilarang merokok di dalam kamar</p></div></div>
              <div class="flex items-start gap-3"><span class="text-xl">🐕</span><div><p class="font-medium">Hewan Peliharaan</p><p class="text-sm text-gray-500">Hewan peliharaan tidak diizinkan</p></div></div>
            </div>
          </div>
        </div>

        <!-- Peta Lokasi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="bg-gray-50 px-6 py-3 border-b"><h3 class="font-semibold text-gray-800 text-lg">📍 Lokasi Hotel</h3></div>
          <div class="p-6">
            <div class="bg-gray-100 rounded-lg p-4 h-64 mb-4">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.52125798569!2d106.819561!3d-6.194741!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f91c6cc5ab9d%3A0x601b8c6f5c9c5c8d!2sJakarta!5e0!3m2!1sen!2sid!4v1699999999999!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <div class="flex items-center gap-3"><span class="text-xl">📍</span><div><p class="font-medium">Jl. Hotel Bintang No. 123, Jakarta</p><p class="text-sm text-gray-500">Dekat pusat kota, mudah dijangkau</p></div></div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
const route = useRoute()
const router = useRouter()

const kamar = ref({})
const loading = ref(true)

const formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(angka)

const fetchDetailKamar = async () => {
  try {
    const response = await $fetch(`http://localhost:8000/api/tipe-kamar/${route.params.id}`)
    kamar.value = response
  } catch (error) {
    console.error('Error:', error)
  } finally {
    loading.value = false
  }
}

const pesanSekarang = () => {
  sessionStorage.setItem('redirectAfterLogin', `/tamu/pemesanan/checkout?id_kamar=${route.params.id}`)
  router.push('/login')
}

fetchDetailKamar()
</script>