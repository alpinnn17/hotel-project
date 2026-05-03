<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4">
    <div class="container mx-auto max-w-6xl">
      <!-- Header -->
      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Checkout Pemesanan</h1>
        <p class="text-gray-500">Lengkapi data pembayaran untuk menyelesaikan pemesanan</p>
      </div>

      <div class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
          <!-- Data Pemesan - SEMUA READONLY -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center gap-2 mb-4">
              <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
              </div>
              <h2 class="font-bold text-lg text-gray-800">Data Pemesan</h2>
            </div>
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                  </div>
                  <input 
                    v-model="form.nama_pemesan" 
                    type="text" 
                    class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed" 
                    readonly
                    disabled
                  >
                </div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                  <input 
                    v-model="form.email" 
                    type="email" 
                    class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed" 
                    readonly
                    disabled
                  >
                </div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No Telepon</label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                  </div>
                  <input 
                    v-model="form.no_telepon" 
                    type="tel" 
                    class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed" 
                    readonly
                    disabled
                  >
                </div>
              </div>
            </div>
          </div>

          <!-- Detail Pemesanan -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center gap-2 mb-4">
              <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
              </div>
              <h2 class="font-bold text-lg text-gray-800">Detail Pemesanan</h2>
            </div>
            <div class="space-y-3">
              <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-600">Tipe Kamar</span>
                <span class="font-medium text-gray-800">{{ pemesanan.nama_tipe }}</span>
              </div>
              <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-600">Jumlah Kamar</span>
                <span class="text-gray-800">{{ pemesanan.jumlah_kamar }} kamar</span>
              </div>
              <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-600">Check-in</span>
                <span class="text-gray-800">{{ formatTanggal(pemesanan.tanggal_checkin) }}</span>
              </div>
              <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-600">Check-out</span>
                <span class="text-gray-800">{{ formatTanggal(pemesanan.tanggal_checkout) }}</span>
              </div>
              <div class="flex justify-between py-2">
                <span class="text-gray-600">Jumlah Malam</span>
                <span class="text-gray-800">{{ pemesanan.jumlah_malam }} malam</span>
              </div>
            </div>
          </div>

          <!-- Metode Pembayaran -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center gap-2 mb-4">
              <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <h2 class="font-bold text-lg text-gray-800">Metode Pembayaran</h2>
            </div>
            
            <!-- Peringatan jika total > 500rb -->
            <div v-if="pemesanan.total_harga > 500000" class="bg-yellow-50 p-4 rounded-lg mb-4 border border-yellow-200">
              <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <p class="text-yellow-800 text-sm">Total pemesanan di atas Rp 500.000, Anda wajib membayar via transfer bank (QRIS).</p>
              </div>
            </div>
            
            <div class="space-y-3">
              <!-- Transfer Bank - SELALU TERSEDIA -->
              <label 
                class="flex items-start gap-3 p-4 border rounded-xl cursor-pointer transition-all duration-200"
                :class="{'border-purple-600 bg-purple-50 shadow-sm': form.metode_pembayaran === 'transfer'}"
              >
                <input type="radio" v-model="form.metode_pembayaran" value="transfer" class="mt-1 w-4 h-4 text-purple-600">
                <div class="flex-1">
                  <div class="font-medium text-gray-800">Transfer Bank (QRIS)</div>
                  <div class="text-sm text-gray-500">Scan QRIS atau transfer ke rekening yang tersedia</div>
                </div>
                <div class="w-8 h-8">
                  <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                  </svg>
                </div>
              </label>
              
              <!-- Tunai - HANYA UNTUK TOTAL <= 500rb -->
              <label 
                v-if="pemesanan.total_harga <= 500000"
                class="flex items-start gap-3 p-4 border rounded-xl cursor-pointer transition-all duration-200"
                :class="{'border-purple-600 bg-purple-50 shadow-sm': form.metode_pembayaran === 'tunai'}"
              >
                <input type="radio" v-model="form.metode_pembayaran" value="tunai" class="mt-1 w-4 h-4 text-purple-600">
                <div class="flex-1">
                  <div class="font-medium text-gray-800">Bayar di Tempat (Tunai)</div>
                  <div class="text-sm text-gray-500">Bayar saat check-in di hotel</div>
                </div>
                <div class="w-8 h-8">
                  <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                  </svg>
                </div>
              </label>
            </div>

            <!-- QRIS untuk Transfer Bank -->
            <div v-if="form.metode_pembayaran === 'transfer'" class="mt-6 p-5 bg-gray-50 rounded-xl border border-gray-200">
              <div class="text-center mb-4">
                <div class="font-semibold text-gray-800 text-base mb-1">Scan QRIS untuk membayar</div>
                <p class="text-sm text-gray-500">Total pembayaran: <span class="font-bold text-purple-600">Rp {{ formatRupiah(pemesanan.total_harga) }}</span></p>
              </div>
              
              <!-- QRIS Image -->
              <div class="flex justify-center mb-4">
                <img 
                  src="/images/qris.jpeg" 
                  alt="QRIS Pembayaran"
                  class="w-56 h-56 object-contain border-2 border-gray-200 rounded-xl p-3 bg-white shadow-sm"
                  @error="e => e.target.src = 'https://via.placeholder.com/200?text=QRIS'"
                >
              </div>
              
              <div class="bg-white rounded-lg p-4 mb-4">
                <p class="text-xs text-gray-500 mb-2 text-center">Atau transfer ke rekening berikut:</p>
                <div class="space-y-2 text-sm">
                  <div class="flex justify-between items-center py-1 border-b border-gray-100">
                    <span class="text-gray-600">Bank/E-Wallet</span>
                    <span class="font-medium text-gray-800">Gopay / Bank BCA</span>
                  </div>
                  <div class="flex justify-between items-center py-1 border-b border-gray-100">
                    <span class="text-gray-600">No. Rekening</span>
                    <span class="font-medium text-gray-800">0831-7395-8652</span>
                  </div>
                  <div class="flex justify-between items-center py-1">
                    <span class="text-gray-600">Atas Nama</span>
                    <span class="font-medium text-gray-800">Alfin Maulana</span>
                  </div>
                </div>
              </div>
              
              <!-- Upload Bukti Transfer - WAJIB -->
              <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Upload Bukti Transfer 
                  <span class="text-red-500">*</span>
                  <span class="text-xs text-gray-400 ml-1">(Wajib diisi)</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-purple-400 transition cursor-pointer" @click="$refs.fileInput.click()">
                  <input 
                    type="file" 
                    ref="fileInput"
                    @change="onFileChange" 
                    accept="image/*" 
                    class="hidden"
                  >
                  <div v-if="!buktiPreview" class="py-4">
                    <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-sm text-gray-500">Klik untuk upload bukti transfer</p>
                    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG (Max 2MB)</p>
                  </div>
                  <div v-else class="relative">
                    <img :src="buktiPreview" class="max-h-40 mx-auto rounded-lg shadow-sm">
                    <button 
                      @click.stop="removeBukti"
                      class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                      </svg>
                    </button>
                  </div>
                </div>
                <p v-if="errorBukti" class="text-red-500 text-xs mt-1">{{ errorBukti }}</p>
                <p class="text-xs text-gray-400 mt-2">⚠️ Bukti transfer wajib diupload untuk verifikasi pembayaran</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Ringkasan Pembayaran -->
        <div>
          <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 sticky top-28 shadow-lg border border-purple-200">
            <div class="flex items-center gap-2 mb-4">
              <div class="w-8 h-8 bg-purple-200 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
              </div>
              <h3 class="font-bold text-lg text-gray-800">Ringkasan Pembayaran</h3>
            </div>
            
            <div class="space-y-3">
              <div class="flex justify-between py-2">
                <span class="text-gray-600">Harga per malam</span>
                <span class="text-gray-800 font-medium">Rp {{ formatRupiah(pemesanan.harga) }}</span>
              </div>
              <div class="flex justify-between py-2 border-b border-purple-200">
                <span class="text-gray-600">× {{ pemesanan.jumlah_malam }} malam</span>
                <span class="text-gray-800">Rp {{ formatRupiah(pemesanan.harga * pemesanan.jumlah_malam) }}</span>
              </div>
              <div class="flex justify-between py-2">
                <span class="text-gray-600">Jumlah Kamar</span>
                <span class="text-gray-800">× {{ pemesanan.jumlah_kamar }} kamar</span>
              </div>
              <div class="border-t-2 border-purple-200 pt-3 mt-2">
                <div class="flex justify-between items-center">
                  <span class="font-bold text-gray-800 text-lg">Total</span>
                  <span class="font-bold text-purple-700 text-2xl">Rp {{ formatRupiah(pemesanan.total_harga) }}</span>
                </div>
              </div>
            </div>
            
            <button 
              @click="simpanPemesanan" 
              :disabled="loading || !isFormValid" 
              class="mt-6 w-full bg-gradient-to-r from-purple-600 to-purple-700 text-white py-3 rounded-xl hover:from-purple-700 hover:to-purple-800 transition-all duration-200 font-semibold shadow-md disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
            >
              <svg v-if="loading" class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
              </svg>
              <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
              {{ loading ? 'Memproses...' : 'Konfirmasi Pemesanan' }}
            </button>
            
            <p class="text-xs text-gray-500 text-center mt-3">
              * Dengan mengklik tombol, Anda menyetujui ketentuan yang berlaku
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const router = useRouter()
const token = useCookie('token')
const user = useState('user')
const pemesanan = useState('pemesananTemp').value || {}

