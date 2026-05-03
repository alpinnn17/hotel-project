<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 w-72 h-full bg-gradient-to-b from-gray-900 to-gray-800 shadow-2xl z-50 overflow-y-auto">
      <NuxtLink to="/admin/profile" class="block p-6 border-b border-gray-700 transition-all duration-200 group">
        <div class="flex items-center gap-3">
          <div class="relative">
            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center overflow-hidden shadow-lg">
              <img 
                v-if="getFotoUrl(user?.foto)" 
                :src="getFotoUrl(user?.foto)" 
                class="w-full h-full object-cover"
                alt="Profile"
                @error="e => e.target.style.display = 'none'"
              />
              <span v-else class="text-2xl text-white font-bold">
                {{ user?.nama_user?.charAt(0) || 'A' }}
              </span>
            </div>
            <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center shadow-md">
              <span class="text-white text-xs">✏️</span>
            </div>
          </div>
          <div>
            <h2 class="text-white font-semibold text-base">{{ user?.nama_user || 'Admin' }}</h2>
            <p class="text-blue-400 text-xs">Administrator</p>
          </div>
        </div>
      </NuxtLink>

      <nav class="p-4 space-y-1">
        <NuxtLink to="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-white/5 hover:text-white transition" active-class="bg-white/10 text-white">
          <span class="text-xl">📊</span><span class="font-medium">Dashboard</span>
        </NuxtLink>
        <NuxtLink to="/admin/user" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-white/5 hover:text-white transition" active-class="bg-white/10 text-white">
          <span class="text-xl">👥</span><span class="font-medium">User Management</span>
        </NuxtLink>
        <NuxtLink to="/admin/tipe-kamar" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-white/5 hover:text-white transition" active-class="bg-white/10 text-white">
          <span class="text-xl">🏷️</span><span class="font-medium">Tipe Kamar</span>
        </NuxtLink>
        <NuxtLink to="/admin/kamar" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-white/5 hover:text-white transition" active-class="bg-white/10 text-white">
          <span class="text-xl">🛏️</span><span class="font-medium">Kamar Management</span>
        </NuxtLink>
        <NuxtLink to="/admin/laporan" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white shadow-sm">
          <span class="text-xl">📄</span><span class="font-medium">Laporan Management</span>
        </NuxtLink>
      </nav>

      <div class="absolute bottom-6 left-0 right-0 px-4">
        <div class="border-t border-gray-700 mb-4"></div>
        <button @click="logout" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 transition">
          <span class="text-xl">🚪</span><span class="font-medium">Logout</span>
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="ml-72 p-8">
      <div class="mb-8">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">Laporan Pendapatan</h1>
        <p class="text-gray-400 mt-1">Analisis lengkap pendapatan hotel berdasarkan periode dan tamu</p>
      </div>

      <!-- Filter Section -->
      <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl border border-gray-700 p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <div>
            <label class="block text-gray-300 text-sm font-medium mb-2">📅 Dari Tanggal</label>
            <input v-model="filter.start_date" type="date" class="w-full px-4 py-2.5 bg-gray-700 border border-gray-600 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label class="block text-gray-300 text-sm font-medium mb-2">📅 Sampai Tanggal</label>
            <input v-model="filter.end_date" type="date" class="w-full px-4 py-2.5 bg-gray-700 border border-gray-600 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label class="block text-gray-300 text-sm font-medium mb-2">👤 Filter Berdasarkan Tamu</label>
            <select v-model="filter.tamu_id" class="w-full px-4 py-2.5 bg-gray-700 border border-gray-600 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">Semua Tamu</option>
              <option v-for="tamu in tamuList" :key="tamu.id_user" :value="tamu.id_user">
                {{ tamu.nama_user }}
              </option>
            </select>
          </div>
          <div class="flex items-end gap-2">
            <button @click="applyFilter" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2.5 rounded-xl hover:from-blue-700 hover:to-blue-800 transition shadow-lg flex items-center justify-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
              Tampilkan
            </button>
            <ClientOnly>
              <button @click="downloadPDF" :disabled="downloading" class="bg-green-600 text-white px-4 py-2.5 rounded-xl hover:bg-green-700 transition shadow-lg flex items-center justify-center gap-2 disabled:opacity-50">
                <svg v-if="downloading" class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                {{ downloading ? 'Memproses...' : 'Download PDF' }}
              </button>
              <template #fallback>
                <button class="bg-green-600 text-white px-4 py-2.5 rounded-xl opacity-50 cursor-not-allowed">Loading...</button>
              </template>
            </ClientOnly>
          </div>
        </div>
      </div>

      <!-- Statistik Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="group bg-gradient-to-br from-gray-800 to-gray-800/50 rounded-2xl p-6 border border-gray-700 hover:border-blue-500/50 transition">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Total Pemesanan</p>
              <p class="text-3xl font-bold text-white mt-2">{{ filteredLaporan.total_pemesanan }}</p>
              <p class="text-green-400 text-xs mt-1">✓ Transaksi selesai</p>
            </div>
            <div class="w-14 h-14 bg-blue-500/20 rounded-2xl flex items-center justify-center group-hover:scale-110 transition">
              <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="group bg-gradient-to-br from-gray-800 to-gray-800/50 rounded-2xl p-6 border border-gray-700 hover:border-green-500/50 transition">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Total Kamar Terjual</p>
              <p class="text-3xl font-bold text-white mt-2">{{ filteredLaporan.total_kamar }}</p>
              <p class="text-green-400 text-xs mt-1">🏠 Unit kamar</p>
            </div>
            <div class="w-14 h-14 bg-green-500/20 rounded-2xl flex items-center justify-center group-hover:scale-110 transition">
              <svg class="w-7 h-7 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="group bg-gradient-to-br from-gray-800 to-gray-800/50 rounded-2xl p-6 border border-gray-700 hover:border-yellow-500/50 transition">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Total Pendapatan</p>
              <p class="text-3xl font-bold text-yellow-400 mt-2">Rp {{ formatPrice(filteredLaporan.total_pendapatan) }}</p>
              <p class="text-green-400 text-xs mt-1">💰 Pendapatan bersih</p>
            </div>
            <div class="w-14 h-14 bg-yellow-500/20 rounded-2xl flex items-center justify-center group-hover:scale-110 transition">
              <svg class="w-7 h-7 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabel Laporan -->
      <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl border border-gray-700 overflow-hidden shadow-xl" id="laporan-content">
        <div class="px-6 py-4 border-b border-gray-700 flex justify-between items-center bg-gray-800/80">
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h2 class="text-lg font-semibold text-white">Detail Pemesanan</h2>
          </div>
          <div class="text-sm text-gray-400">{{ filteredLaporan.detail?.length }} data ditemukan</div>
        </div>
        
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="border-b border-gray-700 bg-gray-800/80">
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">No. Pesanan</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Tamu</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">No Telepon</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Tgl Pesan</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Check In</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Check Out</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Kamar</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Total</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Metode</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
              <tr v-for="item in filteredLaporan.detail" :key="item.id_pemesanan" class="hover:bg-gray-700/30 transition">
                <td class="px-6 py-4 text-sm text-gray-300 font-mono">{{ item.nomor_pemesanan }}</td>
                <td class="px-6 py-4 text-sm text-white font-medium">{{ item.nama_pemesanan }}</td>
                <td class="px-6 py-4 text-sm text-gray-300">{{ item.email_pemesanan || '-' }}</td>
                <td class="px-6 py-4 text-sm text-gray-300">{{ item.no_telepon_pemesan || '-' }}</td>
                <td class="px-6 py-4 text-sm text-gray-300">{{ formatDate(item.tgl_pemesanan) }}</td>
                <td class="px-6 py-4 text-sm text-gray-300">{{ formatDate(item.tgl_check_in) }}</td>
                <td class="px-6 py-4 text-sm text-gray-300">{{ formatDate(item.tgl_check_out) }}</td>
                <td class="px-6 py-4 text-sm text-gray-300">{{ item.jumlah_kamar }} kamar</td>
                <td class="px-6 py-4 text-sm font-semibold text-green-400">Rp {{ formatPrice(item.total_harga) }}</td>
                <td class="px-6 py-4 text-sm">
                  <span :class="item.metode_pembayaran === 'tunai' ? 'text-green-400' : 'text-blue-400'">
                    {{ item.metode_pembayaran === 'tunai' ? 'Tunai' : 'Transfer' }}
                  </span>
                </td>
              </tr>
              <tr v-if="filteredLaporan.detail?.length === 0">
                <td colspan="10" class="px-6 py-8 text-center">
                  <div class="flex flex-col items-center gap-2">
                    <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-gray-500">Tidak ada data</p>
                  </div>
                </td>
              </tr>
            </tbody>
            <tfoot v-if="filteredLaporan.detail?.length > 0" class="bg-gray-800/80 border-t border-gray-700">
              <tr>
                <td colspan="8" class="px-6 py-3 text-right text-gray-300 font-bold">GRAND TOTAL</td>
                <td colspan="2" class="px-6 py-3 text-yellow-400 font-bold text-lg">Rp {{ formatPrice(filteredLaporan.total_pendapatan) }}</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
