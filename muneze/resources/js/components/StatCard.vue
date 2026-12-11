<script setup>
import { computed } from 'vue';

const props = defineProps({
  label: String,
  value: String,
  note: String,
  tone: { type: String, default: 'muted' },
  accent: { type: String, default: 'gray' },
});

const toneClass = computed(() => ({
  success: 'text-green-600',
  warning: 'text-yellow-700',
  muted: 'text-gray-500',
}[props.tone]));

const accentClass = computed(() => ({
  blue: 'border-blue-500',
  green: 'border-green-500',
  yellow: 'border-yellow-500',
  purple: 'border-purple-500',
  gray: 'border-gray-300',
}[props.accent]));
</script>

<template>
  <div class="card border-t-4" :class="accentClass">
    <p class="text-sm text-gray-600">{{ label }}</p>
    <p class="text-3xl font-bold text-gray-800">{{ value }}</p>
    <p class="text-sm" :class="toneClass">{{ note }}</p>
  </div>
</template>