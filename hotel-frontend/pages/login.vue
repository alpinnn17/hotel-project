<template>
  <div class="min-h-screen bg-cover bg-center bg-no-repeat flex items-center justify-center p-4" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&w=1600&h=900&fit=crop');">
    <!-- Overlay gradien modern -->
    <div class="absolute inset-0 bg-gradient-to-br from-black/80 via-black/60 to-black/80"></div>
    
    <div class="relative z-10 w-full max-w-md">
      <!-- Title -->
      <div class="text-center mb-8">
        <div class="inline-block">
          <h1 class="text-4xl font-bold text-white tracking-tight mb-2">Alfin Hotel</h1>
          <div class="h-0.5 w-12 bg-gradient-to-r from-blue-500 to-purple-500 mx-auto rounded-full"></div>
        </div>
        <p class="text-gray-300 text-sm mt-3 font-light">Sistem Manajemen Hotel Terpercaya</p>
      </div>

      <!-- Card -->
      <div class="bg-gray-900/90 backdrop-blur-xl rounded-2xl shadow-2xl border border-gray-700 overflow-hidden">
        <!-- Tabs -->
        <div class="flex border-b border-gray-700">
          <button
            @click="activeTab = 'login'"
            :class="[
              'flex-1 py-3.5 text-center font-medium transition-all duration-300 text-sm relative',
              activeTab === 'login' 
                ? 'text-white' 
                : 'text-gray-400 hover:text-gray-200'
            ]"
          >
            <span class="relative z-10">Login</span>
            <div v-if="activeTab === 'login'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full"></div>
          </button>
          <button
            @click="activeTab = 'register'"
            :class="[
              'flex-1 py-3.5 text-center font-medium transition-all duration-300 text-sm relative',
              activeTab === 'register' 
                ? 'text-white' 
                : 'text-gray-400 hover:text-gray-200'
            ]"
          >
            <span class="relative z-10">Daftar</span>
            <div v-if="activeTab === 'register'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full"></div>
          </button>
        </div>

        <!-- Form Login -->
        <div v-if="activeTab === 'login'" class="p-6 space-y-5">
          <div>
            <label class="block text-gray-300 text-xs font-medium mb-1.5">Login Sebagai</label>
            <select
              v-model="loginRole"
              class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition cursor-pointer"
            >
              <option value="" disabled class="text-gray-400">Pilih Role</option>
              <option value="admin">Admin</option>
              <option value="resepsionis">Resepsionis</option>
              <option value="tamu">Tamu</option>
            </select>
          </div>

          <div>
            <label class="block text-gray-300 text-xs font-medium mb-1.5">Alamat Email</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                </svg>
              </div>
              <input
                v-model="loginEmail"
                type="email"
                required
                class="w-full pl-9 pr-3 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                placeholder="Masukkan alamat email"
              />
            </div>
          </div>

          <div>
            <label class="block text-gray-300 text-xs font-medium mb-1.5">Kata Sandi</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
              </div>
              <input
                v-model="loginPassword"
                :type="showLoginPassword ? 'text' : 'password'"
                required
                class="w-full pl-9 pr-9 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                placeholder="Masukkan kata sandi"
              />
              <button
                type="button"
                @click="showLoginPassword = !showLoginPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center"
              >
                <svg v-if="!showLoginPassword" class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                <svg v-else class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                </svg>
              </button>
            </div>
          </div>

          <div class="text-right">
            <button 
              @click="openForgotPasswordModal = true" 
              class="text-blue-400 text-xs hover:underline"
            >
              Lupa Password?
            </button>
          </div>

          <div v-if="loginError" class="p-2.5 bg-red-900/50 border border-red-700 rounded-xl text-red-400 text-xs text-center">
            {{ loginError }}
          </div>

          <button
            @click="handleLogin"
            :disabled="loginLoading"
            class="w-full py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 transform hover:scale-[1.02] disabled:opacity-50 text-sm"
          >
            <span v-if="loginLoading" class="flex items-center justify-center gap-2">
              <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Memproses...
            </span>
            <span v-else>Masuk</span>
          </button>
        </div>

        <!-- Form Register -->
        <div v-if="activeTab === 'register'" class="p-6 space-y-5">
          <div class="bg-emerald-900/30 border border-emerald-700 rounded-xl p-2.5 text-center">
            <p class="text-emerald-400 text-xs">✨ Pendaftaran khusus untuk <strong>Tamu Hotel</strong></p>
          </div>

          <div>
            <label class="block text-gray-300 text-xs font-medium mb-1.5">Nama Lengkap</label>
            <input
              v-model="registerName"
              type="text"
              required
              class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
              placeholder="Nama lengkap Anda"
            />
          </div>

          <div>
            <label class="block text-gray-300 text-xs font-medium mb-1.5">Alamat Email</label>
            <input
              v-model="registerEmail"
              type="email"
              required
              class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
              placeholder="email@example.com"
            />
          </div>

          <div>
            <label class="block text-gray-300 text-xs font-medium mb-1.5">No Telepon</label>
            <input
              v-model="registerPhone"
              type="tel"
              required
              class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
              placeholder="0812-3456-7890"
            />
          </div>

          <div>
            <label class="block text-gray-300 text-xs font-medium mb-1.5">Kata Sandi</label>
            <input
              v-model="registerPassword"
              :type="showRegisterPassword ? 'text' : 'password'"
              required
              class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
              placeholder="Minimal 6 karakter"
            />
          </div>

          <div>
            <label class="block text-gray-300 text-xs font-medium mb-1.5">Konfirmasi Kata Sandi</label>
            <input
              v-model="registerPasswordConfirmation"
              :type="showRegisterPassword ? 'text' : 'password'"
              required
              class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
              placeholder="Ulangi kata sandi"
            />
            <button
              type="button"
              @click="showRegisterPassword = !showRegisterPassword"
              class="text-xs text-gray-400 mt-1 hover:text-gray-300"
            >
              {{ showRegisterPassword ? 'Sembunyikan' : 'Tampilkan' }} kata sandi
            </button>
          </div>

          <div v-if="registerError" class="p-2.5 bg-red-900/50 border border-red-700 rounded-xl text-red-400 text-xs text-center">
            {{ registerError }}
          </div>

          <div v-if="registerSuccess" class="p-2.5 bg-emerald-900/50 border border-emerald-700 rounded-xl text-emerald-400 text-xs text-center">
            {{ registerSuccess }}
          </div>

          <button
            @click="handleRegister"
            :disabled="registerLoading"
            class="w-full py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white font-semibold rounded-xl hover:from-emerald-700 hover:to-emerald-800 transition-all duration-300 transform hover:scale-[1.02] disabled:opacity-50 text-sm"
          >
            <span v-if="registerLoading" class="flex items-center justify-center gap-2">
              <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Memproses...
            </span>
            <span v-else>Daftar Sekarang</span>
          </button>
        </div>

        <div class="p-3 border-t border-gray-700 text-center">
          <p class="text-gray-500 text-xs">Alfin Hotel - Sistem Manajemen Hotel Terpercaya</p>
        </div>
      </div>
    </div>

    <!-- Modal Lupa Password -->
    <div v-if="openForgotPasswordModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 p-4">
      <div class="bg-gray-800 rounded-xl w-full max-w-sm p-5">
        <h2 class="text-lg font-bold text-white mb-3">Lupa Password</h2>
        
        <div v-if="!resetStep">
          <div class="space-y-3">
            <div>
              <label class="block text-gray-300 text-xs mb-1">Role</label>
              <select v-model="forgotRole" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm">
                <option value="" disabled>Pilih Role</option>
                <option value="admin">Admin</option>
                <option value="resepsionis">Resepsionis</option>
                <option value="tamu">Tamu</option>
              </select>
            </div>
            <div>
              <label class="block text-gray-300 text-xs mb-1">Email</label>
              <input v-model="forgotEmail" type="email" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm" placeholder="Masukkan email">
            </div>
            <div v-if="forgotError" class="p-2 bg-red-900/50 text-red-400 text-xs rounded text-center">{{ forgotError }}</div>
            <div v-if="forgotSuccess" class="p-2 bg-green-900/50 text-green-400 text-xs rounded text-center">{{ forgotSuccess }}</div>
            <button @click="sendResetCode" :disabled="forgotLoading" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 text-sm">
              {{ forgotLoading ? 'Mengirim...' : 'Kirim Kode' }}
            </button>
          </div>
        </div>
        
        <div v-else>
          <div class="space-y-3">
            <div>
              <label class="block text-gray-300 text-xs mb-1">Kode Verifikasi</label>
              <input v-model="resetKode" type="text" maxlength="6" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm" placeholder="6 digit kode">
            </div>
            <div>
              <label class="block text-gray-300 text-xs mb-1">Password Baru</label>
              <input v-model="resetPassword" type="password" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm" placeholder="Minimal 6 karakter">
            </div>
            <div>
              <label class="block text-gray-300 text-xs mb-1">Konfirmasi Password Baru</label>
              <input v-model="resetPasswordConfirm" type="password" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white text-sm" placeholder="Ulangi password baru">
            </div>
            <div v-if="resetError" class="p-2 bg-red-900/50 text-red-400 text-xs rounded text-center">{{ resetError }}</div>
            <div v-if="resetSuccess" class="p-2 bg-green-900/50 text-green-400 text-xs rounded text-center">{{ resetSuccess }}</div>
            <div class="flex gap-2">
              <button @click="resetStep = false" class="flex-1 bg-gray-600 text-white py-2 rounded-lg hover:bg-gray-700 text-sm">Kembali</button>
              <button @click="submitReset" :disabled="resetLoading" class="flex-1 bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 text-sm">
                {{ resetLoading ? 'Memproses...' : 'Reset Password' }}
              </button>
            </div>
          </div>
        </div>
        
        <div class="mt-3 text-center">
          <button @click="closeForgotModal" class="text-gray-400 text-xs hover:text-gray-300">Batal</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const router = useRouter()

