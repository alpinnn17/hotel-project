<template>
  <div class="container mx-auto px-6">
    <div class="grid md:grid-cols-2 gap-12">
      <div>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Hubungi Kami</h1>
        <p class="text-gray-500 mb-8">Ada pertanyaan? Silakan hubungi tim kami</p>
        <div class="space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center"><span class="text-xl">📍</span></div>
            <div><p class="font-medium">Alamat</p><p class="text-gray-500">Jl. Hotel Bintang No. 123, Jakarta</p></div>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center"><span class="text-xl">📞</span></div>
            <div><p class="font-medium">Telepon</p><p class="text-gray-500">+62 812 3456 7890</p></div>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center"><span class="text-xl">✉️</span></div>
            <div><p class="font-medium">Email</p><p class="text-gray-500">info@alfinhotel.com</p></div>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center"><span class="text-xl">🕐</span></div>
            <div><p class="font-medium">Jam Operasional</p><p class="text-gray-500">24 Jam / 7 Hari</p></div>
          </div>
        </div>
      </div>
      <div>
        <div class="bg-gray-100 rounded-xl p-4 h-80">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.52125798569!2d106.819561!3d-6.194741!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f91c6cc5ab9d%3A0x601b8c6f5c9c5c8d!2sJakarta!5e0!3m2!1sen!2sid!4v1699999999999!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({ layout: 'default', middleware: 'auth' })
</script>