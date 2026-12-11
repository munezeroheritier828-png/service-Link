<script setup>
defineProps({
  modelValue: String,
  items: { type: Array, required: true },
});
defineEmits(['update:modelValue']);
</script>

<template>
  <div class="flex flex-wrap gap-2">
    <button
      v-for="item in items"
      :key="item.value"
      type="button"
      class="rounded-full px-4 py-1 text-sm"
      :class="modelValue === item.value
        ? 'bg-blue-600 text-white'
        : 'border border-gray-300 bg-white text-gray-800 hover:bg-gray-100'"
      @click="$emit('update:modelValue', item.value)"
    >
      {{ item.label }}
    </button>
  </div>
</template>