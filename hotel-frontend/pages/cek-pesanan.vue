<template>
  <div class="min-h-screen bg-white">
    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center min-h-screen">
      <div class="text-center">
        <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-purple-600 mx-auto"></div>
        <p class="text-gray-500 mt-3">Mencari pesanan...</p>
      </div>
    </div>

    <!-- Modal Invoice / Struk Kecil -->
    <div v-else-if="pesanan" class="py-6 px-4">
      <div class="w-full max-w-sm mx-auto" id="struk-pesanan">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
          <!-- Header -->
          <div class="bg-gradient-to-r from-purple-600 to-blue-600 px-4 py-3 text-center">
            <div class="flex justify-center mb-1">
              <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                <span class="text-xl">🏨</span>
              </div>
            </div>
            <h1 class="text-white font-bold text-base">HOTEL BOOKING</h1>
            <p class="text-white/80 text-[10px]">Bukti Pemesanan Kamar</p>
            <p class="text-white/60 text-[9px] mt-0.5">Dicetak: {{ formatTanggal(new Date()) }}</p>
          </div>

          <div class="p-3 space-y-2">
            <!-- Nomor Pesanan -->
            <div class="text-center border-b border-gray-100 pb-2">
              <p class="text-gray-400 text-[10px]">Nomor Pemesanan</p>
              <p class="text-sm font-mono font-bold text-purple-700">{{ pesanan.nomor_pemesanan }}</p>
              <p class="text-gray-400 text-[9px]">Simpan nomor ini untuk check-in</p>
            </div>

            <!-- Informasi Pemesan -->
            <div class="border border-gray-100 rounded-lg p-2 bg-gray-50">
              <p class="text-gray-500 text-[9px] font-semibold mb-1">📋 PEMESAN</p>
              <div class="space-y-0.5 text-[10px]">
                <div class="flex justify-between">
                  <span class="text-gray-400">Nama</span>
                  <span class="text-gray-700 font-medium">{{ pesanan.nama_pemesanan || '-' }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-400">Email</span>
                  <span class="text-gray-700">{{ pesanan.email_pemesanan || '-' }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-400">Telepon</span>
                  <span class="text-gray-700">{{ pesanan.no_telepon_pemesan || '-' }}</span>
                </div>
              </div>
            </div>

            <!-- Detail Pemesanan -->
            <div class="border border-gray-100 rounded-lg p-2 bg-gray-50">
              <p class="text-gray-500 text-[9px] font-semibold mb-1">🏠 PESANAN</p>
              <div class="space-y-0.5 text-[10px]">
                <div class="flex justify-between">
                  <span class="text-gray-400">Tipe Kamar</span>
                  <span class="text-gray-700">{{ pesanan.tipe_kamar?.nama_tipe || '-' }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-400">Jumlah</span>
                  <span class="text-gray-700">{{ pesanan.jumlah_kamar || 0 }} kamar</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-400">Check-in</span>
                  <span class="text-gray-700">{{ formatTanggal(pesanan.tgl_check_in) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-400">Check-out</span>
                  <span class="text-gray-700">{{ formatTanggal(pesanan.tgl_check_out) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-400">Malam</span>
                  <span class="text-gray-700">{{ pesanan.jumlah_malam || 0 }} malam</span>
                </div>
              </div>
            </div>

            <!-- Pembayaran -->
            <div class="border border-gray-100 rounded-lg p-2 bg-gray-50">
              <p class="text-gray-500 text-[9px] font-semibold mb-1">💰 BAYAR</p>
              <div class="space-y-0.5 text-[10px]">
                <div class="flex justify-between">
                  <span class="text-gray-400">Metode</span>
                  <span class="text-gray-700">{{ pesanan.metode_pembayaran === 'tunai' ? 'Tunai' : 'Transfer' }}</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-gray-400">Status</span>
                  <span :class="getStatusBayarClass(pesanan.status_pembayaran)" class="text-[9px] px-1.5 py-0.5 rounded-full">
                    {{ getStatusBayarText(pesanan.status_pembayaran) }}
                  </span>
                </div>
                <div class="flex justify-between pt-1 border-t border-dashed border-gray-200 mt-1">
                  <span class="text-gray-700 font-bold text-[11px]">TOTAL</span>
                  <span class="text-purple-700 font-bold text-sm">Rp {{ formatRupiah(totalTagihan) }}</span>
                </div>
                <div v-if="pesanan.total_denda > 0" class="text-red-500 text-[9px] text-center pt-1">
                  ⚠️ + Denda Rp {{ formatRupiah(pesanan.total_denda) }}
                </div>
              </div>
            </div>

            <!-- QR CODE -->
            <div class="flex flex-col items-center pt-2 border-t border-gray-100 mt-1">
              <p class="text-gray-400 text-[9px] mb-1">Scan QR Code untuk cek pesanan</p>
              <div class="bg-white p-2 rounded-lg border border-gray-200 inline-block">
                <canvas ref="qrCodeCanvas" class="w-24 h-24"></canvas>
              </div>
              <button 
                @click="downloadQR"
                :disabled="downloadingQR"
                class="mt-2 px-3 py-1 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition text-[10px] flex items-center gap-1"
              >
                <span v-if="downloadingQR" class="inline-block w-3 h-3 border-2 border-gray-600 border-t-transparent rounded-full animate-spin"></span>
                <span v-else>📷</span>
                {{ downloadingQR ? 'Memproses...' : 'Download QR Code' }}
              </button>
            </div>

            <!-- Footer -->
            <div class="text-center pt-2 border-t border-gray-100">
              <p class="text-gray-400 text-[9px]">Terima kasih telah memesan</p>
              <p class="text-gray-300 text-[8px]">Tunjukkan bukti ini saat check-in</p>
            </div>

            <!-- Tombol Kembali -->
            <button 
              @click="resetForm"
              class="w-full mt-2 py-1.5 text-purple-600 border border-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition text-xs"
            >
              ← Cek Pesanan Lain
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Form Cek Pesanan (Jika tidak ada parameter di URL) -->
    <div v-else-if="!loading && !pesanan && !sudahCek" class="py-6 px-4">
      <div class="w-full max-w-sm mx-auto">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
          <div class="bg-gradient-to-r from-purple-600 to-blue-600 px-5 py-4 text-center">
            <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-2">
              <span class="text-2xl">🔍</span>
            </div>
            <h1 class="text-white font-bold text-lg">Cek Pesanan</h1>
            <p class="text-white/80 text-xs">Masukkan nomor pesanan dan email</p>
          </div>
          
          <div class="p-5">
            <div class="mb-4">
              <label class="block text-gray-700 text-sm font-medium mb-1">Nomor Pemesanan</label>
              <input 
                v-model="formNomor" 
                type="text" 
                placeholder="Contoh: BOOK-20260422-9917"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                @keyup.enter="cekPesananManual"
              />
            </div>
            <div class="mb-5">
              <label class="block text-gray-700 text-sm font-medium mb-1">Email</label>
              <input 
                v-model="formEmail" 
                type="email" 
                placeholder="Email saat memesan"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                @keyup.enter="cekPesananManual"
              />
            </div>
            <button 
              @click="cekPesananManual"
              class="w-full py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium"
            >
              Cek Pesanan
            </button>
            <NuxtLink to="/" class="block text-center text-gray-500 text-sm mt-4 hover:text-purple-600 transition">
              ← Kembali ke Beranda
            </NuxtLink>
          </div>
        </div>
      </div>
    </div>

    <!-- Tidak Ditemukan -->
    <div v-else-if="!loading && !pesanan && sudahCek" class="py-6 px-4">
      <div class="w-full max-w-sm mx-auto">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 text-center">
          <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center">
            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <h2 class="text-gray-800 text-lg font-semibold mb-2">Pesanan Tidak Ditemukan</h2>
          <p class="text-gray-500 text-sm">Nomor pemesanan atau email yang Anda masukkan tidak valid.</p>
          <button 
            @click="resetForm"
            class="inline-block mt-4 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition text-sm"
          >
            Coba Lagi
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import QRCode from 'qrcode'

const route = useRoute()
const router = useRouter()
const loading = ref(false)
const sudahCek = ref(false)
const pesanan = ref(null)
const qrCodeCanvas = ref(null)
const formNomor = ref('')
const formEmail = ref('')
const downloadingQR = ref(false)

// Hitung total tagihan (harga + denda)
const totalTagihan = computed(() => {
  if (!pesanan.value) return 0
  const total = (pesanan.value.total_harga || 0) + (pesanan.value.total_denda || 0)
  return total
})

// Format Rupiah
const formatRupiah = (angka) => {
  if (!angka) return '0'
  return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
}

// Format Tanggal
const formatTanggal = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}

// Status Bayar
const getStatusBayarText = (status) => {
  const map = { 'pending': 'Pending', 'menunggu_verifikasi': 'Verifikasi', 'lunas': 'Lunas', 'dibatalkan': 'Dibatalkan' }
  return map[status] || status
}

const getStatusBayarClass = (status) => {
  const classes = {
    'pending': 'bg-yellow-100 text-yellow-700',
    'menunggu_verifikasi': 'bg-blue-100 text-blue-700',
    'lunas': 'bg-green-100 text-green-700',
    'dibatalkan': 'bg-red-100 text-red-700'
  }
  return classes[status] || 'bg-gray-100 text-gray-700'
}

// Generate QR Code
const generateQRCode = async (text) => {
  if (!qrCodeCanvas.value || !text) return
  try {
    await QRCode.toCanvas(qrCodeCanvas.value, text, { width: 96, height: 96, margin: 1 })
  } catch (err) {
    console.error('QR Code error:', err)
  }
}

// Download QR Code
const downloadQR = async () => {
  if (!qrCodeCanvas.value) return
  downloadingQR.value = true
  try {
    const link = document.createElement('a')
    link.download = `QR_${pesanan.value.nomor_pemesanan}.png`
    link.href = qrCodeCanvas.value.toDataURL('image/png')
    link.click()
  } catch (error) {
    console.error('Download QR error:', error)
    alert('Gagal download QR Code')
  } finally {
    downloadingQR.value = false
  }
}

// Reset form
const resetForm = () => {
  sudahCek.value = false
  pesanan.value = null
  formNomor.value = ''
  formEmail.value = ''
  router.push('/cek-pesanan')
}

// Cek pesanan via API
const cekPesananAPI = async (nomor, email) => {
  loading.value = true
  try {
    const response = await $fetch(`http://localhost:8000/api/pemesanan/cek?nomor_pemesanan=${encodeURIComponent(nomor)}&email=${encodeURIComponent(email)}`)
    pesanan.value = response
    await nextTick()
    
    // Generate QR Code setelah pesanan ditemukan
    const qrUrl = `${window.location.origin}/cek-pesanan?nomor=${pesanan.value.nomor_pemesanan}&email=${pesanan.value.email_pemesanan}`
    setTimeout(() => {
      generateQRCode(qrUrl)
    }, 100)
    
  } catch (err) {
    console.error('Error:', err)
    pesanan.value = null
  } finally {
    loading.value = false
    sudahCek.value = true
  }
}

// Cek manual dari form
const cekPesananManual = () => {
  if (!formNomor.value || !formEmail.value) {
    alert('Masukkan nomor pemesanan dan email')
    return
  }
  cekPesananAPI(formNomor.value, formEmail.value)
}

// Cek dari parameter URL saat halaman dimuat
onMounted(() => {
  const nomor = route.query.nomor
  const email = route.query.email
  
  if (nomor && email) {
    cekPesananAPI(nomor, email)
  } else {
    loading.value = false
    sudahCek.value = false
  }
})
</script>

<style scoped>
/* Animasi loading */
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
.animate-spin {
  animation: spin 1s linear infinite;
}
</style>