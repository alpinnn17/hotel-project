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
        <NuxtLink to="/admin/kamar" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white shadow-sm">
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
          <h1 class="text-2xl font-bold text-white">Kamar Management</h1>
          <p class="text-gray-400 text-sm">Kelola unit kamar hotel</p>
        </div>
        <button @click="openModal(false)" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2 text-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          Tambah Kamar
        </button>
      </div>

      <!-- SEARCH & FILTER -->
      <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="relative">
          <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </div>
          <input 
            v-model="searchQuery" 
            type="text" 
            placeholder="Cari nomor kamar..." 
            class="w-full pl-10 pr-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
          >
        </div>

        <div class="relative">
          <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
          </div>
          <select 
            v-model="filterTipeKamar" 
            class="w-full pl-10 pr-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none cursor-pointer text-sm"
          >
            <option value="">Semua Tipe Kamar</option>
            <option v-for="tipe in tipeKamarList" :key="tipe.id_tipe_kamar" :value="tipe.id_tipe_kamar">
              {{ tipe.nama_tipe_kamar }}
            </option>
          </select>
        </div>

        <div class="relative">
          <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <select 
            v-model="filterStatus" 
            class="w-full pl-10 pr-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none cursor-pointer text-sm"
          >
            <option value="">Semua Status</option>
            <option value="tersedia">Tersedia</option>
            <option value="kotor">Kotor</option>
            <option value="perbaikan">Perbaikan</option>
          </select>
        </div>
      </div>

      <!-- Modal Tambah/Edit -->
      <div v-if="showModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 p-4">
        <div class="bg-gray-800 rounded-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
          <div class="sticky top-0 bg-gray-800 px-6 pt-6 pb-3 border-b border-gray-700">
            <h2 class="text-xl font-bold text-white">{{ isEdit ? 'Edit Kamar' : 'Tambah Kamar' }}</h2>
          </div>
          
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-gray-300 text-sm font-medium mb-1">Tipe Kamar</label>
              <select v-model="form.id_tipe_kamar" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="" disabled>Pilih Tipe Kamar</option>
                <option v-for="tipe in tipeKamarList" :key="tipe.id_tipe_kamar" :value="tipe.id_tipe_kamar">
                  {{ tipe.nama_tipe_kamar }} - Rp {{ formatPrice(tipe.harga) }}
                </option>
              </select>
            </div>
            <div>
              <label class="block text-gray-300 text-sm font-medium mb-1">Nomor Kamar</label>
              <input 
                v-model="form.nomor_kamar" 
                type="number" 
                :class="[
                  'w-full px-3 py-2 bg-gray-700 border rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500',
                  duplicateError ? 'border-red-500' : 'border-gray-600'
                ]"
                @input="checkDuplicate"
              >
              <p v-if="duplicateError" class="text-red-400 text-xs mt-1 flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ duplicateError }}
              </p>
            </div>
            <div>
              <label class="block text-gray-300 text-sm font-medium mb-1">Status</label>
              <select v-model="form.status_kamar" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="tersedia">Tersedia</option>
                <option value="kotor">Kotor</option>
                <option value="perbaikan">Perbaikan</option>
              </select>
            </div>
          </div>
          
          <div class="sticky bottom-0 bg-gray-800 px-6 py-4 border-t border-gray-700 flex justify-end gap-3">
            <button @click="closeModal" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-500 transition text-sm">Batal</button>
            <button 
              @click="saveData" 
              :disabled="loading || !!duplicateError || !form.nomor_kamar || !form.id_tipe_kamar" 
              class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ loading ? 'Menyimpan...' : 'Simpan' }}
            </button>
          </div>
        </div>
      </div>

      <!-- CARD VIEW -->
      <div v-if="filteredData.length > 0" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <div v-for="item in filteredData" :key="item.id_kamar" class="group bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-blue-500/50 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300">
          
          <div :class="{
            'relative px-3 py-2 text-center': true,
            'bg-gradient-to-r from-green-600/80 to-green-700/80': item.status_kamar === 'tersedia',
            'bg-gradient-to-r from-yellow-600/80 to-yellow-700/80': item.status_kamar === 'kotor',
            'bg-gradient-to-r from-red-600/80 to-red-700/80': item.status_kamar === 'perbaikan'
          }">
            <div class="flex justify-between items-center">
              <span class="text-xs text-white/70">Kamar</span>
              <span class="text-xs font-medium text-white px-2 py-0.5 bg-white/20 rounded-full">
                {{ item.status_kamar }}
              </span>
            </div>
            <h3 class="text-2xl font-bold text-white mt-1">No. {{ item.nomor_kamar }}</h3>
          </div>
          
          <div class="p-3">
            <div class="flex items-center justify-between mb-2">
              <span class="text-xs text-gray-400">Tipe Kamar</span>
              <span class="text-sm font-medium text-white">{{ item.tipe_kamar?.nama_tipe_kamar || '-' }}</span>
            </div>
            
            <div class="flex items-center justify-between mb-3">
              <span class="text-xs text-gray-400">Harga per Malam</span>
              <span class="text-sm font-bold text-green-400">Rp {{ formatPrice(item.tipe_kamar?.harga) }}</span>
            </div>
            
            <div class="flex gap-2 mt-2 pt-2 border-t border-gray-700">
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
      
      <!-- Empty State -->
      <div v-else class="bg-gray-800 rounded-xl border border-gray-700 p-8 text-center">
        <svg class="w-16 h-16 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        <p class="text-gray-400">{{ searchQuery || filterTipeKamar || filterStatus ? 'Tidak ada kamar yang sesuai filter' : 'Belum ada data kamar' }}</p>
        <button @click="openModal(false)" class="mt-3 px-3 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
          + Tambah Kamar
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
const searchQuery = ref('')
const filterTipeKamar = ref('')
const filterStatus = ref('')
const tipeKamarList = ref([])
const duplicateError = ref('')

