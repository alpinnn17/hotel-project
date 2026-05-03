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
            <NuxtLink to="/resepsionis/dashboard" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">
              Dashboard
            </NuxtLink>
            <NuxtLink to="/resepsionis/tamu" class="px-4 py-2 rounded-lg transition-all duration-200 bg-gradient-to-r from-green-600 to-green-700 text-white shadow-lg">
              Data Tamu
            </NuxtLink>
            <NuxtLink to="/resepsionis/pemesanan" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">
              Pemesanan
            </NuxtLink>
            <NuxtLink to="/resepsionis/laporan" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">
              Laporan
            </NuxtLink>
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
      <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
          <div>
            <h1 class="text-2xl font-bold text-white">Data Tamu</h1>
            <p class="text-gray-400 text-sm mt-1">Kelola data tamu hotel</p>
          </div>
          <div class="flex items-center gap-3">
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl px-4 py-2 border border-gray-700">
              <span class="text-gray-400 text-sm">Total:</span>
              <span class="text-green-400 font-bold ml-2 text-lg">{{ filteredTamu.length }}</span>
              <span class="text-gray-500 text-sm ml-1">tamu</span>
            </div>
          </div>
        </div>

        <!-- Search Bar -->
        <div class="mb-6">
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <input 
              v-model="searchTamu" 
              type="text" 
              placeholder="Cari tamu berdasarkan nama, email, atau no telepon..." 
              class="w-full pl-10 pr-4 py-3 bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
            />
            <div v-if="searchTamu" class="absolute inset-y-0 right-0 pr-3 flex items-center">
              <button @click="searchTamu = ''" class="text-gray-500 hover:text-gray-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-12">
          <div class="inline-block animate-spin rounded-full h-10 w-10 border-b-2 border-green-500"></div>
          <p class="text-gray-400 mt-3">Memuat data tamu...</p>
        </div>

        <!-- Card Grid Modern -->
        <div v-else-if="filteredTamu.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5">
          <div 
            v-for="item in filteredTamu" 
            :key="item.id_user" 
            class="group bg-gray-800/50 backdrop-blur-sm rounded-2xl border border-gray-700 overflow-hidden hover:border-green-500/50 transition-all duration-300 hover:scale-105 hover:shadow-xl"
          >
            <!-- Header Card with Photo -->
            <div class="bg-gradient-to-r from-green-600 to-emerald-700 px-4 py-4 flex justify-center relative">
              <div class="absolute top-0 right-0 w-20 h-20 bg-white/5 rounded-full -mt-10 -mr-10"></div>
              <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -mb-8 -ml-8"></div>
              <div class="relative">
                <div class="w-20 h-20 rounded-full bg-gray-700 flex items-center justify-center border-3 border-white/20 shadow-xl overflow-hidden">
                  <img 
                    v-if="getFotoUrl(item.foto)" 
                    :src="getFotoUrl(item.foto)" 
                    class="w-full h-full object-cover"
                    @error="e => e.target.style.display = 'none'"
                  />
                  <span v-else class="text-3xl text-white font-bold">{{ item.nama_user?.charAt(0) || '?' }}</span>
                </div>
                <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 rounded-full border-2 border-gray-800"></div>
              </div>
            </div>
            
            <!-- Body Card -->
            <div class="p-4">
              <h3 class="text-base font-bold text-white text-center mb-3 truncate">{{ item.nama_user || '-' }}</h3>
              
              <div class="space-y-2">
                <!-- Email -->
                <div class="flex items-center gap-2 text-sm">
                  <div class="w-7 h-7 rounded-lg bg-gray-700/50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                  <span class="text-gray-300 truncate text-xs">{{ item.email || '-' }}</span>
                </div>
                <!-- No Telepon -->
                <div class="flex items-center gap-2 text-sm">
                  <div class="w-7 h-7 rounded-lg bg-gray-700/50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                  </div>
                  <span class="text-gray-300 text-xs">{{ item.no_telepon || item.no_telp || '-' }}</span>
                </div>
              </div>
            </div>
            
            <!-- Footer Card -->
            <div class="bg-gray-700/30 px-4 py-2 flex justify-between items-center border-t border-gray-700/50">
              <div class="flex items-center gap-1">
                <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                </svg>
                <span class="text-xs text-gray-500">ID: {{ item.id_user }}</span>
              </div>
              <div class="flex items-center gap-1">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                </span>
                <span class="text-xs text-green-400">Aktif</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else-if="filteredTamu.length === 0 && !loading" class="text-center py-16">
          <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-gray-800/50 flex items-center justify-center">
            <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
          </div>
          <p class="text-gray-400 text-lg">Tidak ada data tamu</p>
          <p class="text-gray-500 text-sm mt-1">Belum ada tamu yang terdaftar</p>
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

const showDropdown = ref(false)
const searchTamu = ref('')
const tamuList = ref([])
const loading = ref(true)

const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  if (fotoPath.startsWith('/')) return `http://localhost:8000${fotoPath}`
  return `http://localhost:8000/${fotoPath}`
}

const filteredTamu = computed(() => {
  if (!searchTamu.value) return tamuList.value
  const query = searchTamu.value.toLowerCase()
  return tamuList.value.filter(item => 
    item.nama_user?.toLowerCase().includes(query) ||
    item.email?.toLowerCase().includes(query) ||
    item.no_telepon?.toLowerCase().includes(query) ||
    item.no_telp?.toLowerCase().includes(query)
  )
})

const fetchData = async () => {
  loading.value = true
  try {
    const users = await $fetch('http://localhost:8000/api/user', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    
    tamuList.value = users.filter(u => u.role === 'tamu')
    console.log('Data tamu:', tamuList.value)
    
  } catch (err) { 
    console.error('Error fetch data tamu:', err)
    tamuList.value = []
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

onMounted(() => {
  fetchData()
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>