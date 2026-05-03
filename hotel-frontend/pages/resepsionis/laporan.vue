<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-gray-800/95 to-gray-900/95 backdrop-blur-sm shadow-lg border-b border-gray-700 sticky top-0 z-40">
      <div class="px-6 py-3 flex justify-between items-center">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center shadow-lg">
            <span class="text-xl">🏨</span>
          </div>
          <h1 class="text-xl font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">Resepsionis</h1>
        </div>
        <div class="flex items-center gap-6">
          <div class="flex gap-2">
            <NuxtLink to="/resepsionis/dashboard" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">Dashboard</NuxtLink>
            <NuxtLink to="/resepsionis/tamu" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">Data Tamu</NuxtLink>
            <NuxtLink to="/resepsionis/pemesanan" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">Pemesanan</NuxtLink>
            <NuxtLink to="/resepsionis/laporan" class="px-4 py-2 rounded-lg transition-all duration-200 bg-gradient-to-r from-green-600 to-green-700 text-white shadow-lg">Laporan</NuxtLink>
          </div>
          <div class="relative">
            <button @click="showDropdown = !showDropdown" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-700 transition">
              <div class="w-8 h-8 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center overflow-hidden">
                <img 
                  v-if="getFotoUrl(user?.foto)" 
                  :src="getFotoUrl(user?.foto)" 
                  class="w-full h-full object-cover"
                  @error="e => e.target.style.display = 'none'"
                />
                <span v-else class="text-white text-sm font-bold">{{ user?.nama_user?.charAt(0) || 'R' }}</span>
              </div>
              <span class="text-white text-sm hidden md:block">{{ user?.nama_user }}</span>
              <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            <div v-if="showDropdown" class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-xl shadow-lg border border-gray-700 overflow-hidden z-50">
              <NuxtLink to="/resepsionis/profile" class="flex items-center gap-3 px-4 py-3 text-gray-300 hover:bg-gray-700 transition">
                <span>👤</span> Profile
              </NuxtLink>
              <div class="border-t border-gray-700"></div>
              <button @click="logout" class="flex items-center gap-3 w-full px-4 py-3 text-red-400 hover:bg-gray-700 transition text-left">
                <span>🚪</span> Logout
              </button>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <main class="p-6" id="laporan-content">
      <div class="max-w-full mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
          <div>
            <h1 class="text-2xl font-bold text-white">Laporan Transaksi</h1>
            <p class="text-gray-400 text-sm mt-1">Rekap semua pemesanan dan pendapatan hotel</p>
          </div>
          <button 
            @click="downloadPDF" 
            :disabled="downloading"
            class="bg-gradient-to-r from-green-600 to-green-700 text-white px-5 py-2.5 rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-200 flex items-center gap-2 shadow-lg disabled:opacity-50"
          >
            <svg v-if="downloading" class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            {{ downloading ? 'Memproses...' : 'Download PDF' }}
          </button>
        </div>

        <!-- Filter Card -->
        <div class="bg-gray-800 rounded-xl border border-gray-700 p-4 mb-6 no-print">
          <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <div>
              <label class="text-gray-400 text-xs block mb-1">Dari Tanggal</label>
              <input type="date" v-model="filterStartDate" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
              <label class="text-gray-400 text-xs block mb-1">Sampai Tanggal</label>
              <input type="date" v-model="filterEndDate" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
              <label class="text-gray-400 text-xs block mb-1">Status</label>
              <select v-model="filterStatus" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500 cursor-pointer">
                <option value="">Semua Status</option>
                <option value="baru">Baru</option>
                <option value="diverifikasi">Diverifikasi</option>
                <option value="check_in">Check In</option>
                <option value="check_out">Check Out</option>
                <option value="dibatalkan">Dibatalkan</option>
              </select>
            </div>
            <div>
              <label class="text-gray-400 text-xs block mb-1">Cari</label>
              <input type="text" v-model="searchQuery" placeholder="Nama / Nomor pesanan..." class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div class="flex items-end">
              <button @click="resetFilter" class="w-full bg-gray-700 text-gray-300 px-4 py-2 rounded-lg hover:bg-gray-600 transition text-sm font-medium">
                Reset Filter
              </button>
            </div>
          </div>
        </div>

        <!-- Statistik Cards Mini -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
          <div class="bg-gradient-to-br from-gray-800 to-gray-800/50 rounded-xl border border-gray-700 p-3 hover:border-green-500/50 transition-all duration-300">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-gray-400 text-xs">Total Pesanan</p>
                <p class="text-white text-xl font-bold">{{ stats.totalPemesanan }}</p>
              </div>
              <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
              </div>
            </div>
          </div>
          <div class="bg-gradient-to-br from-gray-800 to-gray-800/50 rounded-xl border border-gray-700 p-3 hover:border-green-500/50 transition-all duration-300">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-gray-400 text-xs">Total Pendapatan</p>
                <p class="text-green-400 text-xl font-bold">Rp {{ formatPrice(stats.totalPendapatan) }}</p>
              </div>
              <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
            </div>
          </div>
          <div class="bg-gradient-to-br from-gray-800 to-gray-800/50 rounded-xl border border-gray-700 p-3 hover:border-green-500/50 transition-all duration-300">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-gray-400 text-xs">Total Denda</p>
                <p class="text-red-400 text-xl font-bold">Rp {{ formatPrice(stats.totalDenda) }}</p>
              </div>
              <div class="w-10 h-10 bg-red-500/20 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
            </div>
          </div>
          <div class="bg-gradient-to-br from-gray-800 to-gray-800/50 rounded-xl border border-gray-700 p-3 hover:border-green-500/50 transition-all duration-300">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-gray-400 text-xs">Pendapatan Bersih</p>
                <p class="text-purple-400 text-xl font-bold">Rp {{ formatPrice(stats.pendapatanBersih) }}</p>
              </div>
              <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-12">
          <div class="inline-block animate-spin rounded-full h-10 w-10 border-b-2 border-green-500"></div>
          <p class="text-gray-400 mt-3">Memuat data...</p>
        </div>

        <!-- Cards Laporan Modern -->
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div 
            v-for="item in filteredLaporanWithDenda" 
            :key="item.id_pemesanan" 
            class="group bg-gray-800/50 backdrop-blur-sm rounded-xl border border-gray-700 hover:border-green-500/50 transition-all duration-300 hover:shadow-xl hover:shadow-green-500/10 overflow-hidden"
          >
            <!-- Header Card dengan Status -->
            <div class="relative overflow-hidden">
              <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-green-500/10 to-transparent rounded-bl-full"></div>
              <div class="p-4 pb-2">
                <div class="flex justify-between items-start mb-2">
                  <div class="flex gap-2 flex-wrap">
                    <span :class="getStatusClass(item.status_pemesanan)" class="text-xs px-2 py-1 rounded-full inline-flex items-center gap-1">
                      <span class="w-1.5 h-1.5 rounded-full" :class="getStatusDot(item.status_pemesanan)"></span>
                      {{ getStatusText(item.status_pemesanan) }}
                    </span>
                    <span :class="item.metode_pembayaran === 'tunai' ? 'text-green-400 bg-green-400/10' : 'text-blue-400 bg-blue-400/10'" class="text-xs px-2 py-1 rounded-full font-medium">
                      {{ item.metode_pembayaran === 'tunai' ? '💵 Tunai' : '💳 Transfer' }}
                    </span>
                  </div>
                  <button 
                    @click.stop="showDetail(item)" 
                    class="text-green-400 hover:text-green-300 transition text-xs flex items-center gap-1 bg-green-400/10 px-2 py-1 rounded-lg z-10 relative"
                  >
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Detail
                  </button>
                </div>
                <div class="mt-2">
                  <p class="text-gray-400 text-xs">Nomor Pesanan</p>
                  <p class="text-white text-sm font-mono font-semibold">{{ item.nomor_pemesanan }}</p>
                </div>
              </div>
            </div>

            <!-- Body Card -->
            <div class="p-4 pt-0 space-y-3">
              <!-- Nama Tamu & Kontak -->
              <div class="space-y-2">
                <div class="flex items-center gap-2 text-gray-300">
                  <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  <span class="text-sm font-medium text-white">{{ item.nama_pemesanan }}</span>
                </div>
                <div v-if="item.no_telepon && item.no_telepon !== '-'" class="flex items-center gap-2 text-gray-400">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                  </svg>
                  <span class="text-xs">{{ item.no_telepon }}</span>
                </div>
              </div>

              <!-- Informasi Kamar -->
              <div class="bg-gray-700/30 rounded-lg p-2 space-y-1">
                <div class="flex items-center justify-between text-xs">
                  <span class="text-gray-400">Tipe Kamar</span>
                  <span class="text-white font-medium">{{ item.nama_tipe_kamar || '-' }}</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                  <span class="text-gray-400">Nomor Kamar</span>
                  <span class="text-white font-mono">{{ item.nomor_kamar || '-' }}</span>
                </div>
              </div>

              <!-- Tanggal Check In/Out -->
              <div class="grid grid-cols-2 gap-2">
                <div class="flex items-center gap-2 text-gray-400">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                  </svg>
                  <div>
                    <p class="text-xs text-gray-500">Check In</p>
                    <p class="text-xs">{{ formatDate(item.tgl_check_in) }}</p>
                  </div>
                </div>
                <div class="flex items-center gap-2 text-gray-400">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                  </svg>
                  <div>
                    <p class="text-xs text-gray-500">Check Out</p>
                    <p class="text-xs">{{ formatDate(item.tgl_check_out) }}</p>
                  </div>
                </div>
              </div>

              <!-- Detail Biaya -->
              <div class="pt-2 border-t border-gray-700">
                <div class="flex justify-between items-center text-sm">
                  <span class="text-gray-400">Harga Kamar</span>
                  <span class="text-white font-medium">Rp {{ formatPrice(item.total_harga) }}</span>
                </div>
                <div v-if="item.total_denda > 0" class="flex justify-between items-center text-sm mt-1">
                  <span class="text-gray-400">Denda</span>
                  <span class="text-red-400 font-medium">+ Rp {{ formatPrice(item.total_denda) }}</span>
                </div>
                <div class="flex justify-between items-center pt-2 mt-1 border-t border-gray-700/50">
                  <span class="text-gray-300 text-sm font-semibold">Total</span>
                  <span class="text-green-400 font-bold text-base">Rp {{ formatPrice((item.total_harga || 0) + (item.total_denda || 0)) }}</span>
                </div>
              </div>

              <!-- Footer Card - Hanya Tanggal tanpa jam -->
              <div class="flex justify-between items-center pt-1">
                <div class="flex items-center gap-1 text-gray-500 text-xs">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                  </svg>
                  {{ formatDate(item.tgl_pemesanan) }}
                </div>
                <div class="flex items-center gap-1">
                  <span class="text-gray-500 text-xs">ID: {{ item.id_pemesanan }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="!loading && filteredLaporanWithDenda.length === 0" class="text-center py-12 bg-gray-800/30 rounded-xl border border-gray-700">
          <svg class="w-16 h-16 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
          <p class="text-gray-400">Tidak ada data transaksi</p>
          <p class="text-gray-500 text-sm mt-1">Coba ubah filter atau periode tanggal</p>
        </div>
      </div>
    </main>

    <!-- Modal Detail Pemesanan -->
    <div v-if="selectedPemesanan" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm" @click.self="closeModal">
      <div class="bg-gray-800 rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto border border-gray-700">
        <!-- Header Modal -->
        <div class="sticky top-0 bg-gray-800 border-b border-gray-700 px-6 py-4 flex justify-between items-center">
          <div>
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
              <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
              Detail Pemesanan
            </h2>
            <p class="text-gray-400 text-sm mt-1">{{ selectedPemesanan.nomor_pemesanan }}</p>
          </div>
          <button @click="closeModal" class="text-gray-400 hover:text-white transition p-2 hover:bg-gray-700 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>

        <!-- Content Modal - Hapus jam -->
        <div class="p-6 space-y-6">
          <!-- Informasi Tamu -->
          <div class="bg-gray-700/30 rounded-xl p-4">
            <h3 class="text-lg font-semibold text-white mb-3 flex items-center gap-2">
              <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
              Informasi Tamu
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-gray-400 text-xs">Nama Lengkap</label>
                <p class="text-white font-medium">{{ selectedPemesanan.nama_pemesanan }}</p>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Email</label>
                <p class="text-white">{{ selectedPemesanan.email || '-' }}</p>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Nomor Telepon</label>
                <p class="text-white">{{ selectedPemesanan.no_telepon || '-' }}</p>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Alamat</label>
                <p class="text-white">{{ selectedPemesanan.alamat || '-' }}</p>
              </div>
            </div>
          </div>

          <!-- Informasi Kamar -->
          <div class="bg-gray-700/30 rounded-xl p-4">
            <h3 class="text-lg font-semibold text-white mb-3 flex items-center gap-2">
              <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
              </svg>
              Detail Kamar
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-gray-400 text-xs">Nomor Kamar</label>
                <p class="text-white font-medium font-mono">{{ selectedPemesanan.nomor_kamar || '-' }}</p>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Tipe Kamar</label>
                <p class="text-white">{{ selectedPemesanan.nama_tipe_kamar || '-' }}</p>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Harga per Malam</label>
                <p class="text-green-400 font-semibold">Rp {{ formatPrice(selectedPemesanan.harga_per_malam) }}</p>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Lama Menginap</label>
                <p class="text-white">{{ selectedPemesanan.lama_menginap || hitungLamaMenginap(selectedPemesanan.tgl_check_in, selectedPemesanan.tgl_check_out) }} malam</p>
              </div>
            </div>
          </div>

          <!-- Informasi Pemesanan - Hanya tanggal tanpa jam -->
          <div class="bg-gray-700/30 rounded-xl p-4">
            <h3 class="text-lg font-semibold text-white mb-3 flex items-center gap-2">
              <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              Detail Pemesanan & Pembayaran
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-gray-400 text-xs">Tanggal Check In</label>
                <p class="text-white">{{ formatDate(selectedPemesanan.tgl_check_in) }}</p>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Tanggal Check Out</label>
                <p class="text-white">{{ formatDate(selectedPemesanan.tgl_check_out) }}</p>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Tanggal Pemesanan</label>
                <p class="text-white">{{ formatDate(selectedPemesanan.tgl_pemesanan) }}</p>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Status Pemesanan</label>
                <span :class="getStatusClass(selectedPemesanan.status_pemesanan)" class="text-xs px-2 py-1 rounded-full inline-block">
                  {{ getStatusText(selectedPemesanan.status_pemesanan) }}
                </span>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Metode Pembayaran</label>
                <p class="text-white">{{ selectedPemesanan.metode_pembayaran === 'tunai' ? 'Tunai' : 'Transfer Bank' }}</p>
              </div>
              <div>
                <label class="text-gray-400 text-xs">Status Pembayaran</label>
                <p class="text-white">{{ selectedPemesanan.status_pembayaran || 'Belum Dibayar' }}</p>
              </div>
            </div>
          </div>

          <!-- Rincian Biaya -->
          <div class="bg-gradient-to-r from-green-900/20 to-emerald-900/20 rounded-xl p-4 border border-green-800/30">
            <h3 class="text-lg font-semibold text-white mb-3 flex items-center gap-2">
              <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              Rincian Biaya
            </h3>
            <div class="space-y-2">
              <div class="flex justify-between items-center py-2 border-b border-gray-700">
                <span class="text-gray-300">Harga Kamar ({{ selectedPemesanan.lama_menginap || hitungLamaMenginap(selectedPemesanan.tgl_check_in, selectedPemesanan.tgl_check_out) }} malam)</span>
                <span class="text-white font-medium">Rp {{ formatPrice(selectedPemesanan.total_harga) }}</span>
              </div>
              <div v-if="selectedPemesanan.total_denda > 0" class="flex justify-between items-center py-2 border-b border-gray-700">
                <span class="text-gray-300">Denda Keterlambatan</span>
                <span class="text-red-400 font-medium">+ Rp {{ formatPrice(selectedPemesanan.total_denda) }}</span>
              </div>
              <div class="flex justify-between items-center pt-3 mt-2 border-t-2 border-green-800">
                <span class="text-white font-bold text-lg">Total Bayar</span>
                <span class="text-green-400 font-bold text-xl">
                  Rp {{ formatPrice((selectedPemesanan.total_harga || 0) + (selectedPemesanan.total_denda || 0)) }}
                </span>
              </div>
            </div>
          </div>

          <!-- Catatan -->
          <div v-if="selectedPemesanan.catatan" class="bg-yellow-900/20 rounded-xl p-4 border border-yellow-800/30">
            <h3 class="text-sm font-semibold text-yellow-400 mb-2 flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
              </svg>
              Catatan
            </h3>
            <p class="text-yellow-200 text-sm">{{ selectedPemesanan.catatan }}</p>
          </div>
        </div>

        <!-- Footer Modal -->
        <div class="sticky bottom-0 bg-gray-800 border-t border-gray-700 px-6 py-4 flex justify-end">
          <button 
            @click="closeModal" 
            class="px-6 py-2 bg-gray-700 text-gray-300 rounded-xl hover:bg-gray-600 transition-all duration-200"
          >
            Tutup
          </button>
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

// State
const showDropdown = ref(false)
const loading = ref(false)
const downloading = ref(false)
const pemesananList = ref([])
const filterStartDate = ref('')
const filterEndDate = ref('')
const filterStatus = ref('')
const searchQuery = ref('')
const selectedPemesanan = ref(null)

// Helper functions
const hitungLamaMenginap = (checkIn, checkOut) => {
  if (!checkIn || !checkOut) return 0
  const start = new Date(checkIn)
  const end = new Date(checkOut)
  const diffTime = Math.abs(end - start)
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
  return diffDays
}

const hitungDendaPemesanan = (pesanan) => {
  if (!pesanan || !pesanan.tgl_check_out) return 0
  if (pesanan.denda_sudah_dibayar) return 0
  
  const now = new Date()
  const batasCheckOut = new Date(pesanan.tgl_check_out)
  batasCheckOut.setHours(12, 0, 0, 0)
  
  if (now > batasCheckOut) {
    const selisihMs = now - batasCheckOut
    const jamTelat = Math.ceil(selisihMs / (1000 * 60 * 60))
    if (jamTelat > 0) return jamTelat * 50000
  }
  return 0
}

// Data dengan denda dan informasi lengkap
const pemesananWithDenda = computed(() => {
  return pemesananList.value.map(item => {
    return {
      ...item,
      total_denda: hitungDendaPemesanan(item),
      lama_menginap: hitungLamaMenginap(item.tgl_check_in, item.tgl_check_out),
      no_telepon: item.no_telepon || item.user?.no_telepon || '-',
      email: item.email || item.user?.email || '-',
      alamat: item.alamat || item.user?.alamat || '-',
      nomor_kamar: item.nomor_kamar || item.kamar?.nomor_kamar || '-',
      nama_tipe_kamar: item.nama_tipe_kamar || item.tipe_kamar?.nama_tipe_kamar || item.tipe_kamar || '-',
      harga_per_malam: item.harga_per_malam || item.harga || 0
    }
  })
})

// Filter data
const filteredLaporanWithDenda = computed(() => {
  let filtered = [...pemesananWithDenda.value]
  
  if (filterStatus.value) {
    filtered = filtered.filter(item => item.status_pemesanan === filterStatus.value)
  }
  
  if (filterStartDate.value) {
    filtered = filtered.filter(item => item.tgl_pemesanan >= filterStartDate.value)
  }
  if (filterEndDate.value) {
    filtered = filtered.filter(item => item.tgl_pemesanan <= filterEndDate.value)
  }
  
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(item => 
      item.nama_pemesanan?.toLowerCase().includes(query) ||
      item.nomor_pemesanan?.toLowerCase().includes(query) ||
      item.id_pemesanan?.toString().includes(query)
    )
  }
  
  return filtered.sort((a, b) => new Date(b.tgl_pemesanan) - new Date(a.tgl_pemesanan))
})

