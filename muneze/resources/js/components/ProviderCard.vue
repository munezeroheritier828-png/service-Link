<script setup>
defineProps({
  provider: { type: Object, required: true },
});
</script>

<template>
  <article class="card flex flex-col gap-3">
    <div class="flex items-center gap-3">
      <div class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-100 text-lg font-semibold text-blue-700">
        {{ provider.initials }}
      </div>
      <div>
        <h3 class="text-lg font-semibold text-gray-800">{{ provider.name }}</h3>
        <p class="text-sm text-gray-600">{{ provider.title }} · {{ provider.category }}</p>
      </div>
    </div>

    <p class="text-sm text-gray-600">
      <template v-if="provider.reviews">{{ provider.rating }} rating · {{ provider.reviews }} reviews</template>
      <template v-else>New provider · no reviews yet</template>
    </p>
    <p class="text-sm text-gray-500">{{ provider.location }}</p>
    <p class="text-sm font-semibold text-blue-700">From ${{ provider.price }} / {{ provider.unit }}</p>

    <router-link :to="`/provider/${provider.id}`" class="btn btn-primary w-full">
      View profile
    </router-link>
  </article>
</template>