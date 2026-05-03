<template>
  <div class="min-h-screen bg-white">
    <!-- Main Content - Tanpa padding atas berlebih -->
    <div class="container mx-auto px-6">
      <!-- Tombol Back - Langsung tanpa margin top -->
      <button @click="router.back()" class="text-purple-600 hover:underline text-sm flex items-center gap-1 mt-0 mb-3">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali
      </button>

      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto"></div>
      </div>

      <div v-else>
        <!-- Detail Kamar -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-4">
            <div class="flex flex-col md:flex-row gap-4">
              <!-- Gambar -->
              <div class="md:w-1/2">
                <img 
                  :src="kamar.foto ? `http://localhost:8000/${kamar.foto}` : 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3'" 
                  class="w-full h-64 object-cover rounded-lg"
                >
              </div>

              <!-- Info Kamar -->
              <div class="md:w-1/2">
                <h2 class="text-xl font-bold text-gray-800">{{ kamar.nama_tipe }}</h2>
                <p class="text-gray-500 text-sm mt-1">{{ kamar.deskripsi }}</p>

                <div class="mt-3 flex flex-wrap gap-3">
                  <div class="bg-gray-50 rounded-lg px-3 py-1.5">
                    <span class="text-xs text-gray-500">Harga per malam</span>
                    <p class="font-bold text-purple-600">Rp {{ formatRupiah(kamar.harga) }}</p>
                  </div>
                  <div class="bg-gray-50 rounded-lg px-3 py-1.5">
                    <span class="text-xs text-gray-500">Kapasitas</span>
                    <p class="font-semibold">{{ kamar.kapasitas || 2 }} orang</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Fasilitas Kamar -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-3">
          <div class="bg-gray-50 px-4 py-2 border-b">
            <h3 class="font-semibold text-gray-800 text-sm">✨ Fasilitas Kamar</h3>
          </div>
          <div class="p-3">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
              <div v-for="fasilitas in fasilitasList" :key="fasilitas.nama" class="flex items-center gap-2">
                <span class="text-lg">{{ fasilitas.icon }}</span>
                <div>
                  <p class="font-medium text-gray-800 text-xs">{{ fasilitas.nama }}</p>
                  <p class="text-xs text-gray-500">{{ fasilitas.keterangan }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Detail Pemesanan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-3">
          <div class="bg-gray-50 px-4 py-2 border-b">
            <h3 class="font-semibold text-gray-800 text-sm">📋 Detail Pemesanan</h3>
          </div>
          <div class="p-3">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
              <div>
                <p class="text-xs text-gray-500">Check-in</p>
                <p class="font-semibold text-sm">{{ formatTanggal(checkin) || '-' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Check-out</p>
                <p class="font-semibold text-sm">{{ formatTanggal(checkout) || '-' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Jumlah Kamar</p>
                <p class="font-semibold text-sm">{{ jumlahKamar }} kamar</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Jumlah Malam</p>
                <p class="font-semibold text-sm">{{ jumlahMalam }} malam</p>
              </div>
            </div>
            <div class="mt-2 pt-2 border-t flex justify-between items-center">
              <span class="text-gray-600 text-sm">Total Harga</span>
              <span class="font-bold text-lg text-purple-600">Rp {{ formatRupiah(totalHarga) }}</span>
            </div>
          </div>
        </div>

        <button @click="lanjutPesan" class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition font-semibold mt-4 mb-6">
          Lanjutkan Pemesanan
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
const route = useRoute()
const router = useRouter()
const token = useCookie('token')
const user = useState('user')

// State dengan nilai default (tanpa sessionStorage saat SSR)
const checkin = ref('')
const checkout = ref('')
const jumlahKamar = ref(1)

const kamar = ref({})
const loading = ref(true)
const dropdownOpen = ref(false)

// Daftar fasilitas berdasarkan tipe kamar
const fasilitasList = computed(() => {
  const namaTipe = kamar.value.nama_tipe?.toLowerCase() || ''
  
  const dasar = [
    { nama: 'AC', icon: '❄️', keterangan: 'Pendingin ruangan' },
    { nama: 'TV LED 32 inch', icon: '📺', keterangan: 'Channel TV kabel' },
    { nama: 'WiFi Cepat', icon: '📶', keterangan: 'Internet 24 jam' },
    { nama: 'Kamar Mandi Pribadi', icon: '🚿', keterangan: 'Shower + Water Heater' },
    { nama: 'Lemari Pakaian', icon: '🚪', keterangan: 'Hanger tersedia' },
    { nama: 'Handuk', icon: '🧺', keterangan: 'Handuk bersih' }
  ]
  
  const tambahan = []
  
  if (namaTipe.includes('deluxe')) {
    tambahan.push(
      { nama: 'Bathtub', icon: '🛁', keterangan: 'Bak mandi mewah' },
      { nama: 'Balkon', icon: '🌅', keterangan: 'Pemandangan kota' },
      { nama: 'Mini Bar', icon: '🍾', keterangan: 'Minuman ringan' },
      { nama: 'Coffee Maker', icon: '☕', keterangan: 'Mesin kopi' }
    )
  } else if (namaTipe.includes('suite')) {
    tambahan.push(
      { nama: 'Ruang Tamu', icon: '🛋️', keterangan: 'Sofa dan TV' },
      { nama: 'Bathtub', icon: '🛁', keterangan: 'Bak mandi mewah' },
      { nama: 'Balkon', icon: '🌅', keterangan: 'Pemandangan laut' },
      { nama: 'Butler Service', icon: '👨‍💼', keterangan: 'Layanan pribadi' }
    )
  } else if (namaTipe.includes('family')) {
    tambahan.push(
      { nama: 'Extra Bed', icon: '🛏️', keterangan: 'Tempat tidur tambahan' },
      { nama: 'Playground', icon: '🎠', keterangan: 'Area bermain anak' }
    )
  } else {
    tambahan.push(
      { nama: 'Teh & Kopi', icon: '🍵', keterangan: 'Tersedia di kamar' },
      { nama: 'Air Mineral', icon: '💧', keterangan: '2 botol gratis' }
    )
  }
  
  return [...dasar, ...tambahan]
})

const isLoggedIn = computed(() => !!token.value && !!user.value)

const jumlahMalam = computed(() => {
  if (!checkin.value || !checkout.value) return 1
  const cin = new Date(checkin.value)
  const cout = new Date(checkout.value)
  const diff = Math.ceil(Math.abs(cout - cin) / (1000 * 60 * 60 * 24))
  return diff > 0 ? diff : 1
})

const totalHarga = computed(() => {
  const harga = kamar.value.harga || 0
  return harga * jumlahMalam.value * jumlahKamar.value
})

const formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(angka)
const formatTanggal = (date) => date ? new Date(date).toLocaleDateString('id-ID') : '-'

// Fungsi untuk load data dari sessionStorage (hanya di client)
const loadFromSessionStorage = () => {
  if (process.client) {
    const pencarian = useState('pencarianKamar').value || {}
    checkin.value = pencarian.tanggal_checkin || sessionStorage.getItem('temp_checkin') || ''
    checkout.value = pencarian.tanggal_checkout || sessionStorage.getItem('temp_checkout') || ''
    jumlahKamar.value = pencarian.jumlah_kamar || parseInt(sessionStorage.getItem('temp_jumlah_kamar')) || 1
  }
}

const fetchDetailKamar = async () => {
  try {
    const response = await $fetch(`http://localhost:8000/api/tipe-kamar/${route.params.id}`)
    kamar.value = response
  } catch (error) {
    console.error('Error:', error)
    alert('Gagal mengambil detail kamar')
  } finally {
    loading.value = false
  }
}

const lanjutPesan = () => {
  if (!isLoggedIn.value) {
    if (process.client) {
      sessionStorage.setItem('redirectAfterLogin', '/tamu/pemesanan/checkout')
    }
    router.push('/login')
  } else {
    if (user.value?.role === 'tamu') {
      useState('pemesananTemp').value = {
        id_tipe_kamar: kamar.value.id_tipe_kamar,
        nama_tipe: kamar.value.nama_tipe,
        harga: kamar.value.harga,
        tanggal_checkin: checkin.value,
        tanggal_checkout: checkout.value,
        jumlah_kamar: jumlahKamar.value,
        total_harga: totalHarga.value,
        jumlah_malam: jumlahMalam.value
      }
      router.push('/tamu/pemesanan/checkout')
    } else {
      alert(`Anda login sebagai ${user.value?.role}. Silakan logout terlebih dahulu, lalu login dengan akun tamu untuk memesan kamar.`)
      router.push('/login')
    }
  }
}

const logout = () => {
  useCookie('token').value = null
  useCookie('user').value = null
  useState('user').value = null
  router.push('/')
}

const handleClickOutside = (event) => {
  if (dropdownOpen.value && !event.target.closest('.relative')) {
    dropdownOpen.value = false
  }
}

onMounted(() => {
  // Load data dari sessionStorage hanya di client
  loadFromSessionStorage()
  fetchDetailKamar()
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>