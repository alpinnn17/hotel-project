<template>
  <div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-0">
      <h1 class="text-2xl font-bold text-gray-800 mb-2">Daftar Pemesanan Saya</h1>
      <p class="text-gray-500 mb-6">Lihat dan kelola semua pemesanan Anda</p>
      
      <!-- Loading -->
      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-green-500 mx-auto"></div>
        <p class="text-gray-500 mt-3">Memuat data...</p>
      </div>
      
      <!-- Error -->
      <div v-else-if="error" class="text-center py-12 bg-red-50 rounded-2xl border border-red-200">
        <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <p class="text-red-500">{{ error }}</p>
        <button @click="fetchPemesanan" class="mt-4 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
          Coba Lagi
        </button>
      </div>
      
      <!-- Tidak ada data -->
      <div v-else-if="pemesananList.length === 0" class="text-center py-12 bg-white rounded-2xl border border-gray-200 shadow-sm">
        <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <p class="text-gray-500 text-lg">Belum ada pemesanan</p>
        <p class="text-gray-400 text-sm mt-1">Silakan booking kamar terlebih dahulu</p>
        <NuxtLink to="/tamu/cari-kamar" class="inline-block mt-6 px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition shadow-md">
          Booking Sekarang
        </NuxtLink>
      </div>
      
      <!-- Cards Grid -->
      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div 
          v-for="item in pemesananList" 
          :key="item.id_pemesanan" 
          class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden"
        >
          <!-- Header Card -->
          <div class="p-4 pb-2 border-b border-gray-100">
            <div class="flex justify-between items-start mb-2">
              <div>
                <p class="text-gray-400 text-xs">Nomor Pemesanan</p>
                <p class="text-gray-800 font-mono font-semibold text-sm">{{ item.nomor_pemesanan }}</p>
              </div>
              <div class="flex gap-2">
                <span :class="getStatusBadgeClass(item.status_pemesanan)" class="text-xs px-2 py-1 rounded-full">
                  {{ getStatusText(item.status_pemesanan) }}
                </span>
                <span :class="getPaymentBadgeClass(item.status_pembayaran)" class="text-xs px-2 py-1 rounded-full">
                  {{ getPaymentStatusText(item.status_pembayaran) }}
                </span>
              </div>
            </div>
          </div>

          <!-- Body Card -->
          <div class="p-4 space-y-3">
            <!-- Nama Tamu -->
            <div class="flex items-center gap-2">
              <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
              <span class="text-sm font-medium text-gray-700">{{ item.nama_pemesanan }}</span>
            </div>

            <!-- Info Kamar -->
            <div class="bg-gray-50 rounded-lg p-3">
              <div class="grid grid-cols-2 gap-2 text-sm">
                <div>
                  <p class="text-gray-400 text-xs">Tipe Kamar</p>
                  <p class="text-gray-800 font-medium">{{ item.tipe_kamar?.nama_tipe || '-' }}</p>
                </div>
                <div class="text-center">
                  <p class="text-gray-400 text-xs">Nomor Kamar</p>
                  <p class="text-green-600 font-bold text-lg">{{ item.nomor_kamar || '-' }}</p>
                </div>
              </div>
            </div>

            <!-- Tanggal -->
            <div class="grid grid-cols-2 gap-3">
              <div>
                <p class="text-gray-400 text-xs">Check In</p>
                <p class="text-gray-700 text-sm font-medium">{{ formatTanggal(item.tgl_check_in) }}</p>
                <p class="text-gray-400 text-xs">14:00 WIB</p>
              </div>
              <div>
                <p class="text-gray-400 text-xs">Check Out</p>
                <p class="text-gray-700 text-sm font-medium">{{ formatTanggal(item.tgl_check_out) }}</p>
                <p class="text-gray-400 text-xs">12:00 WIB</p>
              </div>
            </div>

            <!-- Biaya -->
            <div class="pt-2 border-t border-gray-100">
              <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Total Harga</span>
                <span class="text-gray-800 font-bold">Rp {{ formatPrice(item.total_harga) }}</span>
              </div>
              <div v-if="item.total_denda > 0 && !item.denda_sudah_dibayar" class="flex justify-between items-center mt-1">
                <span class="text-gray-500 text-sm">Denda</span>
                <span class="text-red-500 font-bold">+ Rp {{ formatPrice(item.total_denda) }}</span>
              </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2 pt-2">
              <NuxtLink 
                :to="`/tamu/pemesanan/detail/${item.id_pemesanan}`" 
                class="flex-1 py-2 bg-blue-500 text-white rounded-lg text-center text-sm hover:bg-blue-600 transition flex items-center justify-center gap-1"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Detail
              </NuxtLink>
              
              <!-- BUTTON CHECKOUT - Hanya muncul jika waktunya sudah checkout -->
              <button 
                v-if="item.status_pemesanan === 'check_in' && canCheckout(item)"
                @click="handleCheckout(item)"
                :disabled="checkoutLoading === item.id_pemesanan"
                class="flex-1 py-2 bg-yellow-500 text-white rounded-lg text-sm hover:bg-yellow-600 transition disabled:opacity-50 flex items-center justify-center gap-1"
              >
                <svg v-if="checkoutLoading === item.id_pemesanan" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                Checkout
              </button>
              
              <!-- Info jika status check_in tapi belum waktunya checkout -->
              <div 
                v-else-if="item.status_pemesanan === 'check_in' && !canCheckout(item)"
                class="flex-1 py-2 bg-gray-300 text-gray-600 rounded-lg text-sm text-center flex items-center justify-center gap-1 cursor-not-allowed"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Checkout {{ formatRemainingCheckoutTime(item) }}
              </div>
              
              <!-- Tombol Batalkan -->
              <button 
                v-if="item.status_pembayaran !== 'dibatalkan' && (item.status_pemesanan === 'baru' || item.status_pemesanan === 'diverifikasi')"
                @click="confirmBatal(item)"
                :disabled="batalLoading === item.id_pemesanan"
                class="flex-1 py-2 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600 transition disabled:opacity-50 flex items-center justify-center gap-1"
              >
                <svg v-if="batalLoading === item.id_pemesanan" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Batalkan
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({ middleware: 'auth' })

