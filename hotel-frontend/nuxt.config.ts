export default defineNuxtConfig({
  devtools: { enabled: true },
  modules: ['@nuxtjs/tailwindcss', '@pinia/nuxt'],
  css: ['~/assets/css/tailwind.css'],
  compatibilityDate: '2025-04-01',
  
  // HAPUS atau COMMENT bagian ini:
  // routeRules: {
  //   '/': { redirect: '/login' }
  // }
})