// Stats
const stats = computed(() => {
  const data = filteredLaporanWithDenda.value
  const totalPendapatan = data.reduce((sum, item) => sum + (item.total_harga || 0), 0)
  const totalDenda = data.reduce((sum, item) => sum + (item.total_denda || 0), 0)
  
  return {
    totalPemesanan: data.length,
    totalPendapatan: totalPendapatan,
    totalDenda: totalDenda,
    pendapatanBersih: totalPendapatan + totalDenda
  }
})

// Format functions
const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  return `http://localhost:8000/${fotoPath}`
}

const formatPrice = (price) => {
  if (!price || price === 0) return '0'
  return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
}

const formatDate = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  })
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

const getStatusClass = (status) => {
  const classes = {
    'baru': 'bg-yellow-900/50 text-yellow-400',
    'diverifikasi': 'bg-blue-900/50 text-blue-400',
    'check_in': 'bg-green-900/50 text-green-400',
    'check_out': 'bg-gray-700 text-gray-400',
    'dibatalkan': 'bg-red-900/50 text-red-400'
  }
  return classes[status] || 'bg-gray-700 text-gray-400'
}

const getStatusDot = (status) => {
  const dots = {
    'baru': 'bg-yellow-400',
    'diverifikasi': 'bg-blue-400',
    'check_in': 'bg-green-400',
    'check_out': 'bg-gray-400',
    'dibatalkan': 'bg-red-400'
  }
  return dots[status] || 'bg-gray-400'
}

