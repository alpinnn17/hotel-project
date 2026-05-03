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
        <NuxtLink to="/admin/tipe-kamar" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white shadow-sm">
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

    <main class="ml-72 p-8">
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-2xl font-bold text-white">Tipe Kamar</h1>
          <p class="text-gray-400 text-sm">Kelola semua tipe kamar hotel</p>
        </div>
        <button @click="openModal(false)" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2 text-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          Tambah Tipe Kamar
        </button>
      </div>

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
            placeholder="Cari tipe kamar berdasarkan nama, harga, atau fasilitas..." 
            class="w-full pl-10 pr-4 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
        </div>
      </div>

      <div v-if="showModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 p-4">
        <div class="bg-gray-800 rounded-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
          <div class="sticky top-0 bg-gray-800 px-6 pt-6 pb-3 border-b border-gray-700">
            <h2 class="text-xl font-bold text-white">{{ isEdit ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar' }}</h2>
          </div>
          
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-gray-300 text-sm font-medium mb-1">Foto Kamar</label>
              <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-lg bg-gray-700 flex items-center justify-center overflow-hidden">
                  <img 
                    v-if="fotoPreview" 
                    :src="fotoPreview" 
                    class="w-full h-full object-cover"
                  />
                  <img 
                    v-else-if="form.foto && !isEdit" 
                    :src="getFotoUrl(form.foto)" 
                    class="w-full h-full object-cover"
                  />
                  <svg v-else class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                  </svg>
                </div>
                <label class="bg-gray-700 text-white px-3 py-1.5 rounded-lg cursor-pointer hover:bg-gray-600 transition text-sm">
                  Pilih Foto
                  <input type="file" class="hidden" accept="image/*" @change="onFileChange" />
                </label>
              </div>
              <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Max 2MB)</p>
            </div>

            <div>
              <label class="block text-gray-300 text-sm font-medium mb-1">Nama Tipe</label>
              <input v-model="form.nama_tipe_kamar" type="text" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
              <label class="block text-gray-300 text-sm font-medium mb-1">Harga</label>
              <input v-model="form.harga" type="number" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
              <label class="block text-gray-300 text-sm font-medium mb-1">Deskripsi</label>
              <textarea v-model="form.deskripsi" rows="2" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div>
              <label class="block text-gray-300 text-sm font-medium mb-1">Fasilitas</label>
              <input v-model="form.fasilitas_tipe" type="text" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="AC, TV, Wifi">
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

      <div v-if="filteredData.length > 0" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <div v-for="item in filteredData" :key="item.id_tipe_kamar" class="group bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-blue-500/50 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300">
          
          <div class="relative h-40 overflow-hidden bg-gray-700">
            <img 
              v-if="getFotoUrl(item.foto)" 
              :src="getFotoUrl(item.foto)" 
              class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
              loading="lazy"
              @error="(e) => { e.target.style.display = 'none'; }"
            />
            <div v-else class="w-full h-full flex items-center justify-center">
              <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            
            <div class="absolute top-2 right-2 px-3 py-1 bg-gradient-to-r from-blue-600/90 to-blue-700/90 backdrop-blur-sm rounded-full text-xs font-medium text-white shadow-md">
              {{ item.stok || 0 }} Kamar
            </div>
          </div>
          
          <div class="p-3">
            <h3 class="text-md font-bold text-white truncate">{{ item.nama_tipe_kamar }}</h3>
            <p class="text-lg font-bold text-green-400 mt-1">Rp {{ formatPrice(item.harga) }}</p>
            <p class="text-xs text-gray-500 mt-1 line-clamp-1">{{ item.deskripsi || 'Tidak ada deskripsi' }}</p>
            
            <div class="flex flex-wrap gap-1 mt-2">
              <span v-for="fas in (item.fasilitas_tipe?.split(',') || []).slice(0, 2)" :key="fas" class="px-2 py-0.5 bg-gray-700 rounded-md text-xs text-gray-300">
                {{ fas.trim() }}
              </span>
              <span v-if="(item.fasilitas_tipe?.split(',').length || 0) > 2" class="px-2 py-0.5 bg-gray-700 rounded-md text-xs text-gray-400">
                +{{ item.fasilitas_tipe.split(',').length - 2 }}
              </span>
            </div>
            
            <div class="flex gap-2 mt-3 pt-2 border-t border-gray-700">
              <button @click="openModal(true, item)" class="flex-1 py-1.5 bg-blue-600/20 text-blue-400 rounded-lg hover:bg-blue-600 hover:text-white transition-all duration-200 flex items-center justify-center gap-1 text-xs">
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
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        <p class="text-gray-400">{{ searchQuery ? 'Tidak ada tipe kamar yang sesuai' : 'Belum ada data tipe kamar' }}</p>
        <button @click="openModal(false)" class="mt-3 px-3 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
          + Tambah Tipe Kamar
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
const loading = ref(false)
const fotoPreview = ref('')
const selectedFile = ref(null)
const searchQuery = ref('')

const form = reactive({
  nama_tipe_kamar: '',
  harga: '',
  deskripsi: '',
  fasilitas_tipe: '',
  foto: null
})

const data = ref([])

const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  if (fotoPath.startsWith('/')) return `http://localhost:8000${fotoPath}`
  return `http://localhost:8000/${fotoPath}`
}