// Cek apakah user sudah login
if (!token.value || !user.value) {
  alert('Silakan login terlebih dahulu')
  router.push('/login')
}

// Data pemesan dari user yang login (TIDAK BISA DIEDIT)
const form = reactive({
  nama_pemesan: user.value?.nama_user || '',
  email: user.value?.email || '',
  no_telepon: user.value?.no_telepon || '',
  metode_pembayaran: pemesanan.total_harga > 500000 ? 'transfer' : '',
  bukti_transfer: null
})

const buktiPreview = ref('')
const loading = ref(false)
const errorBukti = ref('')

// Validasi form
const isFormValid = computed(() => {
  if (!form.metode_pembayaran) return false
  
  // Jika pilih transfer, WAJIB upload bukti
  if (form.metode_pembayaran === 'transfer') {
    return form.bukti_transfer !== null
  }
  
  return true
})

const formatRupiah = (angka) => {
  if (!angka) return '0'
  return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
}

const formatTanggal = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}

const onFileChange = (e) => {
  const file = e.target.files[0]
  errorBukti.value = ''
  
  if (!file) return
  
  // Validasi tipe file
  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp']
  if (!allowedTypes.includes(file.type)) {
    errorBukti.value = 'Format file harus JPG, JPEG, PNG, atau WEBP'
    return
  }
  
  // Validasi ukuran file (max 2MB)
  if (file.size > 2 * 1024 * 1024) {
    errorBukti.value = 'Ukuran file maksimal 2MB'
    return
  }
  
  form.bukti_transfer = file
  buktiPreview.value = URL.createObjectURL(file)
}

