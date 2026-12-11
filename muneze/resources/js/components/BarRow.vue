<script setup>
import { computed } from 'vue';

const props = defineProps({
  label: String,
  value: Number,
  max: Number,
  color: { type: String, default: 'blue' },
});

const pct = computed(() =>
  props.value && props.max ? Math.max(4, Math.round((props.value / props.max) * 100)) : 0
);

const bar = computed(() => ({
  blue: 'bg-blue-500',
  green: 'bg-green-500',
  yellow: 'bg-yellow-500',
  red: 'bg-red-500',
  gray: 'bg-gray-400',
  purple: 'bg-purple-500',
}[props.color]));
</script>

<template>
  <div>
    <div class="mb-1 flex justify-between text-sm">
      <span class="text-gray-700">{{ label }}</span>
      <span class="font-semibold text-gray-800">{{ value }}</span>
    </div>
    <div class="h-2 rounded-full bg-gray-100">
      <div class="h-2 rounded-full" :class="bar" :style="{ width: pct + '%' }"></div>
    </div>
  </div>
</template>