const resetFilter = () => {
  filterStartDate.value = ''
  filterEndDate.value = ''
  filterStatus.value = ''
  searchQuery.value = ''
}

const showDetail = (item) => {
  selectedPemesanan.value = {
    ...item,
    total_denda: hitungDendaPemesanan(item),
    lama_menginap: hitungLamaMenginap(item.tgl_check_in, item.tgl_check_out)
  }
}

const closeModal = () => {
  selectedPemesanan.value = null
}

// Download PDF
const downloadPDF = async () => {
  if (downloading.value) return
  downloading.value = true
  
  try {
    const html2pdfModule = await import('html2pdf.js')
    const html2pdf = html2pdfModule.default
    
    const element = document.getElementById('laporan-content')
    if (!element) throw new Error('Element not found')
    
    const filterElements = document.querySelectorAll('.no-print')
    filterElements.forEach(el => el.style.display = 'none')
    
    const options = {
      margin: [0.5, 0.5, 0.5, 0.5],
      filename: `Laporan_Transaksi_${new Date().toLocaleDateString('id-ID').replace(/\//g, '-')}.pdf`,
      image: { type: 'jpeg', quality: 0.98 },
      html2canvas: { scale: 2, useCORS: true, logging: false },
      jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    }
    
    await html2pdf().set(options).from(element).save()
    filterElements.forEach(el => el.style.display = '')
    
  } catch (error) {
    console.error('PDF error:', error)
    alert('Gagal download PDF: ' + (error.message || 'Terjadi kesalahan'))
    const filterElements = document.querySelectorAll('.no-print')
    filterElements.forEach(el => el.style.display = '')
  } finally {
    downloading.value = false
  }
}

// Fetch data pemesanan dari database
const fetchData = async () => {
  loading.value = true
  try {
    const response = await $fetch('http://localhost:8000/api/pemesanan', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    
    pemesananList.value = response || []
    
  } catch (err) {
    console.error('Error fetching data:', err)
    pemesananList.value = []
  } finally {
    loading.value = false
  }
}

const logout = () => {
  useCookie('token').value = null
  useCookie('user').value = null
  useState('user').value = null
  router.push('/login')
}

const handleClickOutside = (event) => {
  if (showDropdown.value && !event.target.closest('.relative')) {
    showDropdown.value = false
  }
}

onMounted(async () => {
  await fetchData()
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

<style scoped>
@media print {
  .no-print {
    display: none !important;
  }
}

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
</style>