const removeBukti = () => {
  form.bukti_transfer = null
  buktiPreview.value = ''
  errorBukti.value = ''
}

const simpanPemesanan = async () => {
  // Validasi login
  if (!token.value || !user.value) {
    alert('Silakan login terlebih dahulu')
    router.push('/login')
    return
  }

  if (!pemesanan.id_tipe_kamar) {
    alert('Data pemesanan tidak lengkap')
    router.push('/tamu/cari-kamar')
    return
  }

  if (!form.metode_pembayaran) {
    alert('Pilih metode pembayaran terlebih dahulu')
    return
  }

  // VALIDASI WAJIB UPLOAD BUKTI jika pilih transfer
  if (form.metode_pembayaran === 'transfer' && !form.bukti_transfer) {
    alert('⚠️ WAJIB upload bukti transfer! Silakan upload bukti pembayaran Anda.')
    return
  }

  loading.value = true

  try {
    const dataPemesanan = {
      id_user: user.value?.id_user,
      id_tipe_kamar: pemesanan.id_tipe_kamar,
      tgl_check_in: pemesanan.tanggal_checkin,
      tgl_check_out: pemesanan.tanggal_checkout,
      jumlah_kamar: pemesanan.jumlah_kamar,
      jumlah_malam: pemesanan.jumlah_malam,
      total_harga: pemesanan.total_harga,
      metode_pembayaran: form.metode_pembayaran,
      status_pembayaran: form.metode_pembayaran === 'tunai' ? 'pending' : 'menunggu_verifikasi'
    }

    let response
    
    if (form.bukti_transfer) {
      const formData = new FormData()
      Object.keys(dataPemesanan).forEach(key => {
        formData.append(key, dataPemesanan[key])
      })
      formData.append('bukti_transfer', form.bukti_transfer)
      
      response = await $fetch('http://localhost:8000/api/pemesanan', {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${token.value}`
        },
        body: formData
      })
    } else {
      response = await $fetch('http://localhost:8000/api/pemesanan', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token.value}`
        },
        body: dataPemesanan
      })
    }

    if (response && (response.success === true || response.id_pemesanan)) {
      const pesan = form.metode_pembayaran === 'tunai' 
        ? '✅ Pemesanan berhasil! Silakan lakukan pembayaran tunai saat check-in.' 
        : '✅ Pemesanan berhasil! Bukti transfer akan diverifikasi oleh resepsionis.'
      
      alert(pesan)
      router.push(`/tamu/pemesanan/detail/${response.id_pemesanan}`)
    } else {
      alert(response?.message || 'Pemesanan gagal')
    }
    
  } catch (error) {
    console.error('Error:', error)
    if (error.status === 401) {
      alert('Sesi Anda habis. Silakan login kembali.')
      router.push('/login')
    } else {
      alert('Gagal melakukan pemesanan. Silakan coba lagi.')
    }
  } finally {
    loading.value = false
  }
}

// Redirect jika tidak ada data pemesanan
if (!pemesanan.id_tipe_kamar) {
  router.push('/tamu/cari-kamar')
}
</script>

<style scoped>
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
.animate-spin {
  animation: spin 1s linear infinite;
}
</style>