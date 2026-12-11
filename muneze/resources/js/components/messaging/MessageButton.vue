
<script setup>
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
  otherUserId: {
    type: Number,
    required: true
  },
  serviceRequestId: {
    type: Number,
    default: null
  }
});

const emit = defineEmits(['open-chat']);

const loading = ref(false);
const error = ref('');

async function openChat() {
  loading.value = true;
  error.value = '';

  try {
    const response = await axios.post('/api/conversations', {
      other_user_id: props.otherUserId,
      service_request_id: props.serviceRequestId
    });

    emit('open-chat', response.data);

  } catch (err) {
    error.value =
      err.response?.data?.message ||
      'Unable to start conversation.';

    console.error(err);

  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <div>
    <button
      class="message-button"
      @click="openChat"
      :disabled="loading"
    >
      <span>💬</span>
      {{ loading ? 'Opening...' : 'Message' }}
    </button>

    <p v-if="error" class="error">
      {{ error }}
    </p>
  </div>
</template>

<style scoped>
.message-button {
  background: #0875e1;
  color: white;
  border: none;
  padding: 12px 18px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: .3s;
}

.message-button:hover {
  background: #075bb5;
}

.message-button:disabled {
  opacity: .6;
  cursor: not-allowed;
}

.error {
  color: #dc2626;
  font-size: 12px;
}
</style>
