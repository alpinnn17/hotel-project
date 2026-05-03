<template>
  <div>
    <NuxtPage />
  </div>
</template>

<script setup lang="ts">
// Redirect ke login jika di root
if (window.location.pathname === '/') {
  navigateTo('/')
}
</script>