definePageMeta({ middleware: 'auth' })

const router = useRouter()
const token = useCookie('token')
const user = useState('user')

const filter = reactive({
  start_date: '',
  end_date: '',
  tamu_id: ''
})

const allData = ref({
  total_pemesanan: 0,
  total_kamar: 0,
  total_pendapatan: 0,
  detail: []
})

const filteredLaporan = ref({
  total_pemesanan: 0,
  total_kamar: 0,
  total_pendapatan: 0,
  detail: []
})

const tamuList = ref([])
const downloading = ref(false)

const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  return `http://localhost:8000/${fotoPath}`
}

const formatPrice = (price) => {
  if (!price) return '0'
  return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
}

const formatDate = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}

const applyFilter = () => {
  let filtered = [...allData.value.detail]
  
  if (filter.start_date) {
    filtered = filtered.filter(item => item.tgl_pemesanan >= filter.start_date)
  }
  if (filter.end_date) {
    filtered = filtered.filter(item => item.tgl_pemesanan <= filter.end_date)
  }
  if (filter.tamu_id) {
    filtered = filtered.filter(item => item.id_user == filter.tamu_id)
  }
  
  const totalPendapatan = filtered.reduce((sum, b) => sum + (b.total_harga || 0), 0)
  const totalKamar = filtered.reduce((sum, b) => sum + (b.jumlah_kamar || 0), 0)
  
  filteredLaporan.value = {
    total_pemesanan: filtered.length,
    total_kamar: totalKamar,
    total_pendapatan: totalPendapatan,
    detail: filtered
  }
}

