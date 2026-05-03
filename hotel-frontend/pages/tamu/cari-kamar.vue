<template>
  <div class="min-h-screen bg-gradient-to-br from-purple-50 via-white to-blue-50">
    <main class="container mx-auto px-6 pt-0 pb-12">
      <!-- Hero Section - Langsung di bawah navbar -->
      <div class="text-center mb-6">
        <div class="inline-flex items-center gap-2 bg-purple-100 px-4 py-2 rounded-full mb-3">
          <span class="text-purple-600 text-sm">🏨</span>
          <span class="text-purple-600 text-sm font-medium">Cari & Pesan Kamar</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Temukan Kamar Impian Anda</h1>
        <p class="text-gray-500">Pilih tanggal dan jumlah kamar untuk melihat ketersediaan</p>
      </div>

      <!-- Form Pencarian -->
      <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/50 p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              📅 Tanggal Check-in
            </label>
            <input 
              type="date" 
              v-model="form.tanggal_checkin" 
              :min="minDate"
              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition bg-white"
              @change="validateDates"
            >
            <p v-if="errorCheckin" class="text-red-500 text-xs mt-1 flex items-center gap-1">
              <span>⚠️</span> {{ errorCheckin }}
            </p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              📅 Tanggal Check-out
            </label>
            <input 
              type="date" 
              v-model="form.tanggal_checkout" 
              :min="minCheckoutDate"
              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition bg-white"
              @change="validateDates"
            >
            <p v-if="errorCheckout" class="text-red-500 text-xs mt-1 flex items-center gap-1">
              <span>⚠️</span> {{ errorCheckout }}
            </p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              🛏️ Jumlah Kamar
            </label>
            <div class="flex items-center gap-2">
              <button 
                @click="form.jumlah_kamar = Math.max(1, form.jumlah_kamar - 1)"
                class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 transition text-gray-600 font-bold"
              >-</button>
              <input 
                type="number" 
                v-model="form.jumlah_kamar" 
                min="1" 
                class="w-full text-center px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition bg-white"
              >
              <button 
                @click="form.jumlah_kamar = form.jumlah_kamar + 1"
                class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 transition text-gray-600 font-bold"
              >+</button>
            </div>
          </div>
        </div>
        
        <button 
          @click="cariKamar" 
          :disabled="!isFormValid" 
          class="mt-6 w-full bg-gradient-to-r from-purple-600 to-blue-500 text-white px-6 py-3 rounded-xl hover:from-purple-700 hover:to-blue-600 transition disabled:opacity-50 disabled:cursor-not-allowed font-semibold shadow-lg"
        >
          🔍 Cari Kamar Sekarang
        </button>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-12">
        <div class="inline-block">
          <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto"></div>
          <p class="text-gray-500 mt-3">Sedang mencari kamar...</p>
        </div>
      </div>

      <!-- Hasil Pencarian -->
      <div v-else-if="kamarTersedia.length > 0">
        <div class="flex justify-between items-center mb-6">
          <div>
            <h2 class="text-xl font-bold text-gray-800">✨ Kamar Tersedia</h2>
            <p class="text-gray-500 text-sm">Ditemukan {{ kamarTersedia.length }} kamar untuk tanggal pilihan Anda</p>
          </div>
          <div class="bg-green-100 px-3 py-1 rounded-full">
            <span class="text-green-600 text-sm">✅ Tersedia</span>
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div 
            v-for="kamar in kamarTersedia" 
            :key="kamar.id_tipe_kamar" 
            class="group bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1"
          >
            <div class="relative overflow-hidden h-52">
              <img 
                :src="kamar.foto ? `http://localhost:8000/${kamar.foto}` : 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3'" 
                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
              >
              <div class="absolute top-3 right-3 bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                Tersedia {{ kamar.stok }} kamar
              </div>
            </div>
            
            <div class="p-5">
              <h3 class="font-bold text-xl text-gray-800">{{ kamar.nama_tipe }}</h3>
              <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ kamar.deskripsi }}</p>
              
              <div class="mt-4 flex items-center justify-between">
                <div>
                  <span class="text-xs text-gray-400">Harga per malam</span>
                  <p class="text-purple-600 font-bold text-xl">Rp {{ formatRupiah(kamar.harga) }}</p>
                </div>
                <div class="flex items-center gap-1 text-yellow-500">
                  <span>⭐</span>
                  <span>4.8</span>
                  <span class="text-gray-400 text-xs">(120 review)</span>
                </div>
              </div>
              
              <button 
                @click="pilihKamar(kamar)" 
                class="mt-5 w-full bg-gradient-to-r from-purple-600 to-blue-500 text-white py-2.5 rounded-xl hover:from-purple-700 hover:to-blue-600 transition font-semibold"
              >
                Pilih Kamar →
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else-if="sudahDicari && kamarTersedia.length === 0" class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg p-12 text-center">
        <div class="text-7xl mb-4">🏝️</div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">Maaf, kamar tidak tersedia</h3>
        <p class="text-gray-500">Tidak ada kamar yang tersedia untuk tanggal yang Anda pilih</p>
        <button @click="resetPencarian" class="mt-6 text-purple-600 hover:text-purple-700 font-medium inline-flex items-center gap-1">
          Coba tanggal lain →
        </button>
      </div>
    </main>
  </div>
