
<script setup>
import { ref } from 'vue';

const emit = defineEmits(['send']);

const message = ref('');

function sendMessage() {
  const text = message.value.trim();

  if (!text) return;

  emit('send', text);

  message.value = '';
}
</script>

<template>
  <form class="message-input" @submit.prevent="sendMessage">

    <input
      v-model="message"
      type="text"
      maxlength="5000"
      placeholder="Write your message..."
      autocomplete="off"
    />

    <button
      type="submit"
      :disabled="!message.trim()"
    >
      Send ➤
    </button>

  </form>
</template>

<style scoped>
.message-input {
  display: flex;
  gap: 10px;
  padding: 15px;
  background: white;
  border-top: 1px solid #e2e8f0;
}

input {
  flex: 1;
  min-width: 0;
  padding: 13px;
  border: 1px solid #dbe3ed;
  border-radius: 8px;
  outline: none;
  font-size: 14px;
}

input:focus {
  border-color: #0875e1;
}

button {
  padding: 0 22px;
  background: #0875e1;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}

button:hover {
  background: #075bb5;
}

button:disabled {
  opacity: .5;
  cursor: not-allowed;
}
</style>
