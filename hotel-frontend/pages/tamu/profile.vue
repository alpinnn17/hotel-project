<template>
  <div class="min-h-screen bg-white">
    <div class="container mx-auto px-4 py-4 max-w-4xl">
      <!-- Header lebih rapat -->
      <div class="mb-5">
        <h1 class="text-2xl font-bold text-gray-800">Profil Saya</h1>
        <p class="text-gray-500 text-sm">Kelola dan perbarui informasi akun Anda</p>
      </div>

      <!-- Grid 2 Kolom -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Kolom Kiri: Profile Card -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
            <!-- Profile Cover -->
            <div class="relative h-20 bg-gradient-to-r from-purple-500 to-pink-500">
              <div class="absolute -bottom-10 left-1/2 transform -translate-x-1/2">
                <div class="relative">
                  <div class="w-20 h-20 rounded-full bg-white flex items-center justify-center overflow-hidden border-4 border-white shadow-md">
                    <img 
                      v-if="user?.foto && user.foto !== 'null' && user.foto !== ''" 
                      :src="getFotoUrl(user.foto)" 
                      class="w-full h-full object-cover"
                      @error="e => e.target.style.display = 'none'"
                    >
                    <div v-else class="w-full h-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
                      <span class="text-2xl text-white font-bold">
                        {{ user?.nama_user?.charAt(0) || 'U' }}
                      </span>
                    </div>
                  </div>
                  <label class="absolute bottom-0 right-0 bg-purple-500 text-white p-1 rounded-full cursor-pointer text-xs hover:bg-purple-600 transition shadow-md border-2 border-white">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <input type="file" class="hidden" @change="uploadFoto" accept="image/*">
                  </label>
                </div>
              </div>
            </div>

            <!-- Profile Info -->
            <div class="pt-12 pb-3 px-4 text-center border-b border-gray-100">
              <h2 class="text-lg font-bold text-gray-800">{{ user?.nama_user }}</h2>
              <div class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 bg-purple-50 rounded-full">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-xs text-purple-600">Tamu</span>
              </div>
            </div>

            <!-- Detail Biodata -->
            <div class="p-4 space-y-3">
              <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-lg bg-purple-50 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                </div>
                <div>
                  <p class="text-xs text-gray-400">Email</p>
                  <p class="text-sm text-gray-700">{{ user?.email }}</p>
                </div>
              </div>

              <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-lg bg-purple-50 flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                  </svg>
                </div>
                <div>
                  <p class="text-xs text-gray-400">Nomor Telepon</p>
                  <p class="text-sm text-gray-700">{{ user?.no_telepon || '-' }}</p>
                </div>
              </div>

              <div class="flex items-center gap-3">
              </div>
            </div>
          </div>
        </div>

        <!-- Kolom Kanan: Form Edit -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
            <div class="border-b border-gray-100 px-5 py-3">
              <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                </svg>
                Edit Profil
              </h3>
            </div>

            <div class="p-5 space-y-4">
              <!-- Nama Lengkap -->
              <div>
                <label class="block text-gray-700 text-sm font-medium mb-1.5">Nama Lengkap</label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                  </div>
                  <input 
                    v-model="form.nama_user" 
                    type="text" 
                    class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                    :class="errors.nama_user ? 'border-red-500' : 'border-gray-300'"
                    placeholder="Masukkan nama lengkap"
                    @input="validateNama"
                  >
                </div>
                <p v-if="errors.nama_user" class="text-red-500 text-xs mt-1">{{ errors.nama_user }}</p>
              </div>

              <!-- Email (readonly) -->
              <div>
                <label class="block text-gray-700 text-sm font-medium mb-1.5">Email</label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                  <input 
                    v-model="form.email" 
                    type="email" 
                    class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-300 rounded-lg text-gray-500 text-sm cursor-not-allowed"
                    readonly
                    disabled
                  >
                </div>
                <p class="text-xs text-gray-400 mt-0.5">Email tidak dapat diubah</p>
              </div>

              <!-- Nomor Telepon -->
              <div>
                <label class="block text-gray-700 text-sm font-medium mb-1.5">Nomor Telepon</label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                  </div>
                  <input 
                    v-model="form.no_telepon" 
                    type="tel" 
                    class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                    :class="errors.no_telepon ? 'border-red-500' : 'border-gray-300'"
                    placeholder="Masukkan nomor telepon"
                    @input="validateTelepon"
                  >
                </div>
                <p v-if="errors.no_telepon" class="text-red-500 text-xs mt-1">{{ errors.no_telepon }}</p>
              </div>

              <!-- Ganti Password -->
              <div class="border-t border-gray-100 pt-3 mt-1">
                <div class="flex items-center gap-2 mb-2">
                  <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                  </svg>
                  <h4 class="text-gray-700 font-medium text-sm">Ganti Password</h4>
                </div>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                  </div>
                  <input 
                    v-model="form.password" 
                    type="password" 
                    class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                    placeholder="Password baru (kosongkan jika tidak ingin mengubah)"
                  >
                </div>
                <p class="text-xs text-gray-400 mt-0.5">Minimal 6 karakter</p>
              </div>

              <!-- Message -->
              <div v-if="message" :class="['p-2 rounded-lg text-sm flex items-center justify-center gap-2', messageType === 'success' ? 'bg-green-50 text-green-600 border border-green-200' : 'bg-red-50 text-red-600 border border-red-200']">
                <svg v-if="messageType === 'success'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ message }}
              </div>

              <!-- Buttons -->
              <div class="flex gap-3 pt-2">
                <button 
                  @click="updateProfil" 
                  :disabled="loading || hasErrors" 
                  class="flex-1 bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 disabled:opacity-50 transition-all duration-200 shadow-sm flex items-center justify-center gap-2 text-sm font-medium"
                >
                  <svg v-if="loading" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                  </svg>
                  <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                  {{ loading ? 'Menyimpan...' : 'Simpan Perubahan' }}
                </button>
                <button 
                  @click="resetForm" 
                  class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200 flex items-center gap-2 text-sm"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                  </svg>
                  Reset
                </button>
              </div>
            </div>
          </div>

          <!-- Back Button -->
          <div class="mt-4">
            <NuxtLink to="/tamu/dashboard" class="inline-flex items-center gap-2 text-gray-500 hover:text-purple-600 transition text-sm">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
              </svg>
              Kembali ke Dashboard
            </NuxtLink>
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

