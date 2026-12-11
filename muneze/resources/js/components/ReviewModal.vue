<script setup>
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({ request: { type: Object, required: true } });
const emit = defineEmits(['close', 'saved']);

const rating = ref(5);
const comment = ref('');
const error = ref('');
const sending = ref(false);

async function submit() {
  error.value = '';
  sending.value = true;
  try {
    await axios.post(`/api/requests/${props.request.id}/review`, {
      rating: rating.value,
      comment: comment.value || null,
    });
    emit('saved');
  } catch (e) {
    const data = e.response && e.response.data;
    error.value =
      (data && data.errors && Object.values(data.errors)[0][0]) ||
      (data && data.message) ||
      'Something went wrong.';
  } finally {
    sending.value = false;
  }
}
</script>

<template>
  <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @click.self="$emit('close')">
    <div class="card w-full max-w-md space-y-4">
      <div>
        <h3 class="text-lg font-semibold">Review {{ request.provider }}</h3>
        <p class="text-sm text-gray-600">{{ request.service }}</p>
      </div>

      <div>
        <div class="flex gap-2">
          <button
            v-for="n in 5"
            :key="n"
            type="button"
            class="h-10 w-10 rounded-full border text-sm font-semibold"
            :class="n <= rating ? 'border-yellow-400 bg-yellow-400 text-white' : 'border-gray-300 bg-white text-gray-600'"
            @click="rating = n"
          >
            {{ n }}
          </button>
        </div>
        <p class="mt-1 text-xs text-gray-500">1 = bad, 5 = very good</p>
      </div>

      <textarea v-model="comment" rows="3" class="input" placeholder="Write a short comment (optional)"></textarea>

      <p v-if="error" class="rounded bg-red-50 p-2 text-sm text-red-700">{{ error }}</p>

      <div class="flex justify-end gap-2">
        <button class="btn btn-light btn-sm" @click="$emit('close')">Cancel</button>
        <button class="btn btn-primary btn-sm" :disabled="sending" @click="submit">
          {{ sending ? 'Please wait...' : 'Send review' }}
        </button>
      </div>
    </div>
  </div>
</template>