const form = reactive({
  id_tipe_kamar: '',
  nomor_kamar: '',
  status_kamar: 'tersedia'
})

const data = ref([])

const getFotoUrl = (fotoPath) => {
  if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
  if (fotoPath.startsWith('http')) return fotoPath
  if (fotoPath.startsWith('/')) return `http://localhost:8000${fotoPath}`
  return `http://localhost:8000/${fotoPath}`
}

const filteredData = computed(() => {
  let filtered = data.value
  
  if (filterTipeKamar.value) {
    filtered = filtered.filter(item => item.id_tipe_kamar === filterTipeKamar.value)
  }
  
  if (filterStatus.value) {
    filtered = filtered.filter(item => item.status_kamar === filterStatus.value)
  }
  
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(item => 
      item.nomor_kamar?.toString().includes(query)
    )
  }
  
  return filtered
})

const formatPrice = (price) => {
  return price?.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") || '0'
}

// CEK DUPLIKAT NOMOR KAMAR
const checkDuplicate = () => {
  if (!form.nomor_kamar) {
    duplicateError.value = ''
    return false
  }
  
  const isDuplicate = data.value.some(item => 
    item.nomor_kamar == form.nomor_kamar &&
    (!isEdit.value || item.id_kamar !== editId.value)
  )
  
  if (isDuplicate) {
    duplicateError.value = `Kamar nomor ${form.nomor_kamar} sudah terdaftar!`
    return true
  } else {
    duplicateError.value = ''
    return false
  }
}

const fetchTipeKamar = async () => {
  try {
    const response = await $fetch('http://localhost:8000/api/tipe-kamar')
    tipeKamarList.value = response
  } catch (error) {
    console.error('Error fetch tipe kamar:', error)
  }
}

const fetchData = async () => {
  try {
    const response = await $fetch('http://localhost:8000/api/kamar', {
      headers: { Authorization: `Bearer ${token.value}` }
    })
    data.value = response
  } catch (error) {
    console.error('Error fetch kamar:', error)
    data.value = []
  }
}

const saveData = async () => {
  if (!form.nomor_kamar) {
    alert('Nomor kamar tidak boleh kosong!')
    return
  }
  
  if (!form.id_tipe_kamar) {
    alert('Pilih tipe kamar terlebih dahulu!')
    return
  }
  
  // Cek duplikat sebelum save
  if (checkDuplicate()) {
    return
  }
  
  loading.value = true
  
  try {
    if (isEdit.value) {
      await $fetch(`http://localhost:8000/api/kamar/${editId.value}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token.value}` },
        body: form
      })
      alert('✅ Kamar berhasil diupdate!')
    } else {
      await $fetch('http://localhost:8000/api/kamar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token.value}` },
        body: form
      })
      alert('✅ Kamar berhasil ditambahkan!')
    }
    closeModal()
    await fetchData()
  } catch (error) {
    console.error('Save error:', error)
    alert('❌ Gagal menyimpan data: ' + (error.data?.message || error.message))
  }
  
  loading.value = false
}

const openModal = (edit = false, item = null) => {
  isEdit.value = edit
  showModal.value = true
  duplicateError.value = ''
  
  if (edit && item) {
    editId.value = item.id_kamar
    form.id_tipe_kamar = item.id_tipe_kamar
    form.nomor_kamar = item.nomor_kamar
    form.status_kamar = item.status_kamar
  } else {
    editId.value = null
    form.id_tipe_kamar = ''
    form.nomor_kamar = ''
    form.status_kamar = 'tersedia'
  }
}

const editData = (item) => {
  openModal(true, item)
}

const deleteData = async (item) => {
  if (confirm(`Hapus kamar nomor ${item.nomor_kamar}?`)) {
    try {
      await $fetch(`http://localhost:8000/api/kamar/${item.id_kamar}`, {
        method: 'DELETE',
        headers: { Authorization: `Bearer ${token.value}` }
      })
      alert('✅ Kamar berhasil dihapus!')
      await fetchData()
    } catch (error) {
      console.error('Delete error:', error)
      alert('❌ Gagal menghapus kamar')
    }
  }
}

const closeModal = () => {
  showModal.value = false
  isEdit.value = false
  editId.value = null
  duplicateError.value = ''
  form.id_tipe_kamar = ''
  form.nomor_kamar = ''
  form.status_kamar = 'tersedia'
}

const logout = () => {
  useCookie('token').value = null
  useCookie('user').value = null
  useState('user').value = null
  router.push('/login')
}

onMounted(async () => {
  await Promise.all([fetchTipeKamar(), fetchData()])
})
</script>