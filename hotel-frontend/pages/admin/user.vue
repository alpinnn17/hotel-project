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
          <NuxtLink to="/admin/user" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white shadow-sm">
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
        <div class="flex justify-between items-center mb-6">
          <div>
            <h1 class="text-2xl font-bold text-white">User Management</h1>
            <p class="text-gray-400 text-sm">Kelola data resepsionis hotel</p>
          </div>
          <button @click="openModal(false)" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Resepsionis
          </button>
        </div>

        <!-- Search Bar -->
        <div class="mb-6">
          <div class="relative">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
              <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <input 
              v-model="searchQuery" 
              type="text" 
              placeholder="Cari resepsionis berdasarkan nama, email, atau nomor telepon..." 
              class="w-full pl-10 pr-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
          </div>
        </div>

        <!-- Modal Tambah/Edit -->
        <div v-if="showModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 p-4">
          <div class="bg-gray-800 rounded-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-gray-800 px-6 pt-6 pb-3 border-b border-gray-700">
              <h2 class="text-xl font-bold text-white">{{ isEdit ? 'Edit Resepsionis' : 'Tambah Resepsionis' }}</h2>
            </div>
            
            <div class="p-6 space-y-4">
              <div>
                <label class="block text-gray-300 text-sm font-medium mb-1">Foto Profile</label>
                <div class="flex items-center gap-4">
                  <div class="w-16 h-16 rounded-full bg-gray-700 flex items-center justify-center overflow-hidden">
                    <img 
                      v-if="fotoPreview" 
                      :src="fotoPreview" 
                      class="w-full h-full object-cover"
                    />
                    <img 
                      v-else-if="form.foto" 
                      :src="getFotoUrl(form.foto)" 
                      class="w-full h-full object-cover"
                    />
                    <svg v-else class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                  </div>
                  <label class="bg-gray-700 text-white px-3 py-1.5 rounded-lg cursor-pointer hover:bg-gray-600 transition text-sm">
                    Pilih Foto
                    <input type="file" class="hidden" accept="image/*" @change="onFileChange" />
                  </label>
                </div>
              </div>
              <div>
                <label class="block text-gray-300 text-sm font-medium mb-1">Nama Lengkap</label>
                <input v-model="form.nama_user" type="text" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              </div>
              <div>
                <label class="block text-gray-300 text-sm font-medium mb-1">Email</label>
                <input v-model="form.email" type="email" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              </div>
              <div>
                <label class="block text-gray-300 text-sm font-medium mb-1">No Telepon</label>
                <input v-model="form.no_telepon" type="tel" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0812-3456-7890">
              </div>
              <div v-if="!isEdit">
                <label class="block text-gray-300 text-sm font-medium mb-1">Password</label>
                <input v-model="form.password" type="password" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Minimal 6 karakter">
              </div>
              <div v-if="isEdit">
                <label class="block text-gray-300 text-sm font-medium mb-1">Reset Password</label>
                <input v-model="form.new_password" type="password" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Kosongkan jika tidak diubah">
              </div>
            </div>
            
            <div class="sticky bottom-0 bg-gray-800 px-6 py-4 border-t border-gray-700 flex justify-end gap-3">
              <button @click="closeModal" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-500 transition text-sm">Batal</button>
              <button @click="saveData" :disabled="loading" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
                {{ loading ? 'Menyimpan...' : 'Simpan' }}
              </button>
            </div>
          </div>
        </div>

        <!-- CARD VIEW -->
        <div v-if="filteredData.length > 0" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div v-for="item in filteredData" :key="item.id_user" class="group bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-blue-500/50 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300">
            
            <div class="bg-gradient-to-r from-blue-600/20 to-purple-600/20 p-4 text-center">
              <div class="relative inline-block">
                <div class="w-16 h-16 rounded-full bg-gray-700 flex items-center justify-center overflow-hidden ring-2 ring-blue-500/30">
                  <!-- PERBAIKAN FOTO CARD - TAMPILKAN HURUF JIKA TIDAK ADA FOTO -->
                  <img 
                    v-if="getFotoUrl(item.foto)" 
                    :src="getFotoUrl(item.foto)" 
                    class="w-full h-full object-cover"
                    loading="lazy"
                    @error="e => { e.target.style.display = 'none'; }"
                  />
                  <span v-else class="text-2xl text-white font-bold">
                    {{ (item.nama_user && item.nama_user.charAt(0)) || 'U' }}
                  </span>
                </div>
              </div>
              <h3 class="text-sm font-bold text-white mt-2 truncate">{{ item.nama_user || '-' }}</h3>
              <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium mt-1 bg-green-900/50 text-green-400">
                Resepsionis
              </span>
            </div>
            
            <div class="p-3">
              <div class="space-y-2">
                <div class="flex items-center gap-2 text-gray-300 text-xs">
                  <svg class="w-3 h-3 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                  <span class="truncate">{{ item.email || '-' }}</span>
                </div>
                <div class="flex items-center gap-2 text-gray-300 text-xs">
                  <svg class="w-3 h-3 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                  </svg>
                  <span class="truncate">{{ item.no_telepon || '-' }}</span>
                </div>
              </div>
              
              <div class="flex gap-2 mt-3 pt-2 border-t border-gray-700">
                <button @click="editData(item)" class="flex-1 py-1.5 bg-blue-600/20 text-blue-400 rounded-lg hover:bg-blue-600 hover:text-white transition-all duration-200 flex items-center justify-center gap-1 text-xs">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                  </svg>
                  Edit
                </button>
                <button @click="deleteData(item)" class="flex-1 py-1.5 bg-red-600/20 text-red-400 rounded-lg hover:bg-red-600 hover:text-white transition-all duration-200 flex items-center justify-center gap-1 text-xs">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                  </svg>
                  Hapus
                </button>
              </div>
            </div>
          </div>
        </div>
        
        <div v-else class="bg-gray-800 rounded-xl border border-gray-700 p-8 text-center">
          <svg class="w-16 h-16 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
          </svg>
          <p class="text-gray-400">Belum ada data resepsionis</p>
          <button @click="openModal(false)" class="mt-3 px-3 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
            + Tambah Resepsionis
          </button>
        </div>
      </main>
    </div>
  </template>

  <script setup>