const activeTab = ref('login')

// Login
const loginRole = ref('')
const loginEmail = ref('')
const loginPassword = ref('')
const showLoginPassword = ref(false)
const loginLoading = ref(false)
const loginError = ref('')

// Register
const registerName = ref('')
const registerEmail = ref('')
const registerPhone = ref('')
const registerPassword = ref('')
const registerPasswordConfirmation = ref('')
const showRegisterPassword = ref(false)
const registerLoading = ref(false)
const registerError = ref('')
const registerSuccess = ref('')

// Forgot Password
const openForgotPasswordModal = ref(false)
const resetStep = ref(false)
const forgotRole = ref('')
const forgotEmail = ref('')
const forgotLoading = ref(false)
const forgotError = ref('')
const forgotSuccess = ref('')
const resetKode = ref('')
const resetPassword = ref('')
const resetPasswordConfirm = ref('')
const resetLoading = ref(false)
const resetError = ref('')
const resetSuccess = ref('')

const handleLogin = async () => {
  loginLoading.value = true
  loginError.value = ''
  
  if (!loginRole.value) {
    loginError.value = 'Pilih role terlebih dahulu'
    loginLoading.value = false
    return
  }
  
  try {
    const response = await $fetch('http://localhost:8000/api/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: { email: loginEmail.value, password: loginPassword.value }
    })
    
    if (response.success) {
      const userRole = response.user.role
      
      if (userRole !== loginRole.value) {
        loginError.value = `Akun ini bukan akun ${loginRole.value}. Silakan pilih role yang sesuai.`
        loginLoading.value = false
        return
      }
      
      let fotoValue = response.user.foto
      if (fotoValue === 'null' || fotoValue === '' || !fotoValue) {
        fotoValue = null
      }
      
      const userData = {
        id_user: response.user.id_user,
        nama_user: response.user.nama_user,
        email: response.user.email,
        no_telepon: response.user.no_telepon || '',
        role: response.user.role,
        foto: fotoValue
      }
      
      useCookie('token').value = response.token
      useCookie('user').value = userData
      useState('user').value = userData
      
      sessionStorage.removeItem('redirectAfterLogin')
      
      if (userRole === 'admin') {
        router.push('/admin/dashboard')
      } else if (userRole === 'resepsionis') {
        router.push('/resepsionis/dashboard')
      } else {
        router.push('/tamu/dashboard')
      }
    }
  } catch (error) {
    loginError.value = error.data?.message || 'Login gagal'
  }
  
  loginLoading.value = false
}

