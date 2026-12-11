<script setup>
import { computed } from 'vue';

const props = defineProps({
  title: String,
  subtitle: String,
  color: { type: String, default: 'blue' },
});

const bg = computed(() => ({
  blue: 'bg-blue-700',
  green: 'bg-green-700',
  purple: 'bg-purple-700',
}[props.color]));
</script>

<template>
  <section
    class="flex flex-col gap-4 rounded-xl p-6 text-white sm:flex-row sm:items-center sm:justify-between"
    :class="bg"
  >
    <div>
      <h2 class="text-2xl font-bold">{{ title }}</h2>
      <p class="mt-1 text-sm text-white/80">{{ subtitle }}</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <slot />
    </div>
  </section>
</template>