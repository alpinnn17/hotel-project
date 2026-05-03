export default defineNuxtPlugin(() => {
  const userCookie = useCookie('user')
  const userState = useState('user')
  
  // Load user dari cookie ke state
  if (userCookie.value) {
    // Validasi foto tidak null/undefined
    if (userCookie.value.foto === 'null' || userCookie.value.foto === '' || !userCookie.value.foto) {
      userCookie.value.foto = null
    }
    userState.value = userCookie.value
  }
})