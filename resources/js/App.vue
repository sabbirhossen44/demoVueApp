<template>
  <div>
    <nav class="bg-blue-600 text-white p-4 flex gap-4">
      <router-link to="/">Home</router-link>
      <router-link to="/about">About</router-link>
      <router-link to="/category">Category</router-link>
    </nav>

    <div class="p-6">
      <router-view />
    </div>
  </div>
</template>

<script setup>
</script>
