<template>
  <div class="min-h-screen bg-gray-900">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-gray-800 to-gray-900 shadow-lg border-b border-gray-700 sticky top-0 z-40">
      <div class="px-6 py-3 flex justify-between items-center">
        <div class="flex items-center gap-3">
          <h1 class="text-xl font-bold text-white">Resepsionis</h1>
        </div>
        
        <div class="flex items-center gap-6">
          <div class="flex gap-2">
            <NuxtLink to="/resepsionis/dashboard" class="px-4 py-2 rounded-lg transition-all duration-200 bg-green-600 text-white shadow-lg">
              Dashboard
            </NuxtLink>
            <NuxtLink to="/resepsionis/tamu" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700">
              Data Tamu
            </NuxtLink>
            <NuxtLink to="/resepsionis/pemesanan" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700">
              Pemesanan
            </NuxtLink>
            <NuxtLink to="/resepsionis/laporan" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700">
              Laporan
            </NuxtLink>
          </div>
          
          <!-- Profile Dropdown -->
          <div class="relative">
            <button 
              @click="showDropdown = !showDropdown" 
              class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-700 transition"
            >
              <div class="w-8 h-8 rounded-full bg-gradient-to-r from-green-600 to-green-700 flex items-center justify-center overflow-hidden">
                <img 
                  v-if="getFotoUrl(user?.foto)" 
                  :src="getFotoUrl(user?.foto)" 
                  class="w-full h-full object-cover"
                  @error="e => e.target.style.display = 'none'"
                />
                <span v-else class="text-white text-sm font-bold">
                  {{ user?.nama_user?.charAt(0) || 'R' }}
                </span>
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

    <!-- Main Content - Hanya Welcome Message -->
    <main class="min-h-[calc(100vh-73px)] flex items-center justify-center">
      <div class="text-center px-6">
        <!-- Avatar/Profile Icon -->
        <div class="w-32 h-32 mx-auto mb-6">
          <div class="w-32 h-32 rounded-full bg-gradient-to-r from-green-600 to-green-700 flex items-center justify-center overflow-hidden border-4 border-white shadow-lg">
            <img 
              v-if="getFotoUrl(user?.foto)" 
              :src="getFotoUrl(user?.foto)" 
              class="w-full h-full object-cover"
              @error="e => e.target.style.display = 'none'"
            />
            <span v-else class="text-white text-6xl font-bold">
              {{ user?.nama_user?.charAt(0) || 'R' }}
            </span>
          </div>
        </div>

        <!-- Welcome Message -->
        <h1 class="text-5xl md:text-6xl font-bold text-white mb-4">
          Selamat Datang, {{ user?.nama_user || 'Resepsionis' }}! 👋
        </h1>
        
        <p class="text-xl text-gray-400 max-w-2xl mx-auto">
          Kelola pemesanan, data tamu, dan lihat laporan transaksi dengan mudah
        </p>

        <!-- Quote -->
        <p class="text-gray-500 text-sm mt-12">
          "Pelayanan terbaik untuk kenyamanan tamu"
        </p>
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

const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  if (fotoPath.startsWith('/')) return `http://localhost:8000${fotoPath}`
  return `http://localhost:8000/${fotoPath}`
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
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>