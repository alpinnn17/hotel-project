  <template>
    <div>
      <!-- Hero Section -->
      <section class="min-h-screen bg-gradient-to-r from-purple-600 to-blue-500 flex items-center">
        <div class="container mx-auto px-6 py-20">
          <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="text-white">
              <h1 class="text-5xl md:text-6xl font-bold mb-6">Selamat Datang, {{ user?.nama_user }}! 👋</h1>
              <p class="text-lg mb-8 text-purple-100">Nikmati pengalaman menginap yang nyaman dengan harga terbaik. Pesan sekarang dan dapatkan promo menarik!</p>
              <div class="flex gap-4">
                <NuxtLink to="/tamu/cari-kamar" class="px-8 py-3 bg-white text-purple-600 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                  Lihat Kamar
                </NuxtLink>
              </div>
            </div>
            <div class="hidden md:block">
              <img 
                src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3" 
                alt="Hotel" 
                class="rounded-2xl shadow-2xl"
              >
            </div>
          </div>
        </div>
      </section>

      <!-- About Section -->
      <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
          <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Tentang Hotel Kami</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Hotel bintang 5 dengan pelayanan terbaik dan fasilitas lengkap untuk kenyamanan Anda</p>
          </div>
          <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition text-center">
              <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4"><span class="text-2xl">🏆</span></div>
              <h3 class="font-bold text-lg mb-2">Berpengalaman</h3>
              <p class="text-gray-500 text-sm">Lebih dari 10 tahun melayani tamu dengan profesional</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition text-center">
              <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4"><span class="text-2xl">⭐</span></div>
              <h3 class="font-bold text-lg mb-2">Rating Terbaik</h3>
              <p class="text-gray-500 text-sm">Mendapatkan rating 4.8 dari ribuan tamu yang puas</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition text-center">
              <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4"><span class="text-2xl">🔒</span></div>
              <h3 class="font-bold text-lg mb-2">Aman & Terpercaya</h3>
              <p class="text-gray-500 text-sm">Sistem pemesanan aman dan data terjamin kerahasiaannya</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Rooms Section -->
      <section class="py-20">
        <div class="container mx-auto px-6">
          <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Tipe Kamar</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Pilih kamar yang sesuai dengan kebutuhan Anda</p>
          </div>

          <div v-if="loading" class="text-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto"></div>
          </div>

          <div v-else class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div v-for="kamar in kamarList" :key="kamar.id_tipe_kamar" class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition group">
              <div class="relative overflow-hidden h-56">
                <img 
                  :src="kamar.foto ? `http://localhost:8000/${kamar.foto}` : 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3'" 
                  class="w-full h-full object-cover group-hover:scale-105 transition"
                >
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-purple-600">
                  Mulai Rp {{ formatRupiah(kamar.harga) }}
                </div>
              </div>
              <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ kamar.nama_tipe }}</h3>
                <p class="text-gray-500 text-sm mb-4">{{ kamar.deskripsi }}</p>
                <div class="flex items-center gap-4 mb-4 text-sm text-gray-500">
                  <span>🛏️ {{ kamar.kapasitas || 2 }} orang</span>
                  <span>📏 28 m²</span>
                </div>
                <div class="flex gap-3">
                  <NuxtLink :to="`/tamu/detail-kamar/${kamar.id_tipe_kamar}`" class="flex-1 text-center px-4 py-2 border border-purple-600 text-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition">
                    Detail
                  </NuxtLink>
                  <button @click="pesanSekarang(kamar.id_tipe_kamar)" class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    Pesan
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Facilities Section -->
      <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
          <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Fasilitas Hotel</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Nikmati berbagai fasilitas terbaik yang kami sediakan</p>
          </div>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-xl text-center hover:shadow-md transition"><div class="text-4xl mb-3">🏊</div><h3 class="font-semibold">Kolam Renang</h3></div>
            <div class="bg-white p-6 rounded-xl text-center hover:shadow-md transition"><div class="text-4xl mb-3">💪</div><h3 class="font-semibold">Fitness Center</h3></div>
            <div class="bg-white p-6 rounded-xl text-center hover:shadow-md transition"><div class="text-4xl mb-3">🍽️</div><h3 class="font-semibold">Restoran</h3></div>
            <div class="bg-white p-6 rounded-xl text-center hover:shadow-md transition"><div class="text-4xl mb-3">🅿️</div><h3 class="font-semibold">Parkir Gratis</h3></div>
            <div class="bg-white p-6 rounded-xl text-center hover:shadow-md transition"><div class="text-4xl mb-3">📶</div><h3 class="font-semibold">WiFi Gratis</h3></div>
            <div class="bg-white p-6 rounded-xl text-center hover:shadow-md transition"><div class="text-4xl mb-3">🧺</div><h3 class="font-semibold">Laundry</h3></div>
            <div class="bg-white p-6 rounded-xl text-center hover:shadow-md transition"><div class="text-4xl mb-3">🚗</div><h3 class="font-semibold">Rental Mobil</h3></div>
            <div class="bg-white p-6 rounded-xl text-center hover:shadow-md transition"><div class="text-4xl mb-3">🎤</div><h3 class="font-semibold">Meeting Room</h3></div>
          </div>
        </div>
      </section>

      <!-- Contact Section -->
      <section class="py-20">
        <div class="container mx-auto px-6">
          <div class="grid md:grid-cols-2 gap-12">
            <div>
              <h2 class="text-3xl font-bold text-gray-800 mb-4">Hubungi Kami</h2>
              <p class="text-gray-500 mb-8">Ada pertanyaan? Silakan hubungi tim kami</p>
              <div class="space-y-4">
                <div class="flex items-center gap-3"><span class="text-2xl">📍</span><span>Jl. Hotel Bintang No. 123, Jakarta</span></div>
                <div class="flex items-center gap-3"><span class="text-2xl">📞</span><span>+62 812 3456 7890</span></div>
                <div class="flex items-center gap-3"><span class="text-2xl">✉️</span><span>info@alfinhotel.com</span></div>
              </div>
            </div>
            <div>
              <div class="bg-gray-100 rounded-xl p-4 h-64">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.52125798569!2d106.819561!3d-6.194741!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f91c6cc5ab9d%3A0x601b8c6f5c9c5c8d!2sJakarta!5e0!3m2!1sen!2sid!4v1699999999999!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Footer -->
      <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
          <div class="grid md:grid-cols-4 gap-8">
            <div><div class="flex items-center gap-2 mb-4"><div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center"><span class="text-white font-bold">H</span></div><span class="text-xl font-bold">Alfin Hotel</span></div><p class="text-gray-400 text-sm">Hotel terbaik dengan pelayanan prima untuk kenyamanan Anda.</p></div>
            <div><h4 class="font-semibold mb-4">Menu</h4><ul class="space-y-2 text-gray-400 text-sm"><li><a href="#home" class="hover:text-white transition">Home</a></li><li><a href="#about" class="hover:text-white transition">Tentang</a></li><li><a href="#rooms" class="hover:text-white transition">Kamar</a></li><li><a href="#facilities" class="hover:text-white transition">Fasilitas</a></li></ul></div>
            <div><h4 class="font-semibold mb-4">Bantuan</h4><ul class="space-y-2 text-gray-400 text-sm"><li><NuxtLink to="/cek-pesanan" class="hover:text-white transition">Cek Pesanan</NuxtLink></li><li><NuxtLink to="/login" class="hover:text-white transition">Login</NuxtLink></li></ul></div>
            <div><h4 class="font-semibold mb-4">Sosial Media</h4><div class="flex gap-4"><span class="text-2xl cursor-pointer hover:text-purple-400 transition">📘</span><span class="text-2xl cursor-pointer hover:text-purple-400 transition">📷</span><span class="text-2xl cursor-pointer hover:text-purple-400 transition">🐦</span></div></div>
          </div>
          <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-500 text-sm">&copy; 2024 Alfin Hotel. All rights reserved.</div>
        </div>
      </footer>
    </div>
  </template>

  <script setup>
  const router = useRouter()
  const token = useCookie('token')
  const user = useState('user')

  const kamarList = ref([])
  const loading = ref(true)

  const formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(angka)

  const fetchKamar = async () => {
    try {
      const response = await $fetch('http://localhost:8000/api/tipe-kamar')
      kamarList.value = response
    } catch (error) {
      console.error('Error:', error)
    } finally {
      loading.value = false
    }
  }

  const pesanSekarang = (id) => {
    router.push(`/tamu/detail-kamar/${id}`)
  }

  onMounted(() => {
    fetchKamar()
  })
  </script>