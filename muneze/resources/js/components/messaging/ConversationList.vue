
<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
  conversations: {
    type: Array,
    default: () => []
  },

  selectedId: {
    type: Number,
    default: null
  },

  currentUserId: {
    type: Number,
    required: true
  }
});

const emit = defineEmits(['select']);

const search = ref('');

function getOtherUser(conversation) {
  return Number(conversation.customer_id) === Number(props.currentUserId)
    ? conversation.provider
    : conversation.customer;
}

const filteredConversations = computed(() => {
  return props.conversations.filter(conversation => {
    const user = getOtherUser(conversation);

    return user?.name
      ?.toLowerCase()
      .includes(search.value.toLowerCase());
  });
});

function selectConversation(conversation) {
  emit('select', conversation);
}
</script>

<template>
  <section class="conversation-list">

    <h3>Messages</h3>

    <input
      v-model="search"
      type="search"
      placeholder="Search customers or providers..."
      class="search-input"
    />

    <div
      v-for="conversation in filteredConversations"
      :key="conversation.id"
      class="conversation-item"
      :class="{
        selected: selectedId === conversation.id
      }"
      @click="selectConversation(conversation)"
    >

      <div class="avatar">
        {{ getOtherUser(conversation)?.name?.charAt(0) || '?' }}
      </div>

      <div class="conversation-details">

        <strong>
          {{ getOtherUser(conversation)?.name || 'User' }}
        </strong>

        <small>
          Service request:
          {{ conversation.service_request_id || 'General' }}
        </small>

      </div>

      <span
        v-if="Number(conversation.unread_count) > 0"
        class="unread"
      >
        {{ conversation.unread_count }}
      </span>

    </div>

    <p
      v-if="filteredConversations.length === 0"
      class="empty"
    >
      No conversations found.
    </p>

  </section>
</template>

<style scoped>
.conversation-list {
  background: white;
  padding: 18px;
  border-right: 1px solid #e2e8f0;
  overflow-y: auto;
}

h3 {
  margin-top: 0;
  color: #172b4d;
}

.search-input {
  width: 100%;
  padding: 12px;
  border: 1px solid #dbe3ed;
  border-radius: 8px;
  margin-bottom: 15px;
  box-sizing: border-box;
  outline: none;
}

.search-input:focus {
  border-color: #0875e1;
}

.conversation-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 13px 8px;
  border-bottom: 1px solid #edf0f5;
  cursor: pointer;
}

.conversation-item:hover,
.conversation-item.selected {
  background: #eaf3ff;
}

.avatar {
  width: 42px;
  height: 42px;
  background: #dbeafe;
  color: #0875e1;
  border-radius: 50%;
  display: grid;
  place-items: center;
  font-weight: bold;
  flex-shrink: 0;
}

.conversation-details {
  flex: 1;
  min-width: 0;
}

.conversation-details strong,
.conversation-details small {
  display: block;
}

.conversation-details small {
  color: #64748b;
  font-size: 11px;
  margin-top: 5px;
}

.unread {
  background: #0875e1;
  color: white;
  padding: 4px 8px;
  border-radius: 50%;
  font-size: 11px;
}

.empty {
  color: #64748b;
  text-align: center;
  padding: 20px;
}
</style>
