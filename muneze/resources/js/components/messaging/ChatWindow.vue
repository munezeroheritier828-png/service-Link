
<script setup>
import {
  ref,
  watch,
  nextTick,
  onMounted,
  onUnmounted
} from 'vue';

import axios from 'axios';

import MessageBubble from './MessageBubble.vue';
import MessageInput from './MessageInput.vue';

const props = defineProps({
  conversation: {
    type: Object,
    required: true
  },

  currentUserId: {
    type: Number,
    required: true
  }
});

const messages = ref([]);
const loading = ref(true);
const sending = ref(false);
const error = ref('');

const messageArea = ref(null);

let pollTimer = null;
let requestInProgress = false;

async function loadMessages() {
  if (requestInProgress) return;

  requestInProgress = true;

  try {
    const response = await axios.get(
      `/api/conversations/${props.conversation.id}/messages`
    );

    messages.value = response.data;

    await nextTick();

    if (messageArea.value) {
      messageArea.value.scrollTop =
        messageArea.value.scrollHeight;
    }

    error.value = '';

  } catch (err) {
    console.error(err);
    error.value = 'Unable to load messages.';

  } finally {
    requestInProgress = false;
    loading.value = false;
  }
}

async function sendMessage(text) {
  if (sending.value) return;

  sending.value = true;
  error.value = '';

  try {
    const response = await axios.post(
      `/api/conversations/${props.conversation.id}/messages`,
      {
        message: text
      }
    );

    messages.value.push(response.data);

    await nextTick();

    if (messageArea.value) {
      messageArea.value.scrollTop =
        messageArea.value.scrollHeight;
    }

  } catch (err) {
    console.error(err);

    error.value =
      err.response?.data?.message ||
      'Unable to send your message.';

  } finally {
    sending.value = false;
  }
}

function startPolling() {
  clearInterval(pollTimer);

  messages.value = [];
  loading.value = true;

  loadMessages();

  pollTimer = setInterval(() => {
    loadMessages();
  }, 3000);
}

const otherUser = () => {
  return Number(props.conversation.customer_id) ===
    Number(props.currentUserId)
    ? props.conversation.provider
    : props.conversation.customer;
};

watch(
  () => props.conversation.id,
  () => {
    startPolling();
  }
);

onMounted(() => {
  startPolling();
});

onUnmounted(() => {
  clearInterval(pollTimer);
});
</script>

<template>
  <section class="chat-window">

    <!-- Chat header -->
    <header class="chat-header">

      <div class="user-info">
        <div class="avatar">
          {{ otherUser()?.name?.charAt(0) || '?' }}
        </div>

        <div>
          <h3>{{ otherUser()?.name || 'Conversation' }}</h3>
          <small>FindService Messaging</small>
        </div>
      </div>

      <span class="chat-status">Service Discussion</span>

    </header>

    <!-- Service information -->
    <div class="service-information">

      <strong>Service Discussion</strong>

      <p>
        Request:
        {{
          conversation.service_request_id
            ? '#' + conversation.service_request_id
            : 'General conversation'
        }}
      </p>

    </div>

    <!-- Messages -->
    <div ref="messageArea" class="messages-area">

      <div v-if="loading" class="notice">
        Loading messages...
      </div>

      <template v-else>

        <div
          v-if="messages.length === 0"
          class="notice"
        >
          No messages yet. Start the conversation!
        </div>

        <MessageBubble
          v-for="message in messages"
          :key="message.id"
          :message="message"
          :current-user-id="currentUserId"
        />

      </template>

    </div>

    <!-- Error -->
    <p v-if="error" class="error">
      {{ error }}
    </p>

    <!-- Message input -->
    <MessageInput
      @send="sendMessage"
      :disabled="sending"
    />

    <small v-if="sending" class="sending">
      Sending message...
    </small>

  </section>
</template>

<style scoped>
.chat-window {
  display: flex;
  flex-direction: column;
  height: 100%;
  min-width: 0;
  background: white;
}

.chat-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px;
  border-bottom: 1px solid #e2e8f0;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 12px;
}

.avatar {
  width: 43px;
  height: 43px;
  background: #dbeafe;
  color: #0875e1;
  border-radius: 50%;
  display: grid;
  place-items: center;
  font-weight: bold;
}

h3 {
  margin: 0 0 5px;
}

.chat-header small {
  color: #64748b;
}

.chat-status {
  color: #0875e1;
  font-size: 12px;
}

.service-information {
  background: #f4f7fb;
  margin: 12px;
  padding: 14px;
  border-radius: 9px;
}

.service-information p {
  margin: 6px 0 0;
  color: #64748b;
  font-size: 13px;
}

.messages-area {
  flex: 1;
  min-height: 200px;
  overflow-y: auto;
  padding: 15px;
}

.notice {
  text-align: center;
  color: #64748b;
  padding: 20px;
}

.error {
  color: #dc2626;
  padding: 0 15px;
  font-size: 13px;
}

.sending {
  padding: 0 15px 8px;
  color: #64748b;
}

@media (max-width: 600px) {
  .chat-status {
    display: none;
  }
}
</style>