const router = useRouter()
const token = useCookie('token')
const user = useState('user')

const loading = ref(true)
const error = ref('')
const pemesananList = ref([])
const batalLoading = ref(null)
const checkoutLoading = ref(null)

// =====================================================
// FUNGSI VALIDASI CHECKOUT
// =====================================================

// Cek apakah sudah waktunya checkout (melewati jam 12:00 WIB pada tanggal check-out)
const canCheckout = (item) => {
  if (item.status_pemesanan !== 'check_in') return false
  
  const now = new Date()
  const checkoutDate = new Date(item.tgl_check_out)
  
  // Set batas checkout ke jam 12:00 pada tanggal check-out
  checkoutDate.setHours(12, 0, 0, 0)
  
  // Bisa checkout jika sudah melewati atau sama dengan batas checkout
  return now >= checkoutDate
}

// Hitung sisa waktu sampai checkout (dalam jam)
const getRemainingCheckoutHours = (item) => {
  const now = new Date()
  const checkoutDate = new Date(item.tgl_check_out)
  checkoutDate.setHours(12, 0, 0, 0)
  
  const diffMs = checkoutDate - now
  const diffHours = Math.ceil(diffMs / (1000 * 60 * 60))
  return diffHours
}

// Format sisa waktu checkout
const formatRemainingCheckoutTime = (item) => {
  const hours = getRemainingCheckoutHours(item)
  if (hours <= 0) return 'sekarang'
  if (hours < 24) return `${hours} jam lagi`
  const days = Math.floor(hours / 24)
  const remainingHours = hours % 24
  if (remainingHours === 0) return `${days} hari lagi`
  return `${days} hari ${remainingHours} jam lagi`
}

// =====================================================

const formatPrice = (price) => {
  if (!price) return '0'
  return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
}

const formatTanggal = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}

const getStatusText = (status) => {
  const map = { 
    'baru': 'Baru', 
    'diverifikasi': 'Diverifikasi', 
    'check_in': 'Check In', 
    'check_out': 'Check Out', 
    'dibatalkan': 'Dibatalkan' 
  }
  return map[status] || status
}

const getStatusBadgeClass = (status) => {
  const classes = {
    'baru': 'bg-yellow-100 text-yellow-700',
    'diverifikasi': 'bg-blue-100 text-blue-700',
    'check_in': 'bg-green-100 text-green-700',
    'check_out': 'bg-gray-100 text-gray-600',
    'dibatalkan': 'bg-red-100 text-red-700'
  }
  return classes[status] || 'bg-gray-100 text-gray-600'
}

const getPaymentStatusText = (status) => {
  const map = { 
    'pending': 'Pending', 
    'menunggu_verifikasi': 'Menunggu Verifikasi', 
    'lunas': 'Lunas', 
    'dibatalkan': 'Dibatalkan' 
  }
  return map[status] || status
}

