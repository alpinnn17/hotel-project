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

    <!-- Main Content -->
    <main class="ml-72 p-8">
      <div class="max-w-2xl mx-auto">
        <div class="mb-8 flex items-center justify-between">
          <div>
            <h1 class="text-2xl font-bold text-white">Profile Admin</h1>
            <p class="text-gray-400">Kelola informasi akun Anda</p>
          </div>
          <NuxtLink to="/admin/dashboard" class="px-4 py-2 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition">
            ← Kembali
          </NuxtLink>
        </div>

        <div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden">
          <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8 text-center">
            <div class="relative inline-block">
              <div class="w-28 h-28 rounded-full bg-gray-700 flex items-center justify-center border-4 border-white overflow-hidden">
                <img 
                  v-if="getFotoUrl(fotoPreview || form.foto)" 
                  :src="getFotoUrl(fotoPreview || form.foto)" 
                  class="w-full h-full object-cover"
                  alt="Profile"
                  @error="e => e.target.style.display = 'none'"
                />
                <span v-else class="text-5xl text-white font-bold">
                  {{ form.nama_user?.charAt(0) || 'A' }}
                </span>
              </div>
              <label class="absolute bottom-0 right-0 w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-600 transition shadow-lg">
                <span class="text-white text-sm">📷</span>
                <input type="file" class="hidden" accept="image/*" @change="onFileChange" />
              </label>
            </div>
            <h2 class="text-xl font-bold text-white mt-3">{{ form.nama_user }}</h2>
            <p class="text-blue-200 text-sm">{{ form.role === 'admin' ? 'Administrator' : form.role }}</p>
          </div>

          <div class="p-6 space-y-4">
            <div>
              <label class="block text-gray-300 text-sm font-medium mb-1">Nama Lengkap</label>
              <input v-model="form.nama_user" type="text" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
            </div>
            <div>
              <label class="block text-gray-300 text-sm font-medium mb-1">Email</label>
              <input v-model="form.email" type="email" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
            </div>

            <div class="border-t border-gray-700 my-4 pt-4">
              <h3 class="text-white font-medium mb-3">Ganti Password</h3>
              <div class="space-y-3">
                <input v-model="passwordForm.current" type="password" placeholder="Password saat ini" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
                <input v-model="passwordForm.new" type="password" placeholder="Password baru (minimal 6 karakter)" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
                <input v-model="passwordForm.confirm" type="password" placeholder="Konfirmasi password baru" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
              </div>
            </div>

            <div v-if="message" :class="['p-3 rounded-lg text-sm text-center', messageType === 'success' ? 'bg-green-900/50 text-green-400' : 'bg-red-900/50 text-red-400']">
              {{ message }}
            </div>

            <div class="flex gap-3">
              <button @click="saveProfile" :disabled="loading" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Simpan</button>
              <button @click="resetForm" class="px-6 py-2 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600">Reset</button>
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

const form = reactive({
  id_user: user.value?.id_user || '',
  nama_user: user.value?.nama_user || '',
  email: user.value?.email || '',
  role: user.value?.role || '',
  foto: user.value?.foto || null
})

const passwordForm = reactive({ current: '', new: '', confirm: '' })

const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  if (fotoPath.startsWith('/')) return `http://localhost:8000${fotoPath}`
  return `http://localhost:8000/${fotoPath}`
}

const onFileChange = (e) => {
  const file = e.target.files?.[0]
  if (!file) return
  
  if (file.size > 2 * 1024 * 1024) {
    message.value = 'Ukuran foto maksimal 2MB'
    messageType.value = 'error'
    return
  }
  
  selectedFile.value = file
  fotoPreview.value = URL.createObjectURL(file)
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
    return response.foto
  } catch (err) {
    console.error('Upload foto gagal:', err)
    throw err
  }
}

const saveProfile = async () => {
  loading.value = true
  message.value = ''
  
  try {
    let fotoPath = null
    
    if (selectedFile.value) {
      fotoPath = await uploadPhoto()
      if (fotoPath) {
        form.foto = fotoPath
      }
    }
    
    // Update profil
    await $fetch(`http://localhost:8000/api/user/${form.id_user}`, {
      method: 'PUT',
      headers: { 
        'Content-Type': 'application/json', 
        Authorization: `Bearer ${token.value}` 
      },
      body: { 
        nama_user: form.nama_user, 
        email: form.email,
        ...(fotoPath && { foto: fotoPath })
      }
    })
    
    // Ganti password jika diisi
    if (passwordForm.new) {
      if (passwordForm.new.length < 6) {
        throw new Error('Password baru minimal 6 karakter')
      }
      
      if (passwordForm.new !== passwordForm.confirm) {
        throw new Error('Konfirmasi password baru tidak sama')
      }
      
      const response = await $fetch('http://localhost:8000/api/user/change-password', {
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
      
      if (!response.success) {
        throw new Error(response.message)
      }
      
      passwordForm.current = ''
      passwordForm.new = ''
      passwordForm.confirm = ''
    }
    
    // Update user state
    if (fotoPath) {
      user.value.foto = fotoPath
    }
    user.value.nama_user = form.nama_user
    user.value.email = form.email
    useCookie('user').value = user.value
    
    fotoPreview.value = ''
    selectedFile.value = null
    
    message.value = 'Profil berhasil diperbarui'
    messageType.value = 'success'
    
    setTimeout(() => message.value = '', 2000)
  } catch (err) {
    message.value = err.message || 'Gagal menyimpan profil'
    messageType.value = 'error'
  }
  
  loading.value = false
}

const resetForm = () => {
  form.nama_user = user.value?.nama_user || ''
  form.email = user.value?.email || ''
  form.foto = user.value?.foto || null
  fotoPreview.value = ''
  selectedFile.value = null
  passwordForm.current = ''
  passwordForm.new = ''
  passwordForm.confirm = ''
  message.value = ''
}

const logout = () => {
  useCookie('token').value = null
  useCookie('user').value = null
  useState('user').value = null
  router.push('/login')
}

onMounted(async () => {
  if (token.value && user.value?.id_user) {
    try {
      const response = await $fetch(`http://localhost:8000/api/user/${user.value.id_user}`, {
        headers: { Authorization: `Bearer ${token.value}` }
      })
      user.value = response
      useCookie('user').value = response
      form.id_user = response.id_user
      form.nama_user = response.nama_user
      form.email = response.email
      form.role = response.role
      form.foto = response.foto
    } catch (err) {
      console.error('Gagal fetch user:', err)
    }
  }
})
</script>