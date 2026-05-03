<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center p-4">
    <!-- Tombol Aksi (hanya muncul di web, tidak saat print) -->
    <div class="fixed top-4 right-4 flex gap-2 no-print z-50">
      <button 
        @click="router.back()" 
        class="bg-white text-gray-700 px-3 py-2 rounded-xl text-sm hover:bg-gray-100 transition flex items-center gap-2 shadow-md"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali
      </button>
      <button 
        @click="downloadPDF" 
        :disabled="downloadingPDF"
        class="bg-white text-purple-600 px-3 py-2 rounded-xl text-sm hover:bg-purple-50 transition flex items-center gap-2 shadow-md disabled:opacity-50"
      >
        <svg v-if="downloadingPDF" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
        </svg>
        {{ downloadingPDF ? 'Memproses...' : 'Download PDF' }}
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center">
      <div class="relative">
        <div class="w-16 h-16 border-4 border-purple-200 border-t-purple-600 rounded-full animate-spin mx-auto"></div>
      </div>
      <p class="text-gray-500 mt-4 font-medium">Memuat pesanan...</p>
    </div>

    <!-- Struk Modern -->
    <div v-else class="w-full max-w-md mx-auto" id="bukti-pemesanan">
      <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
        <!-- Header dengan Pattern -->
        <div class="relative bg-gradient-to-r from-purple-600 via-purple-500 to-indigo-600 px-6 py-5 text-center overflow-hidden">
          <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mt-16 -mr-16"></div>
          <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full -mb-12 -ml-12"></div>
          
          <div class="relative z-10">
            <div class="flex justify-center mb-2">
              <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center shadow-lg">
                <span class="text-2xl">🏨</span>
              </div>
            </div>
            <h1 class="text-white font-bold text-xl tracking-wide">ALFIN HOTEL</h1>
            <p class="text-white/80 text-xs mt-1">Bukti Pemesanan Kamar</p>
            <div class="mt-2 inline-flex items-center gap-1 px-2 py-0.5 bg-white/10 rounded-full">
              <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
              <span class="text-white/90 text-[10px]">Confirmed</span>
            </div>
          </div>
        </div>

        <div class="p-5 space-y-4">
          <!-- Nomor Pesanan - Card Style -->
          <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl p-3 text-center border border-purple-100">
            <p class="text-purple-500 text-[10px] font-semibold tracking-wide uppercase">Nomor Pemesanan</p>
            <p class="text-lg font-mono font-bold text-purple-700 tracking-wider mt-1">{{ pesanan.nomor_pemesanan }}</p>
            <p class="text-gray-400 text-[9px] mt-1">Simpan nomor ini untuk check-in</p>
          </div>

          <!-- Informasi Pemesan - Modern Card -->
          <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm">
            <div class="bg-gray-50 px-3 py-2 border-b border-gray-100">
              <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="text-gray-700 font-semibold text-xs">INFORMASI PEMESAN</span>
              </div>
            </div>
            <div class="p-3 space-y-2">
              <div class="flex justify-between items-center">
                <span class="text-gray-400 text-xs">Nama Lengkap</span>
                <span class="text-gray-800 font-medium text-sm">{{ pesanan.nama_pemesan || '-' }}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-gray-400 text-xs">Alamat Email</span>
                <span class="text-gray-800 text-sm">{{ pesanan.email || '-' }}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-gray-400 text-xs">Nomor Telepon</span>
                <span class="text-gray-800 text-sm">{{ pesanan.no_telepon || '-' }}</span>
              </div>
            </div>
          </div>

          <!-- Detail Pemesanan - Modern Card -->
          <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm">
            <div class="bg-gray-50 px-3 py-2 border-b border-gray-100">
              <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <span class="text-gray-700 font-semibold text-xs">DETAIL PESANAN</span>
              </div>
            </div>
            <div class="p-3 space-y-2">
              <div class="flex justify-between items-center">
                <span class="text-gray-400 text-xs">Tipe Kamar</span>
                <span class="text-gray-800 font-medium text-sm">{{ pesanan.tipe_kamar?.nama_tipe || '-' }}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-gray-400 text-xs">Jumlah Kamar</span>
                <span class="text-gray-800 text-sm">{{ pesanan.jumlah_kamar }} kamar</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-gray-400 text-xs">Check In</span>
                <div class="text-right">
                  <span class="text-gray-800 text-sm">{{ formatTanggal(pesanan.tanggal_checkin) }}</span>
                  <span class="text-gray-400 text-[9px] block">14:00 WIB</span>
                </div>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-gray-400 text-xs">Check Out</span>
                <div class="text-right">
                  <span class="text-gray-800 text-sm">{{ formatTanggal(pesanan.tanggal_checkout) }}</span>
                  <span class="text-gray-400 text-[9px] block">12:00 WIB</span>
                </div>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-gray-400 text-xs">Lama Menginap</span>
                <span class="text-gray-800 text-sm">{{ pesanan.jumlah_malam }} malam</span>
              </div>
            </div>
          </div>

          <!-- Rincian Pembayaran - Highlight Card -->
          <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl p-3 border border-purple-100">
            <div class="flex items-center gap-2 mb-2">
              <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span class="text-gray-700 font-semibold text-xs">RINCIAN PEMBAYARAN</span>
            </div>
            <div class="space-y-2">
              <div class="flex justify-between items-center">
                <span class="text-gray-500 text-xs">Metode Pembayaran</span>
                <span class="text-gray-700 font-medium text-sm">{{ pesanan.metode_pembayaran === 'tunai' ? '💵 Tunai' : '💳 Transfer Bank' }}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-gray-500 text-xs">Status Pembayaran</span>
                <span :class="getStatusClass(pesanan.status_pembayaran)" class="text-[10px] px-2 py-0.5 rounded-full font-medium">
                  {{ getStatusText(pesanan.status_pembayaran) }}
                </span>
              </div>
              <div class="border-t border-purple-200 my-2"></div>
              <div class="flex justify-between items-center">
                <span class="text-gray-600 text-sm">Harga Kamar</span>
                <span class="text-gray-800 font-semibold">Rp {{ formatRupiah(pesanan.total_harga) }}</span>
              </div>
              <div v-if="pesanan.total_denda > 0" class="flex justify-between items-center">
                <span class="text-red-500 text-sm">Denda Keterlambatan</span>
                <span class="text-red-600 font-semibold">+ Rp {{ formatRupiah(pesanan.total_denda) }}</span>
              </div>
              <div class="pt-2 mt-1 border-t-2 border-purple-200">
                <div class="flex justify-between items-center">
                  <span class="text-gray-800 font-bold text-base">TOTAL BAYAR</span>
                  <span class="text-purple-700 font-bold text-xl">Rp {{ formatRupiah(totalTagihan) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- QR Code Section -->
          <div class="flex flex-col items-center pt-2">
            <ClientOnly>
              <div class="bg-white p-2 rounded-xl shadow-sm border border-gray-100">
                <canvas ref="qrCodeCanvas" class="w-24 h-24"></canvas>
              </div>
              <div class="flex gap-2 mt-2">
                <button 
                  @click="downloadQR" 
                  :disabled="downloadingQR"
                  class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition text-[10px] flex items-center gap-1"
                >
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                  </svg>
                  Download QR
                </button>
              </div>
              <p class="text-center text-gray-400 text-[9px] mt-1">Scan QR untuk cek status pesanan</p>
              <template #fallback>
                <div class="w-24 h-24 bg-gray-100 rounded-xl mx-auto animate-pulse"></div>
              </template>
            </ClientOnly>
          </div>

          <!-- Footer -->
          <div class="text-center pt-2 border-t border-gray-100">
            <p class="text-gray-500 text-[9px]">Terima kasih telah memesan di Alfin Hotel</p>
            <p class="text-gray-400 text-[8px] mt-0.5">Tunjukkan bukti ini saat check-in</p>
            <div class="flex justify-center gap-3 mt-2 text-[9px] text-gray-400">
              <span>✅ Check-in 14:00</span>
              <span>✅ Check-out 12:00</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import QRCode from 'qrcode'

definePageMeta({ layout: false })

const route = useRoute()
const router = useRouter()
const token = useCookie('token')

const pesanan = ref({})
const loading = ref(true)
const downloadingPDF = ref(false)
const downloadingQR = ref(false)
const qrCodeCanvas = ref(null)

const totalTagihan = computed(() => {
  const totalHarga = pesanan.value.total_harga || 0
  const totalDenda = pesanan.value.total_denda || 0
  return totalHarga + totalDenda
})

const formatRupiah = (angka) => {
  if (!angka) return '0'
  return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
}

const formatTanggal = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })
}