const getPaymentBadgeClass = (status) => {
  const classes = {
    'pending': 'bg-gray-100 text-gray-600',
    'menunggu_verifikasi': 'bg-orange-100 text-orange-700',
    'lunas': 'bg-green-100 text-green-700',
    'dibatalkan': 'bg-red-100 text-red-700'
  }
  return classes[status] || 'bg-gray-100 text-gray-600'
}

// HANDLE CHECKOUT dengan validasi waktu
const handleCheckout = async (item) => {
  // Validasi waktu checkout
  if (!canCheckout(item)) {
    const remainingHours = getRemainingCheckoutHours(item)
    if (remainingHours > 0) {
      alert(`⚠️ Belum waktunya checkout!\n\nWaktu checkout adalah ${formatTanggal(item.tgl_check_out)} pukul 12:00 WIB.\n\nSisa waktu: ${formatRemainingCheckoutTime(item)}`)
    } else {
      alert(`⚠️ Belum waktunya checkout!\n\nWaktu checkout adalah ${formatTanggal(item.tgl_check_out)} pukul 12:00 WIB.`)
    }
    return
  }
  
  const confirm = window.confirm(`Apakah Anda yakin ingin checkout dari kamar ${item.nomor_kamar || '??'}?\n\nPastikan Anda sudah mengembalikan kunci kamar.`)
  if (!confirm) return
  
  checkoutLoading.value = item.id_pemesanan
  try {
    const now = new Date()
    const waktuLokal = now.getFullYear() + '-' +
      String(now.getMonth() + 1).padStart(2, '0') + '-' +
      String(now.getDate()).padStart(2, '0') + ' ' +
      String(now.getHours()).padStart(2, '0') + ':' +
      String(now.getMinutes()).padStart(2, '0') + ':' +
      String(now.getSeconds()).padStart(2, '0')
    
    const response = await $fetch(`http://localhost:8000/api/pemesanan/${item.id_pemesanan}`, {
      method: 'PUT',
      headers: { 
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token.value}` 
      },
      body: { 
        status_pemesanan: 'check_out',
        waktu_client: waktuLokal
      }
    })
    
    if (response.total_denda > 0) {
      alert(`✅ Checkout berhasil!\n\n⚠️ Denda keterlambatan: Rp ${formatPrice(response.total_denda)}\nSilakan bayar denda ke resepsionis.`)
    } else {
      alert('✅ Checkout berhasil! Terima kasih telah menginap.')
    }
    
    await fetchPemesanan()
    
  } catch (err) {
    console.error('Error:', err)
    alert('❌ Gagal checkout: ' + (err.data?.message || err.message))
  } finally {
    checkoutLoading.value = null
  }
}

// Batalkan pemesanan
const confirmBatal = (item) => {
  if (confirm(`Apakah Anda yakin ingin membatalkan pemesanan ${item.nomor_pemesanan}?`)) {
    batalPemesanan(item)
  }
}

const batalPemesanan = async (item) => {
  batalLoading.value = item.id_pemesanan
  try {
    await $fetch(`http://localhost:8000/api/pemesanan/${item.id_pemesanan}`, {
      method: 'PUT',
      headers: { 
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token.value}` 
      },
      body: { 
        status_pembayaran: 'dibatalkan',
        status_pemesanan: 'dibatalkan'
      }
    })
    
    alert('✅ Pemesanan berhasil dibatalkan')
    await fetchPemesanan()
  } catch (err) {
    console.error('Error:', err)
    alert('❌ Gagal membatalkan pemesanan')
  } finally {
    batalLoading.value = null
  }
}

// Ambil data pemesanan
const fetchPemesanan = async () => {
  loading.value = true
  error.value = ''
  
  try {
    let response = null
    
    try {
      response = await $fetch(`http://localhost:8000/api/pemesanan/user/${user.value.id_user}`, {
        headers: { Authorization: `Bearer ${token.value}` }
      })
    } catch (err1) {
      try {
        response = await $fetch(`http://localhost:8000/api/pemesanan/tamu/${user.value.id_user}`, {
          headers: { Authorization: `Bearer ${token.value}` }
        })
      } catch (err2) {
        try {
          const all = await $fetch(`http://localhost:8000/api/pemesanan`, {
            headers: { Authorization: `Bearer ${token.value}` }
          })
          response = all.filter(p => p.id_user === user.value.id_user)
        } catch (err3) {
          throw new Error('Tidak dapat mengambil data pemesanan')
        }
      }
    }
    
    pemesananList.value = response || []
    
  } catch (err) {
    console.error('Error:', err)
    error.value = 'Gagal memuat data pemesanan'
    pemesananList.value = []
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  if (user.value?.id_user) {
    fetchPemesanan()
  } else {
    loading.value = false
    error.value = 'User tidak ditemukan'
  }
})
</script>