definePageMeta({ middleware: 'auth' })

const router = useRouter()
const token = useCookie('token')
const user = useState('user')

const showModal = ref(false)
const isEdit = ref(false)
const editId = ref(null)
const searchQuery = ref('')
const fotoPreview = ref('')
const selectedFile = ref(null)
const loading = ref(false)

const form = reactive({
  nama_user: '',
  email: '',
  no_telepon: '',
  password: '',
  new_password: '',
  foto: null
})

const data = ref([])

// FUNGSI GET FOTO URL
const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  if (fotoPath.startsWith('/')) return `http://localhost:8000${fotoPath}`
  return `http://localhost:8000/${fotoPath}`
}

const filteredData = computed(() => {
  let filtered = data.value
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(item => 
      (item.nama_user && item.nama_user.toLowerCase().includes(query)) ||
      (item.email && item.email.toLowerCase().includes(query)) ||
      (item.no_telepon && item.no_telepon.toLowerCase().includes(query))
    )
  }
  return filtered
})

const onFileChange = (e) => {
  const file = e.target.files?.[0]
  if (!file) return
  
  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/jfif']
  if (!allowedTypes.includes(file.type)) {
    alert('Format file tidak didukung. Gunakan JPG, JPEG, PNG, atau JFIF.')
    return
  }
  
  if (file.size > 2 * 1024 * 1024) {
    alert('Ukuran file maksimal 2MB')
    return
  }
  
  selectedFile.value = file
  fotoPreview.value = URL.createObjectURL(file)
}

