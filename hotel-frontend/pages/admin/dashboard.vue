<template>
  <div class="min-h-screen bg-gray-900">
    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 w-72 h-full bg-gradient-to-b from-gray-900 to-gray-800 shadow-2xl">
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
        <NuxtLink to="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white shadow-sm">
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
        <NuxtLink to="/admin/laporan" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-white/5 hover:text-white transition" active-class="bg-white/10 text-white">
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

    <!-- MAIN CONTENT -->
    <main class="ml-72 p-8">
      <!-- Welcome Hero Section -->
      <div class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 p-8 shadow-xl">
        <div class="relative z-10">
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-3xl">
              👋
            </div>
            <div>
              <h1 class="text-3xl font-bold text-white">Selamat Datang, {{ user?.nama_user }}!</h1>
              <p class="text-blue-100 mt-1">Selamat datang di Panel Administrator Hotel Management System</p>
            </div>
          </div>
        </div>
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
      </div>

      <!-- Stats Cards Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-gradient-to-br from-gray-800 to-gray-800/70 rounded-2xl p-6 border border-gray-700 hover:border-blue-500/30 transition-all duration-300 group">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Total User</p>
              <p class="text-3xl font-bold text-white mt-1">{{ stats.totalUser }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
              </svg>
            </div>
          </div>
        </div>
        
        <div class="bg-gradient-to-br from-gray-800 to-gray-800/70 rounded-2xl p-6 border border-gray-700 hover:border-green-500/30 transition-all duration-300 group">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Tipe Kamar</p>
              <p class="text-3xl font-bold text-white mt-1">{{ stats.totalTipeKamar }}</p>
            </div>
            <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
              </svg>
            </div>
          </div>
        </div>
        
        <div class="bg-gradient-to-br from-gray-800 to-gray-800/70 rounded-2xl p-6 border border-gray-700 hover:border-yellow-500/30 transition-all duration-300 group">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Total Kamar</p>
              <p class="text-3xl font-bold text-white mt-1">{{ stats.totalKamar }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-500/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
              </svg>
            </div>
          </div>
        </div>
        
        <div class="bg-gradient-to-br from-gray-800 to-gray-800/70 rounded-2xl p-6 border border-gray-700 hover:border-purple-500/30 transition-all duration-300 group">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Total Pendapatan</p>
              <p class="text-3xl font-bold text-green-400 mt-1">Rp {{ formatPrice(stats.pendapatan) }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
              <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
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

const stats = ref({
  totalUser: 0,
  totalTipeKamar: 0,
  totalKamar: 0,
  pendapatan: 0
})

const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  if (fotoPath.startsWith('/')) return `http://localhost:8000${fotoPath}`
  return `http://localhost:8000/${fotoPath}`
}

const formatPrice = (price) => {
  return price?.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") || '0'
}

const fetchData = async () => {
  try {
    const [users, tipeKamar, kamar, bookings] = await Promise.all([
      $fetch('http://localhost:8000/api/user', { headers: { Authorization: `Bearer ${token.value}` } }).catch(() => []),
      $fetch('http://localhost:8000/api/tipe-kamar').catch(() => []),
      $fetch('http://localhost:8000/api/kamar').catch(() => []),
      $fetch('http://localhost:8000/api/pemesanan', { headers: { Authorization: `Bearer ${token.value}` } }).catch(() => [])
    ])
    
    stats.value = {
      totalUser: users.length,
      totalTipeKamar: tipeKamar.length,
      totalKamar: kamar.length,
      pendapatan: bookings.reduce((sum, b) => sum + (b.total_harga || 0), 0)
    }
  } catch (err) {
    console.error(err)
  }
}

const logout = () => {
  useCookie('token').value = null
  useCookie('user').value = null
  useState('user').value = null
  router.push('/login')
}

onMounted(fetchData)
</script>