const form = reactive({
  nama_user: user.value?.nama_user || '',
  email: user.value?.email || '',
  no_telepon: user.value?.no_telepon || '',
  password: ''
})

const loading = ref(false)
const message = ref('')
const messageType = ref('success')
const allUsers = ref([])

const errors = reactive({
  nama_user: '',
  no_telepon: ''
})

const hasErrors = computed(() => {
  return errors.nama_user !== '' || errors.no_telepon !== ''
})

const getFotoUrl = (foto) => {
  if (!foto || foto === 'null' || foto === '') return null
  if (foto.startsWith('http')) return foto
  if (foto.startsWith('/')) return `http://localhost:8000${foto}`
  return `http://localhost:8000/${foto}`
}

const formatTanggal = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', { 
    year: 'numeric', 
    month: 'long', 
    day: 'numeric' 
  })
}

// Fetch semua user untuk validasi duplikat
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

// Validasi nama (cek duplikat)
const validateNama = () => {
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

// Validasi nomor telepon (cek duplikat)
const validateTelepon = () => {
  const telepon = form.no_telepon.trim()
  
  if (telepon && !/^[0-9+\-\s]+$/.test(telepon)) {
    errors.no_telepon = 'Format nomor telepon tidak valid'
    return false
  }
  
  // Cek duplikat no telepon (exclude current user)
  if (telepon) {
    const isDuplicate = allUsers.value.some(u => 
      u.no_telepon === telepon && 
      u.id_user !== user.value?.id_user
    )
    
    if (isDuplicate) {
      errors.no_telepon = `Nomor telepon "${telepon}" sudah terdaftar, gunakan nomor lain`
      return false
    }
  }
  
  errors.no_telepon = ''
  return true
}

const resetForm = () => {
  form.nama_user = user.value?.nama_user || ''
  form.email = user.value?.email || ''
  form.no_telepon = user.value?.no_telepon || ''
  form.password = ''
  message.value = ''
  errors.nama_user = ''
  errors.no_telepon = ''
}

const updateProfil = async () => {
  // Validasi sebelum submit
  const isNamaValid = validateNama()
  const isTeleponValid = validateTelepon()
  
  if (!isNamaValid || !isTeleponValid) {
    message.value = 'Mohon perbaiki data yang salah'
    messageType.value = 'error'
    setTimeout(() => message.value = '', 3000)
    return
  }

  loading.value = true
  message.value = ''
  
  try {
    const updateData = { 
      nama_user: form.nama_user.trim(), 
      no_telepon: form.no_telepon || null 
    }
    if (form.password && form.password.length >= 6) {
      updateData.password = form.password
    } else if (form.password && form.password.length < 6) {
      message.value = 'Password minimal 6 karakter'
      messageType.value = 'error'
      setTimeout(() => message.value = '', 3000)
      loading.value = false
      return
    }

    const response = await $fetch(`http://localhost:8000/api/user/${user.value?.id_user}`, {
      method: 'PUT',
      headers: { 
        'Content-Type': 'application/json', 
        Authorization: `Bearer ${token.value}` 
      },
      body: updateData
    })

    if (response.success || response.user) {
      const updatedUser = response.user || response
      user.value = updatedUser
      useCookie('user').value = updatedUser
      
      // Refresh data user untuk validasi duplikat
      await fetchAllUsers()
      
      message.value = '✅ Profil berhasil diupdate'
      messageType.value = 'success'
      form.password = ''
      
      setTimeout(() => message.value = '', 3000)
    } else {
      throw new Error('Gagal update profil')
    }
  } catch (error) {
    console.error('Error:', error)
    message.value = '❌ Gagal mengupdate profil: ' + (error.data?.message || error.message)
    messageType.value = 'error'
    setTimeout(() => message.value = '', 4000)
  } finally {
    loading.value = false
  }
}

const uploadFoto = async (e) => {
  const file = e.target.files[0]
  if (!file) return

  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp']
  if (!allowedTypes.includes(file.type)) {
    message.value = 'Format file harus JPG, JPEG, PNG, atau WEBP'
    messageType.value = 'error'
    setTimeout(() => message.value = '', 3000)
    return
  }

  if (file.size > 2 * 1024 * 1024) {
    message.value = 'Ukuran file maksimal 2MB'
    messageType.value = 'error'
    setTimeout(() => message.value = '', 3000)
    return
  }

  const formData = new FormData()
  formData.append('foto', file)

  loading.value = true
  message.value = ''

  try {
    const response = await $fetch('http://localhost:8000/api/user/upload-photo', {
      method: 'POST',
      headers: { 
        Authorization: `Bearer ${token.value}` 
      },
      body: formData
    })
    
    if (response.success || response.user) {
      const updatedUser = response.user || { ...user.value, foto: response.foto }
      user.value = updatedUser
      useCookie('user').value = updatedUser
      
      message.value = '✅ Foto profil berhasil diupload'
      messageType.value = 'success'
      setTimeout(() => message.value = '', 3000)
    } else {
      throw new Error('Gagal upload foto')
    }
  } catch (error) {
    console.error('Upload error:', error)
    message.value = '❌ Gagal upload foto: ' + (error.data?.message || error.message)
    messageType.value = 'error'
    setTimeout(() => message.value = '', 3000)
  } finally {
    loading.value = false
    e.target.value = ''
  }
}

// Load data user untuk validasi
onMounted(async () => {
  await fetchAllUsers()
})
</script>

<style scoped>
/* Smooth transitions */
* {
  transition: all 0.2s ease;
}
</style>