const handleRegister = async () => {
  registerLoading.value = true
  registerError.value = ''
  registerSuccess.value = ''
  
  if (registerPassword.value !== registerPasswordConfirmation.value) {
    registerError.value = 'Password tidak sama'
    registerLoading.value = false
    return
  }
  
  try {
    const response = await $fetch('http://localhost:8000/api/register', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: {
        nama_user: registerName.value,
        email: registerEmail.value,
        no_telepon: registerPhone.value,
        password: registerPassword.value,
        password_confirmation: registerPasswordConfirmation.value,
        role: 'tamu'
      }
    })
    
    if (response.success) {
      registerName.value = ''
      registerEmail.value = ''
      registerPhone.value = ''
      registerPassword.value = ''
      registerPasswordConfirmation.value = ''
      
      registerSuccess.value = 'Registrasi berhasil! Silakan login.'
      
      setTimeout(() => {
        registerSuccess.value = ''
        activeTab.value = 'login'
      }, 2000)
    }
  } catch (error) {
    registerError.value = error.data?.message || 'Register gagal'
  }
  
  registerLoading.value = false
}

const sendResetCode = async () => {
  forgotLoading.value = true
  forgotError.value = ''
  forgotSuccess.value = ''
  
  if (!forgotRole.value) {
    forgotError.value = 'Pilih role terlebih dahulu'
    forgotLoading.value = false
    return
  }
  
  try {
    const response = await $fetch('http://localhost:8000/api/forgot-password/send-code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: {
        email: forgotEmail.value,
        role: forgotRole.value
      }
    })
    
    if (response.success) {
      forgotSuccess.value = response.message
      setTimeout(() => {
        resetStep.value = true
        forgotSuccess.value = ''
      }, 1500)
    }
  } catch (error) {
    forgotError.value = error.data?.message || 'Gagal mengirim kode'
  }
  
  forgotLoading.value = false
}

