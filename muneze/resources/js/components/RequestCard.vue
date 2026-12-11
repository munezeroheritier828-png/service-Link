<script setup>
import { computed } from 'vue';
import StatusBadge from './StatusBadge.vue';

const props = defineProps({
  request: { type: Object, required: true },
  mode: { type: String, default: 'customer' }, // customer or provider
  busy: Boolean,
});
defineEmits(['action']);

const level = computed(() => ({ pending: 1, accepted: 2, completed: 3 }[props.request.status] || 0));
const closed = computed(() => ['declined', 'cancelled'].includes(props.request.status));
const waiting = computed(() => props.mode === 'provider' && props.request.status === 'pending');
</script>

<template>
  <article
    class="card flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
    :class="waiting ? 'border-l-4 border-yellow-400' : ''"
  >
    <div class="space-y-1">
      <h3 class="text-lg font-semibold text-gray-800">
        {{ mode === 'customer' ? request.provider : request.customer }}
      </h3>
      <p class="text-sm text-gray-600">{{ request.service }}</p>
      <p class="text-sm text-gray-800">{{ request.description }}</p>
      <p class="text-xs text-gray-500">
        <template v-if="request.preferred_date">Preferred date: {{ request.preferred_date }} · </template>
        Sent {{ request.created }}
      </p>

      <div v-if="!closed" class="flex items-center gap-2 pt-1 text-xs">
        <template v-for="(step, i) in ['Sent', 'Accepted', 'Completed']" :key="step">
          <span
            class="flex items-center gap-1"
            :class="level > i ? 'font-semibold text-green-700' : 'text-gray-400'"
          >
            <span class="inline-block h-2.5 w-2.5 rounded-full" :class="level > i ? 'bg-green-500' : 'bg-gray-300'"></span>
            {{ step }}
          </span>
          <span v-if="i < 2" class="h-px w-6 bg-gray-300"></span>
        </template>
      </div>
      <p v-else class="pt-1 text-xs text-red-600">This request is closed.</p>

      <router-link
        v-if="mode === 'customer'"
        :to="`/provider/${request.provider_id}`"
        class="inline-block pt-1 text-xs text-blue-600 hover:underline"
      >
        View provider
      </router-link>
    </div>

    <div class="flex flex-col items-start gap-2 sm:items-end">
      <StatusBadge :status="request.status" />

      <div class="flex items-center gap-2">
        <!-- Customer buttons -->
        <template v-if="mode === 'customer'">
          <button
            v-if="['pending', 'accepted'].includes(request.status)"
            class="btn btn-light btn-sm"
            :disabled="busy"
            @click="$emit('action', 'cancel')"
          >
            Cancel
          </button>

          <template v-if="request.status === 'completed'">
            <button
              v-if="!request.reviewed"
              class="btn btn-primary btn-sm"
              @click="$emit('action', 'review')"
            >
              Write a review
            </button>
            <span v-else class="text-xs font-semibold text-green-700">Reviewed</span>
          </template>
        </template>

        <!-- Provider buttons -->
        <template v-else>
          <template v-if="request.status === 'pending'">
            <button class="btn btn-success btn-sm" :disabled="busy" @click="$emit('action', 'accepted')">Accept</button>
            <button class="btn btn-light btn-sm" :disabled="busy" @click="$emit('action', 'declined')">Decline</button>
          </template>
          <button
            v-else-if="request.status === 'accepted'"
            class="btn btn-primary btn-sm"
            :disabled="busy"
            @click="$emit('action', 'completed')"
          >
            Mark as completed
          </button>
        </template>
      </div>
    </div>
  </article>
</template>