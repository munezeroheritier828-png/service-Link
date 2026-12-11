<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import CategoryCard from '../components/CategoryCard.vue';

const categories = ref([]);

onMounted(async () => {
  try {
    const { data } = await axios.get('/api/categories');
    categories.value = data;
  } catch (e) {}
});
</script>

<template>
  <div class="container-page section">
    <h1 class="text-4xl font-bold text-gray-800">Our services</h1>
    <p class="mb-6 mt-2 max-w-xl text-gray-600">
      Choose a category to see the providers who offer it.
    </p>

    <div class="grid-4">
      <CategoryCard v-for="c in categories" :key="c.id" :category="c" />
    </div>

    <div class="mt-8 flex flex-col items-start justify-between gap-4 rounded-xl bg-blue-700 p-8 sm:flex-row sm:items-center">
      <div>
        <h2 class="text-2xl font-bold text-white">Do you offer a service?</h2>
        <p class="text-blue-100">Join ServiceLink and get new customers.</p>
      </div>
      <router-link :to="{ path: '/register', query: { as: 'provider' } }" class="btn btn-white">
        Provider
      </router-link>
    </div>
  </div>
</template>