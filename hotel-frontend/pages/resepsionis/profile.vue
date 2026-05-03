<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
    <nav class="bg-gradient-to-r from-gray-800/95 to-gray-900/95 backdrop-blur-sm shadow-lg border-b border-gray-700 sticky top-0 z-40">
      <div class="px-6 py-3 flex justify-between items-center">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center shadow-lg">
            <span class="text-xl">🏨</span>
          </div>
          <h1 class="text-xl font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">Resepsionis Panel</h1>
        </div>
        <div class="flex items-center gap-6">
          <div class="flex gap-2">
            <NuxtLink to="/resepsionis/dashboard" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">Dashboard</NuxtLink>
            <NuxtLink to="/resepsionis/tamu" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">Data Tamu</NuxtLink>
            <NuxtLink to="/resepsionis/pemesanan" class="px-4 py-2 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">Pemesanan</NuxtLink>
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
              <NuxtLink to="/resepsionis/profile" class="flex items-center gap-3 px-4 py-3 bg-gray-700 text-white transition"><span>👤</span> Profile</NuxtLink>
              <div class="border-t border-gray-700"></div>
              <button @click="logout" class="flex items-center gap-3 w-full px-4 py-3 text-red-400 hover:bg-gray-700 transition text-left"><span>🚪</span> Logout</button>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <main class="p-6">
      <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
          <div>
            <h1 class="text-2xl font-bold text-white">Profile Saya</h1>
            <p class="text-gray-400 text-sm mt-1">Kelola informasi akun Anda</p>
          </div>
          <NuxtLink to="/resepsionis/dashboard" class="px-4 py-2 bg-gray-700/50 text-gray-300 rounded-lg hover:bg-gray-700 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
          </NuxtLink>
        </div>

        <!-- Card Profile Modern -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <!-- Bagian Kiri - Profile Card -->
          <div class="lg:col-span-1">
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl border border-gray-700 overflow-hidden shadow-xl">
              <div class="bg-gradient-to-r from-green-600 to-emerald-700 px-6 py-8 text-center relative">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mt-16 -mr-16"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full -mb-12 -ml-12"></div>
                <div class="relative inline-block">
                  <div class="w-28 h-28 rounded-full bg-gray-700 flex items-center justify-center border-4 border-white/20 shadow-xl overflow-hidden">
                    <img 
                      v-if="getFotoUrl(fotoPreview || user?.foto)" 
                      :src="getFotoUrl(fotoPreview || user?.foto)" 
                      class="w-full h-full object-cover" 
                      alt="Profile"
                      @error="handleImageError"
                    />
                    <span v-else class="text-5xl text-white font-bold">{{ user?.nama_user?.charAt(0) || 'R' }}</span>
                  </div>
                  <label class="absolute bottom-0 right-0 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center cursor-pointer hover:bg-green-600 transition shadow-lg border-2 border-gray-800">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <input type="file" class="hidden" accept="image/*" @change="onFileChange" />
                  </label>
                </div>
                <h2 class="text-xl font-bold text-white mt-4">{{ user?.nama_user }}</h2>
                <p class="text-green-200 text-sm mt-1 flex items-center justify-center gap-1">
                  <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                  Resepsionis
                </p>
              </div>
              <div class="p-5 space-y-3">
                <div class="flex items-center gap-3 text-gray-300">
                  <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  <span class="text-sm">{{ user?.nama_user }}</span>
                </div>
                <div class="flex items-center gap-3 text-gray-300">
                  <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                  <span class="text-sm">{{ user?.email }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Bagian Kanan - Form Edit -->
          <div class="lg:col-span-2">
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl border border-gray-700 overflow-hidden shadow-xl">
              <div class="border-b border-gray-700 px-6 py-4">
                <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                  <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                  </svg>
                  Edit Profile
                </h3>
              </div>
              
              <div class="p-6 space-y-5">
                <!-- Field Nama -->
                <div>
                  <label class="block text-gray-300 text-sm font-medium mb-2">Nama Lengkap</label>
                  <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                      <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                      </svg>
                    </div>
                    <input 
                      v-model="form.nama_user" 
                      type="text" 
                      class="w-full pl-10 pr-4 py-2.5 bg-gray-700/50 border rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                      :class="errors.nama_user ? 'border-red-500' : 'border-gray-600'"
                      @input="validateName"
                    />
                  </div>
                  <p v-if="errors.nama_user" class="text-red-400 text-xs mt-1 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ errors.nama_user }}
                  </p>
                </div>

                <!-- Field Email -->
                <div>
                  <label class="block text-gray-300 text-sm font-medium mb-2">Email</label>
                  <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                      <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                      </svg>
                    </div>
                    <input 
                      v-model="form.email" 
                      type="email" 
                      class="w-full pl-10 pr-4 py-2.5 bg-gray-700/50 border rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                      :class="errors.email ? 'border-red-500' : 'border-gray-600'"
                      @input="validateEmail"
                    />
                  </div>
                  <p v-if="errors.email" class="text-red-400 text-xs mt-1 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ errors.email }}
                  </p>
                </div>

                <!-- Ganti Password -->
                <div class="border-t border-gray-700 pt-5 mt-2">
                  <h4 class="text-white font-medium mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Ganti Password
                  </h4>
                  <div class="space-y-3">
                    <input 
                      v-model="passwordForm.current" 
                      type="password" 
                      placeholder="Password saat ini" 
                      class="w-full px-4 py-2.5 bg-gray-700/50 border border-gray-600 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                    />
                    <input 
                      v-model="passwordForm.new" 
                      type="password" 
                      placeholder="Password baru (minimal 6 karakter)" 
                      class="w-full px-4 py-2.5 bg-gray-700/50 border border-gray-600 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                    />
                    <input 
                      v-model="passwordForm.confirm" 
                      type="password" 
                      placeholder="Konfirmasi password baru" 
                      class="w-full px-4 py-2.5 bg-gray-700/50 border border-gray-600 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                    />
                  </div>
                </div>
                
                <!-- Message -->
                <div v-if="message" :class="['p-3 rounded-xl text-sm text-center flex items-center justify-center gap-2', messageType === 'success' ? 'bg-green-900/30 text-green-400 border border-green-800' : 'bg-red-900/30 text-red-400 border border-red-800']">
                  <svg v-if="messageType === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  {{ message }}
                </div>
                
                <!-- Tombol -->
                <div class="flex gap-3 pt-2">
                  <button 
                    @click="saveProfile" 
                    :disabled="loading || hasErrors" 
                    class="flex-1 bg-gradient-to-r from-green-600 to-green-700 text-white py-2.5 rounded-xl hover:from-green-700 hover:to-green-800 disabled:opacity-50 transition-all duration-200 shadow-lg flex items-center justify-center gap-2"
                  >
                    <svg v-if="loading" class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    {{ loading ? 'Menyimpan...' : 'Simpan Perubahan' }}
                  </button>
                  <button 
                    @click="resetForm" 
                    class="px-6 py-2.5 bg-gray-700 text-gray-300 rounded-xl hover:bg-gray-600 transition-all duration-200 flex items-center gap-2"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Reset
                  </button>
                </div>
              </div>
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

const loading = ref(false)
const message = ref('')
const messageType = ref('success')
const fotoPreview = ref('')
const selectedFile = ref(null)
const showDropdown = ref(false)
const allUsers = ref([])

const errors = reactive({
  nama_user: '',
  email: ''
})

const form = reactive({
  nama_user: user.value?.nama_user || '',
  email: user.value?.email || '',
})

const passwordForm = reactive({ 
  current: '', 
  new: '', 
  confirm: '' 
})

const hasErrors = computed(() => {
  return errors.nama_user !== '' || errors.email !== ''
})

const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  if (fotoPath.startsWith('/')) return `http://localhost:8000${fotoPath}`
  return `http://localhost:8000/${fotoPath}`
}

