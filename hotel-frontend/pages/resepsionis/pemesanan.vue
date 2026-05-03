<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-gray-800/95 to-gray-900/95 backdrop-blur-sm shadow-lg border-b border-gray-700 sticky top-0 z-40">
      <div class="px-6 py-3 flex justify-between items-center">
        <div class="flex items-center gap-3">
          <h1 class="text-xl font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">Resepsionis</h1>
        </div>
        
        <div class="flex items-center gap-6">
          <div class="flex gap-2">
            <NuxtLink to="/resepsionis/dashboard" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">Dashboard</NuxtLink>
            <NuxtLink to="/resepsionis/tamu" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">Data Tamu</NuxtLink>
            <NuxtLink to="/resepsionis/pemesanan" class="px-4 py-2 rounded-lg transition-all duration-200 bg-gradient-to-r from-green-600 to-green-700 text-white shadow-lg">Pemesanan</NuxtLink>
            <NuxtLink to="/resepsionis/laporan" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">Laporan</NuxtLink>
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

    <main class="p-6">
      <div class="max-w-full mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
          <div>
            <h1 class="text-2xl font-bold text-white">Data Pemesanan</h1>
            <p class="text-gray-400 text-sm mt-1">Kelola semua pemesanan hotel</p>
          </div>
          
          <div class="flex gap-3">
            <button 
              @click="openTambahPemesananModal"
              class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-5 py-2.5 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-200 flex items-center gap-2 shadow-lg"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              Tambah Pemesanan
            </button>
            
            <button 
              @click="startScan"
              class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-5 py-2.5 rounded-xl hover:from-purple-700 hover:to-purple-800 transition-all duration-200 flex items-center gap-2 shadow-lg"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
              </svg>
              Scan QR Code
            </button>
          </div>
        </div>

        <!-- Filter Section -->
        <div class="mb-6">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </div>
              <input 
                v-model="searchPemesanan" 
                type="text" 
                placeholder="Cari nama atau nomor pesanan..." 
                class="w-full pl-10 pr-4 py-2.5 bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
              >
            </div>
            
            <select v-model="filterStatusPemesanan" class="w-full px-4 py-2.5 bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500 cursor-pointer">
              <option value="">Semua Status Pesanan</option>
              <option value="baru">Baru</option>
              <option value="diverifikasi">Diverifikasi</option>
              <option value="check_in">Check In</option>
              <option value="check_out">Check Out</option>
            </select>
            
            <select v-model="filterStatusPembayaran" class="w-full px-4 py-2.5 bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500 cursor-pointer">
              <option value="">Semua Status Bayar</option>
              <option value="pending">Pending</option>
              <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
              <option value="lunas">Lunas</option>
              <option value="dibatalkan">Dibatalkan</option>
            </select>
            
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
              </div>
              <input 
                type="date" 
                v-model="filterTanggal" 
                class="w-full pl-10 pr-4 py-2.5 bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500 cursor-pointer"
              >
            </div>
          </div>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="text-center py-12">
          <div class="inline-block animate-spin rounded-full h-10 w-10 border-b-2 border-green-500"></div>
          <p class="text-gray-400 mt-3">Memuat data pemesanan...</p>
        </div>

        <!-- Tabel -->
        <div v-else-if="filteredPemesanan.length > 0" class="bg-gray-800/50 backdrop-blur-sm rounded-2xl border border-gray-700 overflow-hidden shadow-xl">
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead>
                <tr class="border-b border-gray-700 bg-gray-800/80">
                  <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">No. Pesanan</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Tamu</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Kamar</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Check In</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Check Out</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Total</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Denda</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-700">
                <tr v-for="item in filteredPemesanan" :key="item.id_pemesanan" class="hover:bg-gray-700/30 transition-colors duration-200">
                  <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                      <span class="text-xs font-mono text-gray-300 bg-gray-700 px-2 py-1 rounded-lg">{{ item.nomor_pemesanan }}</span>
                      <span :class="getStatusBayarClass(item.status_pembayaran)" class="text-xs px-2 py-0.5 rounded-full">
                        {{ getStatusBayarText(item.status_pembayaran) }}
                      </span>
                    </div>
                  </td>
                  <td class="px-4 py-3">
                    <div>
                      <p class="text-sm font-medium text-white">{{ item.nama_pemesanan }}</p>
                      <p class="text-xs text-gray-500">{{ item.no_telepon_pemesan || '-' }}</p>
                    </div>
                  </td>
                  <td class="px-4 py-3">
                    <div v-if="item.nomor_kamar" class="flex flex-col">
                      <span class="text-sm font-bold text-green-400">Kamar {{ item.nomor_kamar }}</span>
                      <span class="text-xs text-gray-500">{{ item.tipe_kamar?.nama_tipe_kamar || item.tipe_kamar?.nama_tipe || '-' }}</span>
                    </div>
                    <span v-else class="text-xs text-gray-500">-</span>
                  </td>
                  <td class="px-4 py-3">
                    <div class="text-sm text-gray-300">{{ formatTanggal(item.tgl_check_in) }}</div>
                    <div class="text-xs text-gray-600">14:00 WIB</div>
                  </td>
                  <td class="px-4 py-3">
                    <div class="text-sm text-gray-300">{{ formatTanggal(item.tgl_check_out) }}</div>
                    <div class="text-xs text-gray-600">12:00 WIB</div>
                  </td>
                  <td class="px-4 py-3">
                    <div class="text-sm font-semibold text-white">Rp {{ formatPrice(item.total_harga) }}</div>
                  </td>
                  <!-- KOLOM DENDA -->
                  <td class="px-4 py-3">
                    <div v-if="item.denda_sudah_dibayar" class="flex flex-col gap-0.5">
                      <span class="text-xs text-green-400 font-medium">✓ Lunas</span>
                      <span class="text-xs text-gray-500">Rp 0</span>
                    </div>
                    <div v-else class="text-sm font-semibold" :class="item.total_denda > 0 ? 'text-red-400' : 'text-white'">
                      Rp {{ formatPrice(item.total_denda || 0) }}
                    </div>
                  </td>
                  <td class="px-4 py-3">
                    <span :class="getStatusClass(item.status_pemesanan)" class="text-xs px-2 py-1 rounded-full inline-block">
                      {{ getStatusText(item.status_pemesanan) }}
                    </span>
                  </td>
                  <td class="px-4 py-3">
                    <div class="flex gap-2">
                      <button @click="openDetailModal(item)" class="px-3 py-1.5 bg-green-600/20 text-green-400 rounded-lg hover:bg-green-600 hover:text-white transition text-xs font-medium">
                        Detail
                      </button>
                      <button 
                        v-if="item.metode_pembayaran === 'transfer' && item.bukti_transfer"
                        @click="lihatBuktiTransferCard(item.bukti_transfer)" 
                        class="px-3 py-1.5 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition text-xs"
                      >
                        Bukti
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div v-else class="text-center py-16 bg-gray-800/50 backdrop-blur-sm rounded-2xl border border-gray-700">
          <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-gray-800/50 flex items-center justify-center">
            <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
          </div>
          <p class="text-gray-400 text-lg">Tidak ada data pemesanan</p>
          <p class="text-gray-500 text-sm mt-1">Belum ada pemesanan yang terdaftar</p>
        </div>
      </div>
    </main>

    <!-- MODAL TAMBAH PEMESANAN (WALK-IN) -->
    <div v-if="showTambahModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-gray-800/95 backdrop-blur-md rounded-2xl w-full max-w-md max-h-[90vh] overflow-y-auto border border-gray-700 shadow-2xl">
        <div class="sticky top-0 bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-3 rounded-t-2xl flex justify-between items-center">
          <h3 class="text-white font-semibold flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Pemesanan Baru (Walk-in)
          </h3>
          <button @click="showTambahModal = false" class="text-white/70 hover:text-white text-2xl leading-none">&times;</button>
        </div>
        
        <div class="p-4 space-y-4">
          <div>
            <label class="text-gray-400 text-sm block mb-1">Pilih Tamu</label>
            <select v-model="formTambah.id_user" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
              <option value="">-- Pilih Tamu --</option>
              <option v-for="tamu in daftarTamu" :key="tamu.id_user" :value="tamu.id_user">
                {{ tamu.nama_user }} - {{ tamu.email }}
              </option>
            </select>
            <p class="text-gray-500 text-xs mt-1">Jika tamu belum punya akun, buat akun dulu di menu Data Tamu</p>
          </div>
          
          <div>
            <label class="text-gray-400 text-sm block mb-1">Tipe Kamar</label>
            <select v-model="formTambah.id_tipe_kamar" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
              <option value="">-- Pilih Tipe Kamar --</option>
              <option v-for="tipe in daftarTipeKamar" :key="tipe.id_tipe_kamar" :value="tipe.id_tipe_kamar">
                {{ tipe.nama_tipe }} - Rp {{ formatPrice(tipe.harga) }}
              </option>
            </select>
          </div>
          
          <div>
            <label class="text-gray-400 text-sm block mb-1">Pilih Kamar</label>
            <select v-model="formTambah.id_kamar" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
              <option value="">-- Pilih Kamar --</option>
              <option v-for="kamar in kamarTersediaByTipe" :key="kamar.id_kamar" :value="kamar.id_kamar">
                Kamar {{ kamar.nomor_kamar }} - {{ kamar.status_kamar }}
              </option>
            </select>
            <p v-if="kamarTersediaByTipe.length === 0 && formTambah.id_tipe_kamar" class="text-yellow-400 text-xs mt-1">
              ⚠️ Tidak ada kamar tersedia untuk tipe ini
            </p>
          </div>
          
          <div>
            <label class="text-gray-400 text-sm block mb-1">Jumlah Kamar</label>
            <input type="number" v-model="formTambah.jumlah_kamar" min="1" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
          </div>
          
          <div>
            <label class="text-gray-400 text-sm block mb-1">Tanggal Check In</label>
            <input type="date" v-model="formTambah.tgl_check_in" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
          </div>
          
          <div>
            <label class="text-gray-400 text-sm block mb-1">Tanggal Check Out</label>
            <input type="date" v-model="formTambah.tgl_check_out" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
          </div>
          
          <div>
            <label class="text-gray-400 text-sm block mb-1">Metode Pembayaran</label>
            <select v-model="formTambah.metode_pembayaran" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
              <option value="tunai">Tunai</option>
              <option value="transfer">Transfer</option>
            </select>
          </div>
          
          <div>
            <label class="text-gray-400 text-sm block mb-1">Status Pembayaran</label>
            <select v-model="formTambah.status_pembayaran" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
              <option value="lunas">Lunas</option>
              <option value="pending">Pending</option>
            </select>
          </div>
          
          <div>
            <label class="text-gray-400 text-sm block mb-1">Total Harga</label>
            <input type="text" v-model="formTambah.total_harga_display" readonly class="w-full px-3 py-2 bg-gray-700/50 border border-gray-600 rounded-lg text-white font-semibold">
          </div>
          
          <div class="flex gap-3 pt-2">
            <button @click="showTambahModal = false" class="flex-1 py-2 bg-gray-700 text-white rounded-xl hover:bg-gray-600 transition">Batal</button>
            <button @click="simpanPemesananWalkIn" :disabled="saving" class="flex-1 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 disabled:opacity-50 transition">
              {{ saving ? 'Menyimpan...' : 'Simpan Pemesanan' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Scanner Kamera -->
    <div v-if="showScanner" class="fixed inset-0 bg-black/95 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-gray-800/90 backdrop-blur-md rounded-2xl w-full max-w-md max-h-[85vh] overflow-y-auto border border-gray-700 shadow-2xl">
        <div class="sticky top-0 bg-gray-800/95 backdrop-blur-sm px-4 py-3 border-b border-gray-700 flex justify-between items-center rounded-t-2xl">
          <h3 class="text-white font-semibold flex items-center gap-2">
            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
            </svg>
            Scan QR Code
          </h3>
          <button @click="stopScan" class="text-gray-400 hover:text-white text-2xl leading-none">&times;</button>
        </div>
        
        <div class="p-4">
          <div class="relative bg-black rounded-xl overflow-hidden" style="min-height: 300px;">
            <div id="qr-reader" class="w-full"></div>
            <div class="absolute inset-0 border-2 border-green-500 rounded-xl pointer-events-none"></div>
            <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-0.5 bg-green-500/50"></div>
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
              <div class="w-48 h-48 border-2 border-white/20 rounded-lg"></div>
            </div>
          </div>
          
          <div class="mt-3 text-center">
            <p class="text-gray-400 text-xs">Arahkan kamera ke QR Code / Barcode pemesanan</p>
            <p class="text-yellow-400 text-xs mt-1 flex items-center justify-center gap-1">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              Pastikan QR code terlihat jelas dan pencahayaan cukup
            </p>
          </div>
          
          <div class="mt-4 pt-3 border-t border-gray-700">
            <p class="text-gray-400 text-xs mb-2 flex items-center gap-1">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
              </svg>
              Atau masukkan kode pesanan manual:
            </p>
            <div class="flex gap-2">
              <input 
                v-model="manualKodePesanan" 
                type="text" 
                placeholder="Contoh: BOOK-20260422-9917"
                class="flex-1 px-3 py-2 bg-gray-700 border border-gray-600 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                @keyup.enter="cariPesananManual"
              >
              <button @click="cariPesananManual" class="bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700 transition text-sm font-medium">Cari</button>
            </div>
          </div>
          
          <button @click="stopScan" class="w-full mt-4 bg-red-600 text-white py-2.5 rounded-xl hover:bg-red-700 transition font-medium">Tutup Kamera</button>
        </div>
      </div>
    </div>

    <!-- MODAL STRUK -->
    <div v-if="showStrukModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="closeStrukModal">
      <div class="relative w-full max-w-[340px]">
        <div class="flex justify-end mb-2 no-print">
          <button @click="closeStrukModal" class="bg-red-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-red-700 transition shadow-lg">✕ Tutup</button>
        </div>
        <div class="bg-white rounded-xl shadow-2xl overflow-y-auto max-h-[80vh]" id="struk-modal-content" v-if="strukData">
          <div class="bg-gradient-to-r from-purple-600 to-blue-600 px-4 py-3 text-center">
            <div class="flex justify-center mb-1">
              <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                <span class="text-lg">🏨</span>
              </div>
            </div>
            <h1 class="text-white font-bold text-sm">HOTEL BOOKING</h1>
            <p class="text-white/80 text-[9px]">Bukti Pemesanan Kamar</p>
            <p class="text-white/60 text-[8px] mt-0.5">{{ formatWaktuIndonesia() }}</p>
          </div>
          <div class="p-3 space-y-2">
            <div class="text-center border-b border-gray-200 pb-2">
              <p class="text-gray-500 text-[9px]">Nomor Pemesanan</p>
              <p class="text-xs font-mono font-bold text-purple-700 break-all">{{ strukData.nomor_pemesanan }}</p>
              <p class="text-gray-400 text-[8px] mt-0.5">Simpan nomor ini untuk check-in</p>
            </div>
            <div class="border border-gray-100 rounded-lg p-2 bg-gray-50">
              <p class="text-gray-500 text-[8px] font-semibold mb-1">📋 PEMESAN</p>
              <div class="space-y-0.5 text-[9px]">
                <div class="flex justify-between"><span class="text-gray-400">Nama</span><span class="text-gray-700 font-medium">{{ strukData.nama_pemesanan || '-' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Email</span><span class="text-gray-700">{{ strukData.email_pemesanan || '-' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Telepon</span><span class="text-gray-700">{{ strukData.no_telepon_pemesan || '-' }}</span></div>
              </div>
            </div>
            <div class="border border-gray-100 rounded-lg p-2 bg-gray-50">
              <p class="text-gray-500 text-[8px] font-semibold mb-1">🏠 PESANAN</p>
              <div class="space-y-0.5 text-[9px]">
                <div class="flex justify-between"><span class="text-gray-400">Tipe Kamar</span><span class="text-gray-700">{{ strukData.tipe_kamar?.nama_tipe || '-' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Jumlah</span><span class="text-gray-700">{{ strukData.jumlah_kamar }} kamar</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Check-in</span><span class="text-gray-700">{{ formatTanggal(strukData.tgl_check_in) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Check-out</span><span class="text-gray-700">{{ formatTanggal(strukData.tgl_check_out) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-400">Malam</span><span class="text-gray-700">{{ strukData.jumlah_malam }} malam</span></div>
              </div>
            </div>
            <div class="border border-gray-100 rounded-lg p-2 bg-gray-50">
              <p class="text-gray-500 text-[8px] font-semibold mb-1">💰 BAYAR</p>
              <div class="space-y-0.5 text-[9px]">
                <div class="flex justify-between"><span class="text-gray-400">Metode</span><span class="text-gray-700">{{ strukData.metode_pembayaran === 'tunai' ? 'Tunai' : 'Transfer' }}</span></div>
                <div class="flex justify-between items-center"><span class="text-gray-400">Status</span><span :class="getStatusBayarClass(strukData.status_pembayaran)" class="text-[8px] px-1.5 py-0.5 rounded-full">{{ getStatusBayarText(strukData.status_pembayaran) }}</span></div>
                <div class="flex justify-between pt-1 border-t border-dashed border-gray-200 mt-1"><span class="text-gray-700 font-bold text-[10px]">TOTAL</span><span class="text-purple-700 font-bold text-xs">Rp {{ formatPrice((strukData.total_harga || 0) + (strukData.total_denda || 0)) }}</span></div>
                <div v-if="strukData.total_denda > 0" class="text-red-500 text-[8px] text-center pt-1">⚠️ + Denda Rp {{ formatPrice(strukData.total_denda) }}</div>
              </div>
            </div>
            <div class="flex flex-col items-center pt-1">
              <canvas ref="strukQrCanvas" class="w-16 h-16 mx-auto border rounded-lg p-1 bg-white"></canvas>
              <p class="text-center text-gray-400 text-[7px] mt-1">Scan QR untuk cek pesanan</p>
            </div>
            <div class="text-center pt-1 border-t border-gray-200"><p class="text-gray-500 text-[8px]">Terima kasih telah memesan</p><p class="text-gray-400 text-[7px]">Tunjukkan bukti ini saat check-in</p></div>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL DETAIL PEMESANAN -->
    <div v-if="showDetailModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-gray-800/95 backdrop-blur-md rounded-2xl w-full max-w-md max-h-[90vh] overflow-y-auto border border-gray-700 shadow-2xl">
        <div class="sticky top-0 bg-gradient-to-r from-gray-800 to-gray-800/95 backdrop-blur-sm px-4 py-3 border-b border-gray-700 flex justify-between items-center rounded-t-2xl">
          <h2 class="text-lg font-bold text-white flex items-center gap-2">📋 Detail Pemesanan</h2>
          <button @click="closeDetailModal" class="text-gray-400 hover:text-white text-2xl leading-none">&times;</button>
        </div>

        <div v-if="detailLoading" class="text-center py-8"><div class="animate-spin rounded-full h-6 w-6 border-b-2 border-green-500 mx-auto"></div></div>

        <div v-else class="p-4 space-y-3">
          <div v-if="selectedPemesanan?.nomor_kamar" class="bg-gradient-to-r from-green-600/20 to-green-700/20 rounded-xl p-3 border border-green-500/30">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-gray-400 text-xs">Nomor Kamar</p>
                <p class="text-2xl font-bold text-green-400">{{ selectedPemesanan.nomor_kamar }}</p>
                <p class="text-xs text-gray-500">{{ selectedPemesanan.tipe_kamar?.nama_tipe }}</p>
              </div>
              <div class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center">
                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
              </div>
            </div>
          </div>

          <div class="bg-gray-700/30 rounded-xl p-3">
            <p class="text-gray-400 text-xs mb-1">👤 Pemesan</p>
            <p class="text-white text-sm font-semibold">{{ selectedPemesanan?.nama_pemesanan }}</p>
            <p class="text-gray-400 text-xs mt-1">{{ selectedPemesanan?.no_telepon_pemesan || '-' }}</p>
          </div>

          <div class="bg-gray-700/30 rounded-xl p-3">
            <p class="text-gray-400 text-xs mb-2">📋 Detail Pemesanan</p>
            <div class="grid grid-cols-2 gap-2 text-xs">
              <span class="text-gray-500">Tipe Kamar</span>
              <span class="text-white font-medium">{{ selectedPemesanan?.tipe_kamar?.nama_tipe || '-' }}</span>
              <span class="text-gray-500">Jumlah Kamar</span>
              <span class="text-white">{{ selectedPemesanan?.jumlah_kamar }}</span>
              <span class="text-gray-500">Jumlah Malam</span>
              <span class="text-white">{{ selectedPemesanan?.jumlah_malam }}</span>
              <span class="text-gray-500">Check-in</span>
              <span class="text-white">{{ formatTanggal(selectedPemesanan?.tgl_check_in) }} (14:00)</span>
              <span class="text-gray-500">Check-out</span>
              <span class="text-white">{{ formatTanggal(selectedPemesanan?.tgl_check_out) }} (12:00)</span>
            </div>
          </div>

          <!-- Info Kamar dengan Status -->
          <div v-if="selectedPemesanan?.nomor_kamar" class="bg-gradient-to-r from-green-600/20 to-green-700/20 rounded-xl p-3 border border-green-500/30">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-gray-400 text-xs">Nomor Kamar</p>
                <p class="text-2xl font-bold text-green-400">{{ selectedPemesanan.nomor_kamar }}</p>
                <p class="text-xs text-gray-500">{{ selectedPemesanan.tipe_kamar?.nama_tipe }}</p>
              </div>
              <div class="text-right">
                <p class="text-gray-400 text-xs">Status Kamar</p>
                <span :class="getKamarStatusClass(selectedPemesanan?.kamar?.status_kamar)" class="text-xs px-2 py-1 rounded-full">
                  {{ getKamarStatusText(selectedPemesanan?.kamar?.status_kamar) }}
                </span>
              </div>
            </div>
          </div>

          <!-- =====================================================
               INFORMASI DENDA — DIUPDATE
               ===================================================== -->
          <div v-if="selectedPemesanan?.status_pemesanan === 'check_out'"
               class="rounded-xl p-3 border"
               :class="selectedPemesanan?.denda_sudah_dibayar
                 ? 'bg-green-900/20 border-green-500/30'
                 : (selectedPemesanan?.total_denda > 0 ? 'bg-red-900/20 border-red-500/30' : 'bg-gray-700/30 border-gray-600/30')"
          >
            <!-- Header info denda -->
            <p class="text-xs mb-2 flex items-center gap-2"
               :class="selectedPemesanan?.denda_sudah_dibayar ? 'text-green-400' : (selectedPemesanan?.total_denda > 0 ? 'text-red-400' : 'text-gray-400')"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              INFORMASI DENDA
            </p>

            <div class="space-y-2 text-sm">
              <!-- Sudah dibayar -->
              <template v-if="selectedPemesanan?.denda_sudah_dibayar">
                <div class="flex justify-between items-center">
                  <span class="text-gray-400">Total Denda</span>
                  <span class="text-gray-400 line-through text-xs">
                    Rp {{ formatPrice(selectedPemesanan?.denda_check_out || 0) }}
                  </span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-gray-400">Status Denda</span>
                  <span class="text-green-400 font-semibold flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Sudah Dilunasi
                  </span>
                </div>
                <div v-if="selectedPemesanan?.jam_telat_check_out > 0" class="flex justify-between items-center">
                  <span class="text-gray-400">Keterlambatan</span>
                  <span class="text-gray-400">{{ selectedPemesanan?.jam_telat_check_out }} jam</span>
                </div>
              </template>

              <!-- Ada denda belum dibayar -->
              <template v-else-if="selectedPemesanan?.total_denda > 0">
                <div class="flex justify-between items-center">
                  <span class="text-gray-400">Total Denda</span>
                  <span class="text-red-400 font-bold">Rp {{ formatPrice(selectedPemesanan?.total_denda) }}</span>
                </div>
                <div class="flex justify-between items-center" v-if="selectedPemesanan?.jam_telat_check_out > 0">
                  <span class="text-gray-400">Keterlambatan</span>
                  <span class="text-yellow-400">{{ selectedPemesanan?.jam_telat_check_out }} jam</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-gray-400">Status Denda</span>
                  <span class="text-red-400">Belum Dibayar</span>
                </div>
              </template>

              <!-- Checkout tepat waktu -->
              <template v-else>
                <div class="flex justify-between items-center">
                  <span class="text-gray-400">Total Denda</span>
                  <span class="text-white">Rp 0</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-gray-400">Status Denda</span>
                  <span class="text-green-400">Tepat Waktu</span>
                </div>
              </template>
            </div>
          </div>

          <!-- Tombol Bersihkan Kamar -->
          <div v-if="selectedPemesanan?.kamar?.status_kamar === 'kotor'" class="mt-3">
            <button 
              @click="bersihkanKamar"
              :disabled="cleaningLoading"
              class="w-full py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition text-sm font-medium flex items-center justify-center gap-2"
            >
              <svg v-if="cleaningLoading" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
              </svg>
              <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
              {{ cleaningLoading ? 'Membersihkan...' : 'Selesai Dibersihkan' }}
            </button>
          </div>

          <div class="grid grid-cols-2 gap-2">
            <div class="bg-gray-700/30 rounded-xl p-2 text-center">
              <p class="text-gray-500 text-xs">Status Pesanan</p>
              <span :class="getStatusClass(selectedPemesanan?.status_pemesanan)" class="text-xs px-2 py-0.5 rounded-full inline-block mt-1">
                {{ getStatusText(selectedPemesanan?.status_pemesanan) }}
              </span>
            </div>
            <div class="bg-gray-700/30 rounded-xl p-2 text-center">
              <p class="text-gray-500 text-xs">Status Bayar</p>
              <span :class="getStatusBayarClass(selectedPemesanan?.status_pembayaran)" class="text-xs px-2 py-0.5 rounded-full inline-block mt-1">
                {{ getStatusBayarText(selectedPemesanan?.status_pembayaran) }}
              </span>
            </div>
          </div>

          <!-- Ubah Status & Tombol Aksi -->
          <div class="border-t border-gray-700 pt-3 mt-2">
            <p class="text-gray-400 text-xs mb-2">⚙️ Ubah Status</p>
            <div class="flex gap-2 mb-3">
              <div class="flex-1">
                <label class="text-gray-500 text-xs mb-1 block">Status Pesanan</label>
                <select v-model="selectedStatus" class="w-full px-2 py-1.5 bg-gray-700 border border-gray-600 rounded-lg text-white text-xs focus:outline-none focus:ring-2 focus:ring-yellow-500">
                  <option value="baru">Baru</option>
                  <option value="diverifikasi">Diverifikasi</option>
                  <option value="check_out">Check Out</option>
                </select>
              </div>
              <div class="flex-1">
                <label class="text-gray-500 text-xs mb-1 block">Status Bayar</label>
                <select v-model="selectedStatusBayar" class="w-full px-2 py-1.5 bg-gray-700 border border-gray-600 rounded-lg text-white text-xs focus:outline-none focus:ring-2 focus:ring-purple-500">
                  <option value="pending">Pending</option>
                  <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
                  <option value="lunas">Lunas</option>
                  <option value="dibatalkan">Dibatalkan</option>
                </select>
              </div>
            </div>
            
            <!-- =====================================================
                 TOMBOL AKSI — DIUPDATE (logika denda_sudah_dibayar)
                 ===================================================== -->
            <div class="flex gap-2">

              <!-- 1. Denda sudah dibayar → label hijau (tidak ada tombol bayar) -->
              <div
                v-if="selectedPemesanan?.denda_sudah_dibayar"
                class="flex-1 py-2 bg-green-900/30 text-green-400 rounded-xl text-sm font-medium text-center border border-green-500/30 flex items-center justify-center gap-1"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Denda sudah dilunasi
              </div>

              <!-- 2. Ada denda dan BELUM dibayar → tombol bayar denda -->
              <button
                v-else-if="selectedPemesanan?.total_denda > 0"
                @click="bayarDenda"
                :disabled="bayarDendaLoading"
                class="flex-1 py-2 bg-yellow-600 text-white rounded-xl hover:bg-yellow-700 transition text-sm font-medium flex items-center justify-center gap-2 disabled:opacity-50"
              >
                <svg v-if="bayarDendaLoading" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ bayarDendaLoading ? 'Memproses...' : 'Bayar Denda Rp ' + formatPrice(selectedPemesanan?.total_denda) }}
              </button>

              <!-- 3. Tidak ada denda → tombol simpan perubahan biasa -->
              <button
                v-else
                @click="updateStatusBoth"
                :disabled="updating"
                class="flex-1 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 disabled:opacity-50 transition text-sm font-medium"
              >
                {{ updating ? 'Memproses...' : 'Simpan Perubahan' }}
              </button>

              <!-- Tombol CHECK IN -->
              <button 
                v-if="selectedStatusBayar === 'lunas' && selectedStatus !== 'check_in' && selectedStatus !== 'check_out'"
                @click="openPilihKamarModal"
                class="flex-1 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition text-sm font-medium flex items-center justify-center gap-1"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                CHECK IN
              </button>

            </div>
            <!-- ===================================================== -->

          </div>
        </div>
      </div>
    </div>

    <!-- MODAL PILIH NOMOR KAMAR -->
    <div v-if="showPilihKamarModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-gray-800/95 backdrop-blur-md rounded-2xl w-full max-w-md border border-gray-700 shadow-2xl">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-3 rounded-t-2xl flex justify-between items-center">
          <h3 class="text-white font-semibold flex items-center gap-2">🏠 Pilih Nomor Kamar</h3>
          <button @click="showPilihKamarModal = false" class="text-white/70 hover:text-white text-2xl leading-none">&times;</button>
        </div>
        
        <div class="p-4">
          <div class="mb-4 p-3 bg-gray-700/30 rounded-xl">
            <p class="text-gray-400 text-xs">Tipe Kamar yang Dipesan</p>
            <p class="text-white font-bold text-lg">{{ selectedPemesanan?.tipe_kamar?.nama_tipe }}</p>
          </div>
          
          <p class="text-gray-400 text-sm mb-3">Pilih nomor kamar yang tersedia:</p>
          
          <div v-if="kamarTersediaLoading" class="text-center py-8">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500 mx-auto"></div>
          </div>
          
          <div v-else-if="daftarKamarTersedia.length > 0" class="grid grid-cols-3 gap-3 mb-4">
            <button
              v-for="kamar in daftarKamarTersedia"
              :key="kamar.id_kamar"
              @click="pilihKamar(kamar)"
              class="py-3 rounded-xl text-center font-bold transition-all duration-200"
              :class="kamarTerpilih === kamar.id_kamar ? 'bg-green-600 text-white ring-2 ring-green-400' : 'bg-gray-700 text-gray-300 hover:bg-gray-600'"
            >
              {{ kamar.nomor_kamar }}
            </button>
          </div>
          
          <div v-else class="text-center py-4 bg-red-900/30 rounded-xl mb-4">
            <p class="text-red-400 text-sm">⚠️ Tidak ada kamar tersedia untuk tipe ini</p>
          </div>
          
          <div class="flex gap-3">
            <button @click="showPilihKamarModal = false" class="flex-1 py-2.5 bg-gray-700 text-gray-300 rounded-xl hover:bg-gray-600 transition">Batal</button>
            <button @click="konfirmasiCheckIn" :disabled="!kamarTerpilih || checkInLoading" class="flex-1 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 disabled:opacity-50 transition font-medium">
              {{ checkInLoading ? 'Memproses...' : 'Konfirmasi Check In' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Html5Qrcode } from 'html5-qrcode'
import { nextTick } from 'vue'
import QRCode from 'qrcode'

definePageMeta({ middleware: 'auth' })

const router = useRouter()
const token = useCookie('token')
const user = useState('user')

// State
const showDropdown = ref(false)
const showDetailModal = ref(false)
const showScanner = ref(false)
const showPilihKamarModal = ref(false)
const showStrukModal = ref(false)
const showTambahModal = ref(false)
const manualKodePesanan = ref('')
const searchPemesanan = ref('')
const filterStatusPemesanan = ref('')
const filterStatusPembayaran = ref('')
const filterTanggal = ref('')
const pemesananList = ref([])
const selectedPemesanan = ref(null)
const selectedStatus = ref('')
const selectedStatusBayar = ref('')
const loading = ref(false)
const detailLoading = ref(false)
const updating = ref(false)
const strukData = ref(null)
const strukQrCanvas = ref(null)
const saving = ref(false)
const bayarDendaLoading = ref(false)

// Data untuk tambah pemesanan
const daftarTamu = ref([])
const daftarTipeKamar = ref([])
const kamarTersediaByTipe = ref([])
const formTambah = reactive({
  id_user: '',
  id_tipe_kamar: '',
  id_kamar: '',
  jumlah_kamar: 1,
  tgl_check_in: new Date().toISOString().split('T')[0],
  tgl_check_out: new Date(Date.now() + 86400000).toISOString().split('T')[0],
  metode_pembayaran: 'tunai',
  status_pembayaran: 'lunas',
  total_harga: 0,
  total_harga_display: 'Rp 0'
})

// Kamar state
const daftarKamarTersedia = ref([])
const kamarTersediaLoading = ref(false)
const kamarTerpilih = ref(null)
const checkInLoading = ref(false)
const cleaningLoading = ref(false)

// Scanner
let html5QrCode = null

// =====================================================
// FUNGSI VALIDASI CHECKOUT & CHECK-IN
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

// Cek apakah sudah waktunya check-in (melewati jam 14:00 WIB pada tanggal check-in)
const canCheckin = (item) => {
  const now = new Date()
  const checkinDate = new Date(item.tgl_check_in)
  
  // Set batas check-in ke jam 14:00 pada tanggal check-in
  checkinDate.setHours(14, 0, 0, 0)
  
  // Bisa check-in jika sudah melewati atau sama dengan batas check-in
  return now >= checkinDate
}

// Hitung sisa waktu sampai bisa check-in (dalam jam)
const getRemainingCheckinTime = (item) => {
  const now = new Date()
  const checkinDate = new Date(item.tgl_check_in)
  checkinDate.setHours(14, 0, 0, 0)
  
  const diffMs = checkinDate - now
  const diffHours = Math.ceil(diffMs / (1000 * 60 * 60))
  return diffHours
}

// Hitung sisa waktu sampai checkout (dalam jam)
const getRemainingCheckoutTime = (item) => {
  const now = new Date()
  const checkoutDate = new Date(item.tgl_check_out)
  checkoutDate.setHours(12, 0, 0, 0)
  
  const diffMs = checkoutDate - now
  const diffHours = Math.ceil(diffMs / (1000 * 60 * 60))
  return diffHours
}

// Format sisa waktu
const formatRemainingTime = (hours) => {
  if (hours <= 0) return 'Sudah waktunya'
  if (hours < 24) return `${hours} jam lagi`
  const days = Math.floor(hours / 24)
  const remainingHours = hours % 24
  if (remainingHours === 0) return `${days} hari lagi`
  return `${days} hari ${remainingHours} jam lagi`
}

// Handle Checkout dengan validasi
const handleCheckoutFromCard = async (item) => {
  if (!canCheckout(item)) {
    const remainingHours = getRemainingCheckoutTime(item)
    alert(`⚠️ Belum waktunya checkout!\n\nWaktu checkout adalah hari ${formatTanggal(item.tgl_check_out)} pukul 12:00 WIB.\n\nSisa waktu: ${formatRemainingTime(remainingHours)}`)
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
    
    await fetchData()
    
    if (showDetailModal.value && selectedPemesanan.value) {
      const detailResponse = await $fetch(`http://localhost:8000/api/pemesanan/${selectedPemesanan.value.id_pemesanan}`, { 
        headers: { Authorization: `Bearer ${token.value}` } 
      })
      selectedPemesanan.value = detailResponse
      selectedStatus.value = detailResponse.status_pemesanan
      selectedStatusBayar.value = detailResponse.status_pembayaran
    }
    
  } catch (err) {
    console.error('Error:', err)
    alert('❌ Gagal checkout: ' + (err.data?.message || err.message))
  } finally {
    checkoutLoading.value = null
  }
}

// Handle Check In dengan validasi
const handleCheckInFromModal = async () => {
  if (!selectedPemesanan.value) return
  
  if (!canCheckin(selectedPemesanan.value)) {
    const remainingHours = getRemainingCheckinTime(selectedPemesanan.value)
    alert(`⚠️ Belum waktunya check-in!\n\nWaktu check-in adalah ${formatTanggal(selectedPemesanan.value.tgl_check_in)} pukul 14:00 WIB.\n\nSisa waktu: ${formatRemainingTime(remainingHours)}`)
    return
  }
  
  // Lanjut ke pemilihan kamar
  await openPilihKamarModal()
}

// =====================================================

// Hitung jumlah malam
const jumlahMalam = computed(() => {
  if (!formTambah.tgl_check_in || !formTambah.tgl_check_out) return 1
  const checkIn = new Date(formTambah.tgl_check_in)
  const checkOut = new Date(formTambah.tgl_check_out)
  const diffTime = Math.abs(checkOut - checkIn)
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
  return diffDays || 1
})

// Watch tipe kamar
watch(() => formTambah.id_tipe_kamar, async (newVal) => {
  if (newVal) {
    const tipe = daftarTipeKamar.value.find(t => t.id_tipe_kamar == newVal)
    if (tipe) {
      formTambah.total_harga = tipe.harga * formTambah.jumlah_kamar * jumlahMalam.value
      formTambah.total_harga_display = `Rp ${formatPrice(formTambah.total_harga)}`
      await fetchKamarTersediaByTipe(newVal)
    }
  } else {
    kamarTersediaByTipe.value = []
    formTambah.total_harga = 0
    formTambah.total_harga_display = 'Rp 0'
  }
})

// Watch jumlah kamar dan tanggal
watch([() => formTambah.jumlah_kamar, () => formTambah.tgl_check_in, () => formTambah.tgl_check_out], async () => {
  if (formTambah.id_tipe_kamar) {
    const tipe = daftarTipeKamar.value.find(t => t.id_tipe_kamar == formTambah.id_tipe_kamar)
    if (tipe) {
      formTambah.total_harga = tipe.harga * formTambah.jumlah_kamar * jumlahMalam.value
      formTambah.total_harga_display = `Rp ${formatPrice(formTambah.total_harga)}`
    }
  }
})

// Bersihkan kamar
const bersihkanKamar = async () => {
  if (!selectedPemesanan.value?.kamar?.id_kamar) {
    alert('Kamar tidak ditemukan')
    return
  }
  
  const confirmed = confirm('🧹 Konfirmasi pembersihan kamar\n\nApakah kamar sudah selesai dibersihkan?')
  if (!confirmed) return
  
  cleaningLoading.value = true
  
  try {
    alert('🧹 Mulai membersihkan kamar...')
    await new Promise(resolve => setTimeout(resolve, 2000))
    
    await $fetch(`http://localhost:8000/api/kamar/${selectedPemesanan.value.kamar.id_kamar}/bersihkan`, {
      method: 'PUT',
      headers: { Authorization: `Bearer ${token.value}` }
    })
    
    alert('✅ Kamar berhasil dibersihkan! Kamar sudah tersedia untuk tamu lain.')
    
    await fetchData()
    
    if (showDetailModal.value && selectedPemesanan.value) {
      const response = await $fetch(`http://localhost:8000/api/pemesanan/${selectedPemesanan.value.id_pemesanan}`, { 
        headers: { Authorization: `Bearer ${token.value}` } 
      })
      selectedPemesanan.value = response
      selectedStatus.value = response.status_pemesanan
      selectedStatusBayar.value = response.status_pembayaran
    }
    
    closeDetailModal()
    
  } catch (err) {
    console.error('Error:', err)
    alert('❌ Gagal membersihkan kamar: ' + (err.data?.message || err.message))
  } finally {
    cleaningLoading.value = false
  }
}

const getKamarStatusText = (status) => {
  const map = {
    'tersedia': 'Tersedia',
    'kotor': 'Kotor (Perlu Dibersihkan)',
    'perbaikan': 'Dalam Perbaikan'
  }
  return map[status] || status
}

const getKamarStatusClass = (status) => {
  const classes = {
    'tersedia': 'bg-green-900/50 text-green-400',
    'kotor': 'bg-yellow-900/50 text-yellow-400',
    'perbaikan': 'bg-red-900/50 text-red-400'
  }
  return classes[status] || 'bg-gray-700 text-gray-400'
}

// Helper functions
const formatWaktuIndonesia = () => {
  const now = new Date()
  return now.toLocaleString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}

const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  return `http://localhost:8000/${fotoPath}`
}

const formatPrice = (price) => {
  if (!price) return '0'
  return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
}

const formatTanggal = (date) => {
  if (!date) return '-'
  const d = new Date(date)
  return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}

const getStatusText = (status) => {
  const map = { 'baru': 'Baru', 'diverifikasi': 'Diverifikasi', 'check_in': 'Check In', 'check_out': 'Check Out', 'dibatalkan': 'Dibatalkan' }
  return map[status] || status
}

const getStatusClass = (status) => {
  const classes = {
    'baru': 'px-2 py-0.5 text-xs rounded-full bg-yellow-900/50 text-yellow-400',
    'diverifikasi': 'px-2 py-0.5 text-xs rounded-full bg-blue-900/50 text-blue-400',
    'check_in': 'px-2 py-0.5 text-xs rounded-full bg-green-900/50 text-green-400',
    'check_out': 'px-2 py-0.5 text-xs rounded-full bg-gray-700 text-gray-400',
    'dibatalkan': 'px-2 py-0.5 text-xs rounded-full bg-red-900/50 text-red-400'
  }
  return classes[status] || 'px-2 py-0.5 text-xs rounded-full bg-gray-700 text-gray-400'
}

const getStatusBayarText = (status) => {
  const map = { 'pending': 'Pending', 'menunggu_verifikasi': 'Menunggu Verifikasi', 'lunas': 'Lunas', 'dibatalkan': 'Dibatalkan' }
  return map[status] || status
}

const getStatusBayarClass = (status) => {
  const classes = {
    'pending': 'px-2 py-0.5 text-xs rounded-full bg-gray-700 text-gray-400',
    'menunggu_verifikasi': 'px-2 py-0.5 text-xs rounded-full bg-yellow-900/50 text-yellow-400',
    'lunas': 'px-2 py-0.5 text-xs rounded-full bg-green-900/50 text-green-400',
    'dibatalkan': 'px-2 py-0.5 text-xs rounded-full bg-red-900/50 text-red-400'
  }
  return classes[status] || 'px-2 py-0.5 text-xs rounded-full bg-gray-700 text-gray-400'
}

// Filter
const filteredPemesanan = computed(() => {
  let filtered = pemesananList.value
  if (searchPemesanan.value) {
    const query = searchPemesanan.value.toLowerCase()
    filtered = filtered.filter(item => item.nomor_pemesanan?.toLowerCase().includes(query) || item.nama_pemesanan?.toLowerCase().includes(query))
  }
  if (filterStatusPemesanan.value) filtered = filtered.filter(item => item.status_pemesanan === filterStatusPemesanan.value)
  if (filterStatusPembayaran.value) filtered = filtered.filter(item => item.status_pembayaran === filterStatusPembayaran.value)
  if (filterTanggal.value) filtered = filtered.filter(item => item.tgl_check_in === filterTanggal.value)
  return filtered
})

// Fetch data pemesanan
const fetchData = async () => {
  loading.value = true
  try {
    const now = new Date()
    const waktuLokal = now.getFullYear() + '-' +
      String(now.getMonth() + 1).padStart(2, '0') + '-' +
      String(now.getDate()).padStart(2, '0') + ' ' +
      String(now.getHours()).padStart(2, '0') + ':' +
      String(now.getMinutes()).padStart(2, '0') + ':' +
      String(now.getSeconds()).padStart(2, '0')
    
    console.log('Waktu lokal dikirim:', waktuLokal)
    
    const response = await $fetch('http://localhost:8000/api/pemesanan', { 
      headers: { Authorization: `Bearer ${token.value}` },
      params: { waktu_client: waktuLokal }
    })
    pemesananList.value = response
  } catch (err) {
    console.error(err)
    pemesananList.value = []
  } finally {
    loading.value = false
  }
}

// Fetch daftar tamu
const fetchDaftarTamu = async () => {
  try {
    const response = await $fetch('http://localhost:8000/api/user', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    daftarTamu.value = response.filter(u => u.role === 'tamu')
  } catch (err) {
    console.error('Gagal ambil tamu:', err)
  }
}

// Fetch daftar tipe kamar
const fetchDaftarTipeKamar = async () => {
  try {
    const response = await $fetch('http://localhost:8000/api/tipe-kamar')
    daftarTipeKamar.value = response
  } catch (err) {
    console.error('Gagal ambil tipe kamar:', err)
  }
}

// Fetch kamar tersedia by tipe
const fetchKamarTersediaByTipe = async (idTipeKamar) => {
  if (!idTipeKamar) return
  
  try {
    const response = await $fetch(`http://localhost:8000/api/kamar/tersedia/${idTipeKamar}`)
    
    if (Array.isArray(response)) {
      kamarTersediaByTipe.value = response
      if (response.length > 0) {
        formTambah.id_kamar = response[0].id_kamar
      } else {
        formTambah.id_kamar = ''
      }
    } else {
      kamarTersediaByTipe.value = []
    }
  } catch (err) {
    console.error('Gagal ambil kamar:', err)
    kamarTersediaByTipe.value = []
  }
}

// Open modal tambah pemesanan
const openTambahPemesananModal = async () => {
  await fetchDaftarTamu()
  await fetchDaftarTipeKamar()
  formTambah.id_user = ''
  formTambah.id_tipe_kamar = ''
  formTambah.id_kamar = ''
  formTambah.jumlah_kamar = 1
  formTambah.tgl_check_in = new Date().toISOString().split('T')[0]
  formTambah.tgl_check_out = new Date(Date.now() + 86400000).toISOString().split('T')[0]
  formTambah.metode_pembayaran = 'tunai'
  formTambah.status_pembayaran = 'lunas'
  formTambah.total_harga = 0
  formTambah.total_harga_display = 'Rp 0'
  kamarTersediaByTipe.value = []
  showTambahModal.value = true
}

// Simpan pemesanan walk-in
const simpanPemesananWalkIn = async () => {
  if (!formTambah.id_user) {
    alert('Pilih tamu terlebih dahulu')
    return
  }
  if (!formTambah.id_tipe_kamar) {
    alert('Pilih tipe kamar terlebih dahulu')
    return
  }
  if (!formTambah.id_kamar) {
    alert('Pilih nomor kamar terlebih dahulu')
    return
  }
  
  saving.value = true
  try {
    const nomorPemesanan = 'BOOK-' + new Date().toISOString().slice(0,10).replace(/-/g,'') + '-' + Math.floor(Math.random() * 9999 + 1)
    const selectedTamu = daftarTamu.value.find(u => u.id_user == formTambah.id_user)
    const selectedKamar = kamarTersediaByTipe.value.find(k => k.id_kamar == formTambah.id_kamar)
    
    const data = {
      nomor_pemesanan: nomorPemesanan,
      nama_pemesanan: selectedTamu?.nama_user || '',
      email_pemesanan: selectedTamu?.email || '',
      no_telepon_pemesan: selectedTamu?.no_telepon || '',
      tgl_pemesanan: new Date().toISOString(),
      tgl_check_in: formTambah.tgl_check_in,
      tgl_check_out: formTambah.tgl_check_out,
      jumlah_kamar: formTambah.jumlah_kamar,
      jumlah_malam: jumlahMalam.value,
      total_harga: formTambah.total_harga,
      denda_check_in: 0,
      denda_check_out: 0,
      total_denda: 0,
      jam_telat_check_in: 0,
      jam_telat_check_out: 0,
      metode_pembayaran: formTambah.metode_pembayaran,
      status_pembayaran: formTambah.status_pembayaran,
      status_pemesanan: 'check_in',
      id_user: formTambah.id_user,
      id_tipe_kamar: formTambah.id_tipe_kamar,
      id_kamar: formTambah.id_kamar,
      nomor_kamar: selectedKamar?.nomor_kamar || ''
    }
    
    await $fetch('http://localhost:8000/api/pemesanan', {
      method: 'POST',
      headers: { 
        'Content-Type': 'application/json', 
        Authorization: `Bearer ${token.value}` 
      },
      body: data
    })
    
    alert('✅ Pemesanan berhasil ditambahkan!')
    showTambahModal.value = false
    await fetchData()
    
  } catch (err) {
    console.error('Error:', err)
    alert('❌ Gagal menambah pemesanan: ' + (err.data?.message || err.message))
  } finally {
    saving.value = false
  }
}

// Generate QR untuk struk modal
const generateStrukQR = async (text) => {
  if (!strukQrCanvas.value || !text) return
  try {
    await QRCode.toCanvas(strukQrCanvas.value, text, { width: 96, height: 96, margin: 1 })
  } catch (err) {
    console.error('QR Code error:', err)
  }
}

// Tampilkan struk dari data pemesanan
const showStrukFromPesanan = async (item) => {
  strukData.value = item
  showStrukModal.value = true
  await nextTick()
  const qrUrl = `${window.location.origin}/cek-pesanan?nomor=${item.nomor_pemesanan}&email=${item.email_pemesanan}`
  setTimeout(() => generateStrukQR(qrUrl), 100)
}

const closeStrukModal = () => {
  showStrukModal.value = false
  strukData.value = null
}

// Ekstrak nomor pemesanan dari QR
const extractNomorPemesanan = (scannedText) => {
  if (!scannedText) return null
  if (scannedText.includes('nomor=')) {
    const match = scannedText.match(/[?&]nomor=([^&]+)/)
    if (match && match[1]) return decodeURIComponent(match[1])
  }
  return scannedText
}

// Cari manual
const cariPesananManual = () => {
  if (!manualKodePesanan.value.trim()) {
    alert('Masukkan kode pesanan terlebih dahulu')
    return
  }
  const kode = manualKodePesanan.value.trim()
  const found = pemesananList.value.find(p => 
    p.nomor_pemesanan?.toLowerCase() === kode.toLowerCase() || 
    p.id_pemesanan?.toString() === kode
  )
  if (found) {
    stopScan()
    showStrukFromPesanan(found)
    manualKodePesanan.value = ''
  } else {
    alert(`❌ Pesanan dengan kode "${kode}" tidak ditemukan`)
  }
}

// Start scan
const startScan = async () => {
  showScanner.value = true
  await nextTick()
  try {
    html5QrCode = new Html5Qrcode("qr-reader")
    await html5QrCode.start(
      { facingMode: "environment" },
      { fps: 10, qrbox: { width: 250, height: 250 }, aspectRatio: 1.0 },
      async (decodedText) => {
        const nomorPesanan = extractNomorPemesanan(decodedText)
        const found = pemesananList.value.find(p => 
          p.nomor_pemesanan === nomorPesanan || 
          p.nomor_pemesanan?.toLowerCase() === nomorPesanan?.toLowerCase() ||
          p.id_pemesanan?.toString() === nomorPesanan
        )
        if (found) {
          stopScan()
          showStrukFromPesanan(found)
        } else {
          alert(`❌ Pesanan dengan nomor "${nomorPesanan}" tidak ditemukan`)
        }
      },
      (errorMessage) => console.log('Scanning...', errorMessage)
    )
  } catch (err) {
    alert('Gagal mengakses kamera: ' + err.message)
    stopScan()
  }
}

const stopScan = () => {
  if (html5QrCode && html5QrCode.isScanning) {
    html5QrCode.stop().then(() => { html5QrCode = null }).catch(e => {})
  }
  showScanner.value = false
}

// Open detail modal
const openDetailModal = async (item) => {
  detailLoading.value = true
  showDetailModal.value = true

  try {
    const response = await $fetch(
      `http://localhost:8000/api/pemesanan/${item.id_pemesanan}`,
      { headers: { Authorization: `Bearer ${token.value}` } }
    )

    selectedPemesanan.value = response
    selectedStatus.value = response.status_pemesanan
    selectedStatusBayar.value = response.status_pembayaran

  } catch (err) {
    alert('Gagal mengambil detail')
    showDetailModal.value = false
  } finally {
    detailLoading.value = false
  }
}

const closeDetailModal = () => {
  showDetailModal.value = false
  selectedPemesanan.value = null
}

// Update status
const updateStatusBoth = async () => {
  if (!selectedPemesanan.value) return
  updating.value = true

  try {
    let bodyData = {
      status_pemesanan: selectedStatus.value
    }

    if (selectedStatus.value === 'check_out') {
      const now = new Date()
      const waktuLokal = now.getFullYear() + '-' +
        String(now.getMonth() + 1).padStart(2, '0') + '-' +
        String(now.getDate()).padStart(2, '0') + ' ' +
        String(now.getHours()).padStart(2, '0') + ':' +
        String(now.getMinutes()).padStart(2, '0') + ':' +
        String(now.getSeconds()).padStart(2, '0')
      
      bodyData.waktu_client = waktuLokal
      console.log('Waktu checkout:', waktuLokal)
    }

    console.log('Mengirim data:', bodyData)

    await $fetch(`http://localhost:8000/api/pemesanan/${selectedPemesanan.value.id_pemesanan}`, {
      method: 'PUT',
      headers: { 
        'Content-Type': 'application/json', 
        Authorization: `Bearer ${token.value}` 
      },
      body: bodyData
    })

    await $fetch(`http://localhost:8000/api/pemesanan/${selectedPemesanan.value.id_pemesanan}`, {
      method: 'PUT',
      headers: { 
        'Content-Type': 'application/json', 
        Authorization: `Bearer ${token.value}` 
      },
      body: { status_pembayaran: selectedStatusBayar.value }
    })

    await fetchData()
    alert('Status berhasil diupdate')
    closeDetailModal()

  } catch (err) {
    console.error('Error detail:', err)
    alert('Gagal update status: ' + (err.data?.message || err.message))
  } finally {
    updating.value = false
  }
}

// Fetch kamar tersedia
const fetchDaftarKamarTersedia = async (idTipeKamar) => {
  kamarTersediaLoading.value = true
  try {
    const response = await $fetch(`http://localhost:8000/api/kamar/tersedia/${idTipeKamar}`, {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    daftarKamarTersedia.value = Array.isArray(response) ? response : []
  } catch (err) {
    console.error(err)
    daftarKamarTersedia.value = []
  } finally {
    kamarTersediaLoading.value = false
  }
}

const openPilihKamarModal = async () => {
  kamarTerpilih.value = null
  await fetchDaftarKamarTersedia(selectedPemesanan.value.id_tipe_kamar)
  showPilihKamarModal.value = true
}

const pilihKamar = (kamar) => {
  kamarTerpilih.value = kamar.id_kamar
}

// Konfirmasi check in dengan validasi waktu
const konfirmasiCheckIn = async () => {
  if (!kamarTerpilih.value) {
    alert('Silakan pilih nomor kamar terlebih dahulu')
    return
  }
  
  // Validasi waktu check-in lagi sebelum konfirmasi
  if (!canCheckin(selectedPemesanan.value)) {
    const remainingHours = getRemainingCheckinTime(selectedPemesanan.value)
    alert(`⚠️ Belum waktunya check-in!\n\nWaktu check-in adalah ${formatTanggal(selectedPemesanan.value.tgl_check_in)} pukul 14:00 WIB.\n\nSisa waktu: ${formatRemainingTime(remainingHours)}`)
    return
  }
  
  checkInLoading.value = true
  try {
    await $fetch(`http://localhost:8000/api/pemesanan/${selectedPemesanan.value.id_pemesanan}`, {
      method: 'PUT',
      headers: { 
        'Content-Type': 'application/json', 
        Authorization: `Bearer ${token.value}` 
      },
      body: { 
        id_kamar: kamarTerpilih.value,
        status_pemesanan: 'check_in'
      }
    })
    
    alert('✅ Check In berhasil! Selamat menikmati menginap.')
    showPilihKamarModal.value = false
    closeDetailModal()
    await fetchData()
  } catch (err) {
    console.error('Check in error:', err)
    alert('❌ Gagal check in: ' + (err.message || 'Terjadi kesalahan'))
  } finally {
    checkInLoading.value = false
  }
}

// Bayar Denda
const bayarDenda = async () => {
  if (!selectedPemesanan.value) return
  
  const denda = selectedPemesanan.value.total_denda
  if (!denda || denda <= 0) {
    alert('Tidak ada denda yang harus dibayar')
    return
  }
  
  const confirmBayar = confirm(
    `Konfirmasi pembayaran denda sebesar Rp ${formatPrice(denda)}?\n\nApakah tamu sudah membayar denda?`
  )
  if (!confirmBayar) return
  
  bayarDendaLoading.value = true
  try {
    const result = await $fetch(
      `http://localhost:8000/api/pemesanan/${selectedPemesanan.value.id_pemesanan}/bayar-denda`,
      {
        method: 'PUT',
        headers: { Authorization: `Bearer ${token.value}` }
      }
    )
    
    if (result.success) {
      alert('✅ Denda berhasil dibayar!')
      showDetailModal.value = false
      await fetchData()
    } else {
      alert('❌ Gagal: ' + (result.message || 'Terjadi kesalahan'))
    }
  } catch (err) {
    console.error('Error detail:', err)
    alert('❌ Gagal membayar denda: ' + (err.data?.message || err.message))
  } finally {
    bayarDendaLoading.value = false
  }
}

const lihatBuktiTransferCard = (buktiPath) => {
  if (buktiPath) window.open(`http://localhost:8000/${buktiPath}`, '_blank')
}

const logout = () => {
  useCookie('token').value = null
  useCookie('user').value = null
  useState('user').value = null
  router.push('/login')
}

const handleClickOutside = (event) => {
  if (showDropdown.value && !event.target.closest('.relative')) showDropdown.value = false
}

let intervalId

onMounted(() => {
  fetchData()
  fetchDaftarTipeKamar()
  document.addEventListener('click', handleClickOutside)
  intervalId = setInterval(() => fetchData(), 30000)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)

  if (intervalId) {
    clearInterval(intervalId)
  }

  if (html5QrCode && html5QrCode.isScanning) {
    html5QrCode.stop().catch(() => {})
  }
})
</script>

<style scoped>
#qr-reader { width: 100% !important; min-height: 300px !important; }
#qr-reader video { width: 100% !important; height: auto !important; min-height: 300px !important; object-fit: cover !important; border-radius: 0.75rem !important; }
#qr-reader__scan_region { background: transparent !important; min-height: 300px !important; }
#qr-reader__dashboard { display: none !important; }
.overflow-y-auto::-webkit-scrollbar { width: 6px; }
.overflow-y-auto::-webkit-scrollbar-track { background: #e5e7eb; border-radius: 3px; }
.overflow-y-auto::-webkit-scrollbar-thumb { background: #c4b5fd; border-radius: 3px; }
.overflow-y-auto::-webkit-scrollbar-thumb:hover { background: #a78bfa; }
</style>