const getStatusText = (status) => {
  const map = { 
    'lunas': 'Lunas', 
    'pending': 'Pending', 
    'menunggu_verifikasi': 'Verifikasi', 
    'dibatalkan': 'Dibatalkan' 
  }
  return map[status] || status
}

const getStatusClass = (status) => {
  const classes = {
    'lunas': 'bg-green-100 text-green-700',
    'pending': 'bg-yellow-100 text-yellow-700',
    'menunggu_verifikasi': 'bg-blue-100 text-blue-700',
    'dibatalkan': 'bg-red-100 text-red-700'
  }
  return classes[status] || 'bg-gray-100 text-gray-700'
}

const generateQRCode = async (text) => {
  if (!qrCodeCanvas.value || !text) return
  try {
    await QRCode.toCanvas(qrCodeCanvas.value, text, { width: 96, height: 96, margin: 1 })
  } catch (err) {
    console.error('QR Code error:', err)
  }
}

const fetchDetailPemesanan = async () => {
  try {
    const response = await $fetch(`http://localhost:8000/api/pemesanan/${route.params.id}`, {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    
    pesanan.value = {
      id_pemesanan: response.id_pemesanan,
      nomor_pemesanan: response.nomor_pemesanan,
      nama_pemesan: response.nama_pemesanan,
      email: response.email_pemesanan,
      no_telepon: response.no_telepon_pemesan,
      tanggal_checkin: response.tgl_check_in,
      tanggal_checkout: response.tgl_check_out,
      jumlah_malam: response.jumlah_malam,
      jumlah_kamar: response.jumlah_kamar,
      total_harga: response.total_harga,
      denda_check_in: response.denda_check_in || 0,
      denda_check_out: response.denda_check_out || 0,
      total_denda: response.total_denda || 0,
      jam_telat_check_in: response.jam_telat_check_in || 0,
      jam_telat_check_out: response.jam_telat_check_out || 0,
      metode_pembayaran: response.metode_pembayaran,
      status_pembayaran: response.status_pembayaran,
      tipe_kamar: response.tipe_kamar
    }
    
  } catch (error) {
    console.error('Error:', error)
    alert('Gagal mengambil detail pemesanan')
  } finally {
    loading.value = false
  }
}

const downloadQR = async () => {
  if (!qrCodeCanvas.value) return
  downloadingQR.value = true
  try {
    const link = document.createElement('a')
    link.download = `QR_${pesanan.value.nomor_pemesanan}.png`
    link.href = qrCodeCanvas.value.toDataURL('image/png')
    link.click()
  } catch (error) {
    alert('Gagal download QR Code')
  } finally {
    downloadingQR.value = false
  }
}

const downloadPDF = async () => {
  if (!pesanan.value.nomor_pemesanan) return
  downloadingPDF.value = true
  try {
    const html2pdf = (await import('html2pdf.js')).default
    const element = document.getElementById('bukti-pemesanan')
    const buttons = document.querySelectorAll('.no-print')
    buttons.forEach(btn => btn.style.display = 'none')
    
    await html2pdf().set({
      margin: [0.3, 0.3, 0.3, 0.3],
      filename: `Struk_${pesanan.value.nomor_pemesanan}.pdf`,
      image: { type: 'jpeg', quality: 0.98 },
      html2canvas: { scale: 2, useCORS: true },
      jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    }).from(element).save()
    
    buttons.forEach(btn => btn.style.display = '')
  } catch (error) {
    alert('Gagal download PDF')
  } finally {
    downloadingPDF.value = false
  }
}

onMounted(async () => {
  await fetchDetailPemesanan()
  setTimeout(async () => {
    if (qrCodeCanvas.value && pesanan.value.nomor_pemesanan) {
      const qrUrl = `${window.location.origin}/cek-pesanan?nomor=${pesanan.value.nomor_pemesanan}&email=${pesanan.value.email}`
      await generateQRCode(qrUrl)
    }
  }, 500)
})
</script>

<style scoped>
@media print {
  .no-print {
    display: none !important;
  }
  body {
    background: white !important;
    margin: 0;
    padding: 0;
  }
  .bg-gradient-to-br {
    background: white !important;
  }
  .shadow-xl, .shadow-sm {
    box-shadow: none !important;
  }
  #bukti-pemesanan {
    max-width: 100% !important;
    margin: 0 auto;
  }
}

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