const fetchDaftarTamu = async () => {
  try {
    const users = await $fetch('http://localhost:8000/api/user', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    tamuList.value = users.filter(u => u.role === 'tamu')
  } catch (err) {
    console.error(err)
  }
}

const fetchLaporan = async () => {
  try {
    const bookings = await $fetch('http://localhost:8000/api/pemesanan', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    
    const totalPendapatan = bookings.reduce((sum, b) => sum + (b.total_harga || 0), 0)
    const totalKamar = bookings.reduce((sum, b) => sum + (b.jumlah_kamar || 0), 0)
    
    allData.value = {
      total_pemesanan: bookings.length,
      total_kamar: totalKamar,
      total_pendapatan: totalPendapatan,
      detail: bookings
    }
    
    filteredLaporan.value = { ...allData.value }
    
  } catch (err) {
    console.error(err)
    alert('Gagal memuat laporan')
  }
}

const downloadPDF = async () => {
  if (downloading.value) return
  downloading.value = true
  
  try {
    const html2pdfModule = await import('html2pdf.js')
    const html2pdf = html2pdfModule.default
    
    const element = document.getElementById('laporan-content')
    if (!element) throw new Error('Element not found')
    
    const opt = {
      margin: [0.5, 0.5, 0.5, 0.5],
      filename: `Laporan_Pendapatan_${new Date().toLocaleDateString('id-ID').replace(/\//g, '-')}.pdf`,
      image: { type: 'jpeg', quality: 0.98 },
      html2canvas: { scale: 2, useCORS: true, logging: false },
      jsPDF: { unit: 'in', format: 'a4', orientation: 'landscape' }
    }
    
    await html2pdf().set(opt).from(element).save()
    
  } catch (error) {
    console.error('PDF error:', error)
    alert('Gagal download PDF: ' + (error.message || 'Terjadi kesalahan'))
  } finally {
    downloading.value = false
  }
}

const logout = () => {
  useCookie('token').value = null
  useCookie('user').value = null
  useState('user').value = null
  router.push('/login')
}

onMounted(async () => {
  await fetchDaftarTamu()
  await fetchLaporan()
})
</script>

<style scoped>
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}
::-webkit-scrollbar-track {
  background: #1f2937;
  border-radius: 4px;
}
::-webkit-scrollbar-thumb {
  background: #4b5563;
  border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
  background: #6b7280;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
.animate-spin {
  animation: spin 1s linear infinite;
}
</style>