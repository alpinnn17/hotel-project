// composables/useAuth.js
export const useAuth = () => {
  const router = useRouter()
  const token = useCookie('token')
  const userCookie = useCookie('user')
  const userState = useState('user')

  const logout = () => {
    token.value = null
    userCookie.value = null
    userState.value = null
    sessionStorage.removeItem('redirectAfterLogin')
    router.push('/')
  }

  return { logout }
}