<script setup>
import { ref, watch, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';
import ProviderCard from '../components/ProviderCard.vue';

const route = useRoute();

const q = ref(route.query.q || '');
const category = ref(route.query.category || '');
const location = ref(route.query.location || '');
const sort = ref('rating');

const providers = ref([]);
const categories = ref([]);
const loading = ref(true);
const error = ref('');

async function load() {
  loading.value = true;
  error.value = '';
  try {
    const { data } = await axios.get('/api/providers', {
      params: { q: q.value, category: category.value, location: location.value, sort: sort.value },
    });
    providers.value = data;
  } catch (e) {
    error.value = 'We cannot load the providers now. Please try again.';
  } finally {
    loading.value = false;
  }
}

// Search again 0.3 second after the person stops typing
let timer;
watch([q, category, location, sort], () => {
  clearTimeout(timer);
  timer = setTimeout(load, 300);
});

function clearFilters() {
  q.value = '';
  category.value = '';
  location.value = '';
  sort.value = 'rating';
}

onMounted(async () => {
  try {
    const { data } = await axios.get('/api/categories');
    categories.value = data;
  } catch (e) {}
  load();
});
</script>

<template>
  <div class="container-page section">
    <h1 class="mb-6 text-3xl font-bold text-gray-800">Find a service</h1>

    <div class="card grid gap-3 md:grid-cols-5">
      <input v-model="q" class="input md:col-span-2" type="text" placeholder="Search a service or a name" />
      <select v-model="category" class="input">
        <option value="">All categories</option>
        <option v-for="c in categories" :key="c.id" :value="c.name">{{ c.name }}</option>
      </select>
      <input v-model="location" class="input" type="text" placeholder="Any location" />
      <select v-model="sort" class="input">
        <option value="rating">Best rated</option>
        <option value="price">Lowest price</option>
      </select>
    </div>

    <div class="my-4 flex items-center justify-between">
      <p class="text-sm text-gray-600">
        {{ loading ? 'Loading...' : `${providers.length} provider(s) found` }}
      </p>
      <button class="text-sm text-blue-600 hover:underline" @click="clearFilters">Clear filters</button>
    </div>

    <p v-if="error" class="card text-red-700">{{ error }}</p>
    <p v-else-if="!loading && providers.length === 0" class="card text-gray-600">
      No provider found. Try another search.
    </p>

    <div class="grid-3">
      <ProviderCard v-for="p in providers" :key="p.id" :provider="p" />
    </div>
  </div>
</template>