const handleImageError = (e) => {
  e.target.style.display = 'none'
}

const fetchAllUsers = async () => {
  try {
    const response = await $fetch('http://localhost:8000/api/user', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    allUsers.value = response
  } catch (err) {
    console.error('Gagal ambil semua user:', err)
  }
}

const validateName = () => {
  const nama = form.nama_user.trim()
  
  if (!nama) {
    errors.nama_user = 'Nama tidak boleh kosong'
    return false
  }
  
  // Cek duplikat nama (exclude current user)
  const isDuplicate = allUsers.value.some(u => 
    u.nama_user?.toLowerCase() === nama.toLowerCase() && 
    u.id_user !== user.value?.id_user
  )
  
  if (isDuplicate) {
    errors.nama_user = `Nama "${nama}" sudah terdaftar, gunakan nama lain`
    return false
  } else {
    errors.nama_user = ''
    return true
  }
}

const validateEmail = () => {
  const email = form.email.trim()
  
  if (!email) {
    errors.email = 'Email tidak boleh kosong'
    return false
  }
  
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  if (!emailRegex.test(email)) {
    errors.email = 'Format email tidak valid'
    return false
  }
  
  // Cek duplikat email (exclude current user)
  const isDuplicate = allUsers.value.some(u => 
    u.email?.toLowerCase() === email.toLowerCase() && 
    u.id_user !== user.value?.id_user
  )
  
  if (isDuplicate) {
    errors.email = `Email "${email}" sudah terdaftar, gunakan email lain`
    return false
  } else {
    errors.email = ''
    return true
  }
}

const onFileChange = (e) => {
  const file = e.target.files?.[0]
  if (!file) return
  
  if (file.size > 2 * 1024 * 1024) {
    message.value = 'Ukuran foto maksimal 2MB'
    messageType.value = 'error'
    return
  }
  
  if (!file.type.startsWith('image/')) {
    message.value = 'Hanya file gambar yang diperbolehkan'
    messageType.value = 'error'
    return
  }
  
  selectedFile.value = file
  fotoPreview.value = URL.createObjectURL(file)
}

const refreshUserData = async () => {
  try {
    const response = await $fetch(`http://localhost:8000/api/user/${user.value.id_user}`, {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    user.value = response
    useCookie('user').value = response
    return response
  } catch (err) {
    console.error('Gagal refresh user:', err)
    return null
  }
}

const uploadPhoto = async () => {
  if (!selectedFile.value) return null
  
  const formData = new FormData()
  formData.append('foto', selectedFile.value)
  
  try {
    const response = await $fetch('http://localhost:8000/api/user/upload-photo', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` },
      body: formData
    })
    return response.user?.foto || null
  } catch (err) {
    console.error('Upload foto gagal:', err)
    throw err
  }
}

const saveProfile = async () => {
  loading.value = true
  message.value = ''
  
  try {
    // Validasi nama dan email sebelum save
    const isNameValid = validateName()
    const isEmailValid = validateEmail()
    
    if (!isNameValid || !isEmailValid) {
      loading.value = false
      return
    }
    
    // Upload foto jika ada
    if (selectedFile.value) {
      await uploadPhoto()
    }
    
    // Update profile
    await $fetch(`http://localhost:8000/api/user/${user.value.id_user}`, {
      method: 'PUT',
      headers: { 
        'Content-Type': 'application/json', 
        Authorization: `Bearer ${token.value}` 
      },
      body: { 
        nama_user: form.nama_user, 
        email: form.email
      }
    })
    
    // Ganti password jika diisi
    if (passwordForm.new) {
      if (passwordForm.new !== passwordForm.confirm) {
        throw new Error('Konfirmasi password baru tidak sama')
      }
      
      if (passwordForm.new.length < 6) {
        throw new Error('Password baru minimal 6 karakter')
      }
      
      await $fetch('http://localhost:8000/api/user/change-password', {
        method: 'POST',
        headers: { 
          'Content-Type': 'application/json', 
          Authorization: `Bearer ${token.value}` 
        },
        body: { 
          current_password: passwordForm.current, 
          new_password: passwordForm.new 
        }
      })
    }
    
    // Refresh data user
    await refreshUserData()
    await fetchAllUsers()
    
    // Reset form
    fotoPreview.value = ''
    selectedFile.value = null
    
    message.value = 'Profil berhasil diperbarui'
    messageType.value = 'success'
    
    // Reset password form
    passwordForm.current = ''
    passwordForm.new = ''
    passwordForm.confirm = ''
    
    setTimeout(() => message.value = '', 3000)
  } catch (err) {
    message.value = err.message || 'Gagal menyimpan profil'
    messageType.value = 'error'
  }
  
  loading.value = false
}

const resetForm = () => {
  form.nama_user = user.value?.nama_user || ''
  form.email = user.value?.email || ''
  fotoPreview.value = ''
  selectedFile.value = null
  passwordForm.current = ''
  passwordForm.new = ''
  passwordForm.confirm = ''
  message.value = ''
  errors.nama_user = ''
  errors.email = ''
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

const loadData = async () => {
  if (token.value && user.value?.id_user) {
    await refreshUserData()
    await fetchAllUsers()
    form.nama_user = user.value?.nama_user || ''
    form.email = user.value?.email || ''
  }
}

onMounted(() => {
  loadData()
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>