export default defineNuxtRouteMiddleware((to, from) => {
  const token = useCookie('token')
  const userCookie = useCookie('user')
  const userState = useState('user')
  
  // Daftar halaman yang bisa diakses TANPA login (PUBLIC)
  const publicPages = [
    '/',              // landing page
    '/login',         // halaman login
    '/register',      // halaman register
    '/cek-pesanan',   // cek pesanan tanpa login
    '/kamar',         // daftar kamar public
    '/fasilitas',     // halaman fasilitas
    '/kontak'         // halaman kontak
  ]
  
  // Cek apakah halaman saat ini termasuk public
  const isPublicPage = publicPages.some(page => {
    if (page === '/kamar') {
      // Ini akan mengcover /kamar dan /kamar/1, /kamar/2, dll
      return to.path === '/kamar' || to.path.startsWith('/kamar/')
    }
    return to.path === page
  })
  
  // DEBUG: Lihat di console browser
  if (process.client) {
    console.log('📍 Path:', to.path)
    console.log('🔓 Is Public:', isPublicPage)
    console.log('🔑 Token:', !!token.value)
    console.log('👤 User:', userState.value?.role)
  }
  
  // Jika halaman public, izinkan akses tanpa cek login
  if (isPublicPage) {
    return
  }
  
  // Load user dari cookie ke state dengan validasi
  if (userCookie.value) {
    if (userCookie.value.foto === 'null' || userCookie.value.foto === '' || !userCookie.value.foto) {
      userCookie.value.foto = null
    }
    userState.value = userCookie.value
  }
  
  // Jika belum login, redirect ke login
  if (!token.value || !userState.value) {
    // Simpan halaman tujuan setelah login
    sessionStorage.setItem('redirectAfterLogin', to.path)
    return navigateTo('/login')
  }
  
  const role = userState.value.role
  const path = to.path
  
  // Redirect berdasarkan role jika mencoba akses halaman yang salah
  if (role === 'admin' && !path.startsWith('/admin')) {
    return navigateTo('/admin/dashboard')
  }
  
  if (role === 'resepsionis' && !path.startsWith('/resepsionis')) {
    return navigateTo('/resepsionis/dashboard')
  }
  
  if (role === 'tamu' && !path.startsWith('/tamu')) {
    return navigateTo('/tamu/dashboard')
  }
})