<template>
  <div class="min-h-screen bg-white">
    <main class="container mx-auto px-6 pb-12">
      <h1 class="text-2xl font-bold text-gray-800 mb-2">Daftar Kamar</h1>
      <p class="text-gray-500 mb-6">Lihat berbagai tipe kamar yang tersedia di hotel kami</p>

      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto"></div>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="kamar in kamarList" :key="kamar.id_tipe_kamar" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
          <img :src="kamar.foto ? `http://localhost:8000/${kamar.foto}` : 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3'" class="w-full h-48 object-cover">
          <div class="p-4">
            <h3 class="font-bold text-lg">{{ kamar.nama_tipe_kamar }}</h3>
            <p class="text-gray-500 text-sm mt-1">{{ kamar.deskripsi }}</p>
            <div class="mt-3 flex justify-between items-center">
              <span class="text-purple-600 font-bold">Rp {{ formatRupiah(kamar.harga) }} / malam</span>
              <span class="text-sm text-gray-500">Tersedia: {{ kamar.stok || 0 }} kamar</span>
            </div>
            <div class="flex gap-3 mt-4">
              <NuxtLink :to="`/kamar-detail/${kamar.id_tipe_kamar}`" class="flex-1 text-center px-4 py-2 border border-purple-600 text-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition">
                Detail
              </NuxtLink>
              <button 
                @click="pesanSekarang(kamar.id_tipe_kamar)" 
                :disabled="kamar.stok === 0"
                :class="[
                  'flex-1 px-4 py-2 rounded-lg transition',
                  kamar.stok > 0 
                    ? 'bg-purple-600 text-white hover:bg-purple-700' 
                    : 'bg-gray-300 text-gray-500 cursor-not-allowed'
                ]"
              >
                {{ kamar.stok > 0 ? 'Pesan' : 'Habis' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </main>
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
    // Langsung gunakan response, stok sudah dari database
    kamarList.value = response
  } catch (error) {
    console.error('Error:', error)
  } finally {
    loading.value = false
  }
}

const pesanSekarang = (id) => {
  if (!token.value || !user.value) {
    sessionStorage.setItem('redirectAfterLogin', `/tamu/pemesanan/checkout?id_kamar=${id}`)
    router.push('/login')
  } else if (user.value?.role === 'tamu') {
    router.push(`/tamu/pemesanan/checkout?id_kamar=${id}`)
  } else {
    alert('Silakan login dengan akun tamu untuk memesan kamar')
  }
}

fetchKamar()
</script>