// Upload foto untuk user yang sudah ada
const uploadFotoForUser = async (userId) => {
  if (!selectedFile.value) return null
  
  const formData = new FormData()
  formData.append('foto', selectedFile.value)
  formData.append('user_id', userId)
  
  try {
    const response = await $fetch('http://localhost:8000/api/user/upload-photo-resepsionis', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` },
      body: formData
    })
    return response.foto
  } catch (error) {
    console.error('Upload error:', error)
    return null
  }
}

const fetchData = async () => {
  try {
    const allUsers = await $fetch('http://localhost:8000/api/user', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    
    data.value = allUsers
      .filter(item => item.role === 'resepsionis')
      .map(item => ({
        ...item,
        foto: (item.foto && item.foto !== 'null' && item.foto !== '') ? item.foto : null
      }))
  } catch (error) {
    console.error('Fetch error:', error)
    data.value = []
  }
}

// CEK DUPLIKAT UNTUK SEMUA FIELD
const cekDuplikat = (excludeId = null) => {
  const duplicateNama = data.value.some(item => 
    item.nama_user?.toLowerCase() === form.nama_user?.toLowerCase() && 
    item.id_user !== excludeId
  )
  
  const duplicateEmail = data.value.some(item => 
    item.email?.toLowerCase() === form.email?.toLowerCase() && 
    item.id_user !== excludeId
  )
  
  const duplicateNoTelp = data.value.some(item => 
    item.no_telepon === form.no_telepon && 
    form.no_telepon && 
    form.no_telepon !== '' &&
    item.id_user !== excludeId
  )
  
  return { duplicateNama, duplicateEmail, duplicateNoTelp }
}

const saveData = async () => {
  // Validasi form tidak kosong
  if (!form.nama_user) {
    alert('Nama lengkap tidak boleh kosong!')
    return
  }
  
  if (!form.email) {
    alert('Email tidak boleh kosong!')
    return
  }
  
  // CEK DUPLIKAT SEMUA FIELD
  const { duplicateNama, duplicateEmail, duplicateNoTelp } = cekDuplikat(isEdit.value ? editId.value : null)
  
  if (duplicateNama) {
    alert(`Nama "${form.nama_user}" sudah terdaftar! Gunakan nama lain.`)
    return
  }
  
  if (duplicateEmail) {
    alert(`Email "${form.email}" sudah terdaftar! Gunakan email lain.`)
    return
  }
  
  if (duplicateNoTelp) {
    alert(`Nomor telepon "${form.no_telepon}" sudah terdaftar! Gunakan nomor lain.`)
    return
  }
  
  if (!isEdit.value && !form.password) {
    alert('Password tidak boleh kosong!')
    return
  }
  
  if (!isEdit.value && form.password.length < 6) {
    alert('Password minimal 6 karakter!')
    return
  }
  
  loading.value = true
  
  try {
    if (isEdit.value) {
      // UPDATE DATA
      const updateData = {
        nama_user: form.nama_user,
        email: form.email,
        no_telepon: form.no_telepon || null,
        role: 'resepsionis'
      }
      
      if (form.new_password) {
        updateData.password = form.new_password
      }
      
      await $fetch(`http://localhost:8000/api/user/${editId.value}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token.value}` },
        body: updateData
      })
      
      // Upload foto jika ada
      if (selectedFile.value) {
        const fotoPath = await uploadFotoForUser(editId.value)
        if (fotoPath) {
          const userIndex = data.value.findIndex(u => u.id_user === editId.value)
          if (userIndex !== -1) {
            data.value[userIndex].foto = fotoPath
          }
        }
      }
      
      await fetchData()
      alert('Resepsionis berhasil diupdate!')
      
    } else {
      // CREATE NEW USER
      const registerData = {
        nama_user: form.nama_user,
        email: form.email,
        no_telepon: form.no_telepon || '',
        password: form.password,
        role: 'resepsionis'
      }
      
      const response = await $fetch('http://localhost:8000/api/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: registerData
      })
      
      // Upload foto jika ada
      if (selectedFile.value && response.user?.id_user) {
        await uploadFotoForUser(response.user.id_user)
      }
      
      await fetchData()
      alert('Resepsionis berhasil ditambahkan!')
    }
    
    closeModal()
    
  } catch (error) {
    console.error('Save error:', error)
    if (error.data?.message?.includes('email') || error.data?.errors?.email) {
      alert('Email sudah terdaftar! Gunakan email lain.')
    } else if (error.data?.message?.includes('nama') || error.data?.errors?.nama_user) {
      alert('Nama sudah terdaftar! Gunakan nama lain.')
    } else {
      const errorMessage = error.data?.message || error.message || 'Gagal menyimpan data'
      alert(errorMessage)
    }
  }
  
  loading.value = false
}

const openModal = (edit = false, item = null) => {
  isEdit.value = edit
  showModal.value = true
  fotoPreview.value = ''
  selectedFile.value = null
  
  if (edit && item) {
    editId.value = item.id_user
    form.nama_user = item.nama_user
    form.email = item.email
    form.no_telepon = item.no_telepon || ''
    form.new_password = ''
    form.foto = item.foto || null
  } else {
    editId.value = null
    form.nama_user = ''
    form.email = ''
    form.no_telepon = ''
    form.password = ''
    form.new_password = ''
    form.foto = null
  }
}

const editData = (item) => {
  openModal(true, item)
}

const deleteData = async (item) => {
  if (!confirm(`Yakin ingin menghapus resepsionis "${item.nama_user}"?`)) {
    return
  }
  
  loading.value = true
  
  try {
    await $fetch(`http://localhost:8000/api/user/${item.id_user}`, {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${token.value}` }
    })
    
    await fetchData()
    alert('Resepsionis berhasil dihapus!')
    
  } catch (error) {
    console.error('Delete error:', error)
    alert('Gagal menghapus data. Pastikan resepsionis tidak memiliki relasi data lain.')
  } finally {
    loading.value = false
  }
}

const closeModal = () => {
  showModal.value = false
  isEdit.value = false
  editId.value = null
  form.nama_user = ''
  form.email = ''
  form.no_telepon = ''
  form.password = ''
  form.new_password = ''
  fotoPreview.value = ''
  selectedFile.value = null
}

const logout = () => {
  useCookie('token').value = null
  useCookie('user').value = null
  useState('user').value = null
  router.push('/login')
}

onMounted(() => {
  fetchData()
})
</script>