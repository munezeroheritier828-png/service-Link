<script setup>
import { computed } from 'vue';

const props = defineProps({ status: String });

const map = {
  pending: ['Pending', 'badge-warning'],
  accepted: ['Accepted', 'badge-info'],
  completed: ['Completed', 'badge-success'],
  declined: ['Declined', 'badge-danger'],
  cancelled: ['Cancelled', 'badge-gray'],
  approved: ['Approved', 'badge-success'],
  rejected: ['Rejected', 'badge-danger'],
};

const info = computed(() => map[props.status] || [props.status, 'badge-gray']);
</script>

<template>
  <span class="badge" :class="info[1]">{{ info[0] }}</span>
</template>