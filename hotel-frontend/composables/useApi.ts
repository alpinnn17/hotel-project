export const useApi = () => {
  const login = async (email: string, password: string) => {
    try {
      const response = await $fetch('http://localhost:8000/api/login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: {
          email: email,
          password: password
        }
      })
      
      return { success: true, data: response }
    } catch (error: any) {
      console.error('Login error:', error)
      return { success: false, error: error.data?.message || 'Login gagal' }
    }
  }
  
  return {
    login
  }
}