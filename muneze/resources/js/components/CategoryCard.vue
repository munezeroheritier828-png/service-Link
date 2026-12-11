<script setup>
defineProps({
  category: { type: Object, required: true },
});
</script>

<template>
  <router-link
    :to="{ path: '/find-service', query: { category: category.name } }"
    class="card block transition hover:shadow-md"
  >
    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-xl font-bold text-blue-700">
      {{ category.name[0] }}
    </div>
    <h3 class="font-semibold text-gray-800">{{ category.name }}</h3>
    <p class="text-sm text-gray-500">
      {{ category.providers }} {{ category.providers === 1 ? 'provider' : 'providers' }}
    </p>
  </router-link>
</template>