const filteredData = computed(() => {
  if (!searchQuery.value) return data.value
  
  const query = searchQuery.value.toLowerCase()
  return data.value.filter(item => 
    item.nama_tipe_kamar?.toLowerCase().includes(query) ||
    item.harga?.toString().includes(query) ||
    item.fasilitas_tipe?.toLowerCase().includes(query) ||
    item.deskripsi?.toLowerCase().includes(query)
  )
})

const formatPrice = (price) => {
  return price?.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") || '0'
}

const onFileChange = (e) => {
  const file = e.target.files?.[0]
  if (!file) return
  
  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png']
  if (!allowedTypes.includes(file.type)) {
    alert('Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.')
    return
  }
  
  if (file.size > 2 * 1024 * 1024) {
    alert('Ukuran file maksimal 2MB')
    return
  }
  
  selectedFile.value = file
  fotoPreview.value = URL.createObjectURL(file)
}

const uploadFoto = async (idTipeKamar) => {
  if (!selectedFile.value) return null
  
  const formData = new FormData()
  formData.append('foto', selectedFile.value)
  formData.append('id_tipe_kamar', idTipeKamar)
  
  try {
    const response = await $fetch('http://localhost:8000/api/tipe-kamar/upload-foto', {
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
  data.value = await $fetch('http://localhost:8000/api/tipe-kamar')
}

const saveData = async () => {
  if (!form.nama_tipe_kamar) {
    alert('Nama tipe kamar tidak boleh kosong!')
    return
  }
  
  const isDuplicate = data.value.some(item => 
    item.nama_tipe_kamar.toLowerCase() === form.nama_tipe_kamar.toLowerCase() && 
    (!isEdit.value || item.id_tipe_kamar !== editId.value)
  )
  
  if (isDuplicate) {
    alert(`Tipe kamar "${form.nama_tipe_kamar}" sudah ada!`)
    loading.value = false
    return
  }
  
  loading.value = true
  
  try {
    let fotoPath = null
    
    if (isEdit.value) {
      const updateData = {
        nama_tipe_kamar: form.nama_tipe_kamar,
        harga: form.harga,
        deskripsi: form.deskripsi,
        fasilitas_tipe: form.fasilitas_tipe
      }
      
      await $fetch(`http://localhost:8000/api/tipe-kamar/${editId.value}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token.value}` },
        body: updateData
      })
      
      if (selectedFile.value) {
        fotoPath = await uploadFoto(editId.value)
      }
      
    } else {
      const response = await $fetch('http://localhost:8000/api/tipe-kamar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token.value}` },
        body: {
          nama_tipe_kamar: form.nama_tipe_kamar,
          harga: form.harga,
          deskripsi: form.deskripsi,
          fasilitas_tipe: form.fasilitas_tipe
        }
      })
      
      if (selectedFile.value && response.id_tipe_kamar) {
        fotoPath = await uploadFoto(response.id_tipe_kamar)
      }
    }
    
    closeModal()
    await fetchData()
    
  } catch (error) {
    console.error('Save error:', error)
    alert('Gagal menyimpan data')
  }
  
  loading.value = false
}

const openModal = (edit = false, item = null) => {
  isEdit.value = edit
  showModal.value = true
  fotoPreview.value = ''
  selectedFile.value = null
  
  if (edit && item) {
    editId.value = item.id_tipe_kamar
    form.nama_tipe_kamar = item.nama_tipe_kamar
    form.harga = item.harga
    form.deskripsi = item.deskripsi || ''
    form.fasilitas_tipe = item.fasilitas_tipe || ''
    form.foto = item.foto || null
  } else {
    editId.value = null
    form.nama_tipe_kamar = ''
    form.harga = ''
    form.deskripsi = ''
    form.fasilitas_tipe = ''
    form.foto = null
  }
}

const deleteData = async (item) => {
  if (confirm(`Hapus tipe kamar "${item.nama_tipe_kamar}"?`)) {
    await $fetch(`http://localhost:8000/api/tipe-kamar/${item.id_tipe_kamar}`, {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${token.value}` }
    })
    await fetchData()
  }
}

const closeModal = () => {
  showModal.value = false
  isEdit.value = false
  editId.value = null
  fotoPreview.value = ''
  selectedFile.value = null
  form.nama_tipe_kamar = ''
  form.harga = ''
  form.deskripsi = ''
  form.fasilitas_tipe = ''
  form.foto = null
}

const logout = () => {
  useCookie('token').value = null
  useCookie('user').value = null
  useState('user').value = null
  router.push('/login')
}

onMounted(fetchData)
</script>

<style scoped>
.line-clamp-1 {
  display: -webkit-box;
  -webkit-line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>