const submitReset = async () => {
  resetLoading.value = true
  resetError.value = ''
  resetSuccess.value = ''
  
  if (resetPassword.value !== resetPasswordConfirm.value) {
    resetError.value = 'Password tidak sama'
    resetLoading.value = false
    return
  }
  
  if (resetPassword.value.length < 6) {
    resetError.value = 'Password minimal 6 karakter'
    resetLoading.value = false
    return
  }
  
  try {
    const response = await $fetch('http://localhost:8000/api/forgot-password/reset', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: {
        email: forgotEmail.value,
        role: forgotRole.value,
        kode: resetKode.value,
        password: resetPassword.value,
        password_confirmation: resetPasswordConfirm.value
      }
    })
    
    if (response.success) {
      resetSuccess.value = response.message
      setTimeout(() => {
        closeForgotModal()
        loginEmail.value = forgotEmail.value
        loginRole.value = forgotRole.value
      }, 1500)
    }
  } catch (error) {
    resetError.value = error.data?.message || 'Gagal reset password'
  }
  
  resetLoading.value = false
}

const closeForgotModal = () => {
  openForgotPasswordModal.value = false
  resetStep.value = false
  forgotRole.value = ''
  forgotEmail.value = ''
  forgotError.value = ''
  forgotSuccess.value = ''
  resetKode.value = ''
  resetPassword.value = ''
  resetPasswordConfirm.value = ''
  resetError.value = ''
  resetSuccess.value = ''
}
</script>