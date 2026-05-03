<template>
  <div class="min-h-screen bg-white">
    <!-- Navbar - UNTUK SEMUA HALAMAN NON-ADMIN/NON-RESEPSIONIS -->
    <nav v-if="showNavbar" class="fixed top-0 left-0 right-0 bg-white/90 backdrop-blur-md shadow-sm z-50">
      <div class="container mx-auto px-6 py-6 flex justify-between items-center">
        <!-- Logo -->
        <NuxtLink to="/" class="flex items-center gap-2">
          <div class="w-10 h-10 bg-gradient-to-r from-purple-600 to-blue-500 rounded-xl flex items-center justify-center">
            <span class="text-white font-bold text-xl">H</span>
          </div>
          <span class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-blue-500 bg-clip-text text-transparent">
            Alfin Hotel
          </span>
        </NuxtLink>

        <!-- Menu Desktop -->
        <div class="hidden md:flex items-center gap-8">
          <!-- Home - beda arah tergantung login -->
          <NuxtLink 
            v-if="!isTamuLoggedIn" 
            to="/" 
            class="text-gray-600 hover:text-purple-600 transition"
          >
            Home
          </NuxtLink>
          <NuxtLink 
            v-else 
            to="/tamu/dashboard" 
            class="text-gray-600 hover:text-purple-600 transition"
          >
            Home
          </NuxtLink>
          
          <!-- Kamar - beda arah tergantung login -->
          <NuxtLink 
            v-if="!isTamuLoggedIn" 
            to="/kamar" 
            class="text-gray-600 hover:text-purple-600 transition"
          >
            Kamar
          </NuxtLink>
          <NuxtLink 
            v-else 
            to="/tamu/cari-kamar" 
            class="text-gray-600 hover:text-purple-600 transition"
          >
            Kamar
          </NuxtLink>
          
          <!-- Fasilitas - beda arah tergantung login -->
          <NuxtLink 
            v-if="!isTamuLoggedIn" 
            to="/tamu/fasilitas" 
            class="text-gray-600 hover:text-purple-600 transition"
          >
            Fasilitas
          </NuxtLink>
          <NuxtLink 
            v-else 
            to="/tamu/fasilitas" 
            class="text-gray-600 hover:text-purple-600 transition"
          >
            Fasilitas
          </NuxtLink>
          
          <!-- Kontak - redirect ke login jika belum login -->
          <div v-if="!isTamuLoggedIn" @click="redirectToLogin" class="text-gray-600 hover:text-purple-600 transition cursor-pointer">
            Kontak
          </div>
          <NuxtLink v-else to="/tamu/kontak" class="text-gray-600 hover:text-purple-600 transition">
            Kontak
          </NuxtLink>
          
          <!-- Pemesananku - hanya untuk tamu login -->
          <NuxtLink 
            v-if="isTamuLoggedIn" 
            to="/tamu/pemesanan/daftar" 
            class="text-gray-600 hover:text-purple-600 transition"
          >
            Pemesananku
          </NuxtLink>
        </div>

        <!-- Kanan -->
        <div class="flex items-center gap-3">
          <NuxtLink to="/cek-pesanan" class="text-gray-500 hover:text-purple-600 transition text-sm">
            🔍 Cek Pesanan
          </NuxtLink>
          
          <!-- Profile & Logout untuk tamu yang login -->
          <template v-if="isTamuLoggedIn">
            <NuxtLink to="/tamu/profile" class="flex items-center gap-2 hover:bg-gray-100 rounded-lg px-2 py-1 transition">
              <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center overflow-hidden">
                <img 
                  v-if="user?.foto && user.foto !== 'null' && user.foto !== ''" 
                  :src="getFotoUrl(user.foto)" 
                  class="w-full h-full object-cover"
                  @error="e => e.target.style.display = 'none'"
                >
                <span v-else class="text-purple-600 font-bold text-sm">{{ user?.nama_user?.charAt(0) || 'T' }}</span>
              </div>
              <span class="text-sm text-gray-700">{{ user?.nama_user || 'Tamu' }}</span>
            </NuxtLink>
            <button @click="logout" class="px-4 py-2 text-red-600 border border-red-600 rounded-lg hover:bg-red-600 hover:text-white transition">
              Logout
            </button>
          </template>
          
          <!-- Login untuk yang belum login -->
          <template v-else>
            <NuxtLink to="/login" class="px-4 py-2 text-purple-600 border border-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition">
              Login
            </NuxtLink>
          </template>
        </div>
      </div>
    </nav>

    <!-- Content -->
    <main :class="showNavbar ? 'pt-28' : ''">
      <slot />
    </main>
  </div>
</template>

<script setup>
const router = useRouter()
const route = useRoute()
const token = useCookie('token')
const user = useState('user')

// Halaman yang TIDAK boleh menampilkan navbar (Admin & Resepsionis)
const isAdminOrResepsionisPage = computed(() => {
  return route.path.startsWith('/admin') || 
         route.path.startsWith('/resepsionis') ||
         route.path === '/login'
})

// Cek apakah user admin atau resepsionis
const isAdminOrResepsionisUser = computed(() => {
  return token.value && user.value && (user.value?.role === 'admin' || user.value?.role === 'resepsionis')
})

// Navbar tampil di semua halaman KECUALI admin/resepsionis
const showNavbar = computed(() => {
  if (isAdminOrResepsionisPage.value) return false
  if (isAdminOrResepsionisUser.value) return false
  return true
})

// Cek apakah tamu login
const isTamuLoggedIn = computed(() => {
  return token.value && user.value && user.value?.role === 'tamu'
})

// Redirect ke login
const redirectToLogin = () => {
  router.push('/login?redirect=/kontak')
}

// Fungsi foto
const getFotoUrl = (foto) => {
  if (!foto || foto === 'null' || foto === '') return null
  if (foto.startsWith('http')) return foto
  if (foto.startsWith('/')) return `http://localhost:8000${foto}`
  return `http://localhost:8000/${foto}`
}

// Logout
const logout = async () => {
  token.value = null
  useCookie('user').value = null
  useState('user').value = null
  await router.push('/')
}

// Fetch user data
onMounted(async () => {
  if (token.value && user.value?.id_user) {
    try {
      const response = await fetch(`http://localhost:8000/api/user/${user.value.id_user}`, {
        headers: { Authorization: `Bearer ${token.value}` }
      })
      
      if (response.ok) {
        const res = await response.json()
        user.value = res
        useCookie('user').value = res
      }
    } catch (err) {
      console.error('Gagal ambil user:', err)
    }
  }
})
</script>

<style>
html {
  overflow-y: scroll;
}

::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #a1a1a1;
}
</style>