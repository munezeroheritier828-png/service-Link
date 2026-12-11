<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import CategoryCard from '../components/CategoryCard.vue';
import ProviderCard from '../components/ProviderCard.vue';

const router = useRouter();
const service = ref('');
const location = ref('');

const categories = ref([]);
const providers = ref([]);

// The 4 categories with the most providers
const popular = computed(() =>
  [...categories.value].sort((a, b) => b.providers - a.providers).slice(0, 4)
);
const topProviders = computed(() => providers.value.slice(0, 3));

const steps = [
  { n: 1, title: 'Search', text: 'Choose a service and a location.' },
  { n: 2, title: 'Choose a provider', text: 'Compare ratings, prices and reviews.' },
  { n: 3, title: 'Send a request', text: 'The provider answers and you agree on the job.' },
];

const reasons = [
  { title: 'Trusted providers', text: 'The admin checks every provider before customers can see it.' },
  { title: 'Clear prices', text: 'You see the price and the reviews before you choose.' },
  { title: 'Fast and simple', text: 'Send a request in one minute and get an answer soon.' },
];

function search() {
  router.push({ path: '/find-service', query: { q: service.value, location: location.value } });
}

onMounted(async () => {
  try {
    const [c, p] = await Promise.all([axios.get('/api/categories'), axios.get('/api/providers')]);
    categories.value = c.data;
    providers.value = p.data;
  } catch (e) {
    // the page still opens, only without data
  }
});
</script>

<template>
  <section class="bg-blue-50">
    <div class="container-page py-16">
      <h1 class="max-w-2xl text-4xl font-bold text-gray-800 md:text-5xl">
        Find trusted service providers near you
      </h1>
      <p class="mt-4 max-w-xl text-lg text-gray-600">
        Search a service, compare providers and send a request in a few clicks.
      </p>

      <form @submit.prevent="search" class="card mt-8 flex flex-col gap-3 sm:flex-row">
        <input v-model="service" class="input" type="text" placeholder="What service do you need?" />
        <input v-model="location" class="input" type="text" placeholder="Location" />
        <button type="submit" class="btn btn-primary px-8">Search</button>
      </form>
    </div>
  </section>

  <section class="container-page section">
    <div class="mb-4 flex items-center justify-between">
      <h2 class="text-2xl font-bold text-gray-800">Popular services</h2>
      <router-link to="/services" class="text-blue-600 hover:underline">See all services</router-link>
    </div>
    <div class="grid-4">
      <CategoryCard v-for="c in popular" :key="c.id" :category="c" />
    </div>
  </section>

  <section class="container-page pb-10">
    <h2 class="section-title">How it works</h2>
    <div class="grid-3">
      <div v-for="s in steps" :key="s.n" class="card">
        <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 font-bold text-white">
          {{ s.n }}
        </div>
        <h3 class="text-lg font-semibold">{{ s.title }}</h3>
        <p class="mt-1 text-sm text-gray-600">{{ s.text }}</p>
      </div>
    </div>
  </section>

  <section class="container-page pb-10">
    <div class="mb-4 flex items-center justify-between">
      <h2 class="text-2xl font-bold text-gray-800">Top providers</h2>
      <router-link to="/find-service" class="text-blue-600 hover:underline">Find more</router-link>
    </div>
    <p v-if="topProviders.length === 0" class="card text-gray-600">No provider yet.</p>
    <div class="grid-3">
      <ProviderCard v-for="p in topProviders" :key="p.id" :provider="p" />
    </div>
  </section>

  <section class="container-page pb-10">
    <h2 class="section-title">Why ServiceLink?</h2>
    <div class="grid-3">
      <div v-for="r in reasons" :key="r.title" class="card">
        <h3 class="text-lg font-semibold text-blue-700">{{ r.title }}</h3>
        <p class="mt-2 text-sm text-gray-600">{{ r.text }}</p>
      </div>
    </div>
  </section>

  <section class="container-page pb-14">
    <div class="flex flex-col items-start justify-between gap-4 rounded-xl bg-blue-700 p-8 sm:flex-row sm:items-center">
      <div>
        <h2 class="text-2xl font-bold text-white">Do you offer a service?</h2>
        <p class="text-blue-100">Make a free account and get new customers.</p>
      </div>
      <router-link :to="{ path: '/register', query: { as: 'provider' } }" class="btn btn-white">
        Join as a provider
      </router-link>
    </div>
  </section>
</template>