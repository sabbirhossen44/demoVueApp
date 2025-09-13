<template>
  <div class=" w-1/2 mx-auto">
    <div class="p-4 shadow-lg">
      <table class="table-auto w-full">
        <thead>
          <tr class="text-left border-b-2">
            <th>Song</th>
            <th>Artist</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="category in categories" :key="category.id">
            <td>{{ category.name }}</td>
            <td>{{ category.slug }}</td>
            <td>
              <router-link :to="`/category/${category.id}/details`">Details</router-link>
            </td>
          </tr>
          <!-- {{ categories }} -->
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const categories = ref([])

onMounted(async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/category')
    categories.value = response.data.categories 
  } catch (error) {
    console.error("Error fetching categories:", error)
  }
})
</script>

