
<script setup>
const props = defineProps({
  message: {
    type: Object,
    required: true
  },

  currentUserId: {
    type: Number,
    required: true
  }
});

function formatTime(date) {
  return new Date(date).toLocaleTimeString([], {
    hour: '2-digit',
    minute: '2-digit'
  });
}
</script>

<template>
  <div
    class="message-row"
    :class="Number(message.sender_id) === Number(currentUserId)
      ? 'my-message'
      : 'other-message'"
  >

    <div class="message-bubble">

      <p>{{ message.message }}</p>

      <div class="message-meta">
        <small>{{ formatTime(message.created_at) }}</small>

        <span v-if="Number(message.sender_id) === Number(currentUserId)">
          {{ message.read_at ? '✓✓' : '✓' }}
        </span>
      </div>

    </div>

  </div>
</template>

<style scoped>
.message-row {
  display: flex;
  margin-bottom: 15px;
}

.my-message {
  justify-content: flex-end;
}

.other-message {
  justify-content: flex-start;
}

.message-bubble {
  max-width: 75%;
  padding: 12px 16px;
  border-radius: 14px;
  background: #edf2f8;
  color: #172b4d;
  overflow-wrap: anywhere;
}

.my-message .message-bubble {
  background: #0875e1;
  color: white;
}

.message-bubble p {
  margin: 0;
  line-height: 1.5;
  white-space: pre-wrap;
}

.message-meta {
  display: flex;
  justify-content: flex-end;
  gap: 6px;
  margin-top: 8px;
  font-size: 11px;
  opacity: .75;
}
</style>
