<template>
    <div class="w-1/2 mx-auto p-4 shadow-lg">
        <h2 class="text-xl font-bold mb-4">Category Details</h2>
        <div v-if="category">
            <p><strong>ID:</strong> {{ category.id }}</p>
            <p><strong>Name:</strong> {{ category.name }}</p>
            <p><strong>Slug:</strong> {{ category.slug }}</p>
            <p><strong>Description:</strong> {{ category.description }}</p>
        </div>
        <div v-else>
            Loading...
        </div>
        <router-link :to="`/category`">Back</router-link>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const category = ref(null)
onMounted(async () => {
    try {
        const response = await axios.get(`http://127.0.0.1:8000/api/category/${route.params.id}/details`)
        category.value = response.data.category
    } catch (error) {
        console.error("Error fetching category details:", error)
    }
})
</script>