</template>

<script setup>
const router = useRouter()

// Validasi tanggal - tidak boleh kurang dari hari ini
const today = new Date()
const minDate = today.toISOString().split('T')[0]

const form = reactive({
  tanggal_checkin: '',
  tanggal_checkout: '',
  jumlah_kamar: 1
})

const errorCheckin = ref('')
const errorCheckout = ref('')
const kamarTersedia = ref([])
const loading = ref(false)
const sudahDicari = ref(false)

const minCheckoutDate = computed(() => {
  if (!form.tanggal_checkin) return minDate
  return form.tanggal_checkin
})

const isFormValid = computed(() => {
  return form.tanggal_checkin && form.tanggal_checkout && !errorCheckin.value && !errorCheckout.value
})

const validateDates = () => {
  errorCheckin.value = ''
  errorCheckout.value = ''

  if (form.tanggal_checkin && form.tanggal_checkin < minDate) {
    errorCheckin.value = 'Tanggal check-in tidak boleh kurang dari hari ini'
  }

  if (form.tanggal_checkin && form.tanggal_checkout && form.tanggal_checkout <= form.tanggal_checkin) {
    errorCheckout.value = 'Tanggal check-out harus setelah tanggal check-in'
  }
}

const formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(angka)

const cariKamar = async () => {
  if (!isFormValid.value) return

  loading.value = true
  sudahDicari.value = true
  try {
    const response = await $fetch('http://localhost:8000/api/tipe-kamar')
    
    // Langsung pake response, jangan diubah-ubah
    kamarTersedia.value = response.filter(kamar => kamar.stok > 0)
    
  } catch (error) {
    console.error('Error:', error)
    alert('Gagal mencari kamar')
  } finally {
    loading.value = false
  }
}

const pilihKamar = (kamar) => {
  useState('pencarianKamar').value = {
    tipe_kamar: kamar,
    tanggal_checkin: form.tanggal_checkin,
    tanggal_checkout: form.tanggal_checkout,
    jumlah_kamar: form.jumlah_kamar
  }
  sessionStorage.setItem('temp_checkin', form.tanggal_checkin)
  sessionStorage.setItem('temp_checkout', form.tanggal_checkout)
  sessionStorage.setItem('temp_jumlah_kamar', form.jumlah_kamar)
  router.push(`/tamu/detail-kamar/${kamar.id_tipe_kamar}`)
}

const resetPencarian = () => {
  form.tanggal_checkin = ''
  form.tanggal_checkout = ''
  form.jumlah_kamar = 1
  kamarTersedia.value = []
  sudahDicari.value = false
  errorCheckin.value = ''
  errorCheckout.value = ''
}
</script>