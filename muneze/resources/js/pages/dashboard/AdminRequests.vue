<script setup>
import { ref, watch, onMounted } from 'vue';
import axios from 'axios';
import StatusBadge from '../../components/StatusBadge.vue';
import TabBar from '../../components/TabBar.vue';

const requests = ref([]);
const status = ref('');
const loading = ref(true);
const error = ref('');

const tabs = [
  { value: '', label: 'All' },
  { value: 'pending', label: 'Pending' },
  { value: 'accepted', label: 'Accepted' },
  { value: 'completed', label: 'Completed' },
  { value: 'declined', label: 'Declined' },
  { value: 'cancelled', label: 'Cancelled' },
];

async function load() {
  loading.value = true;
  error.value = '';
  try {
    const { data } = await axios.get('/api/admin/requests', { params: { status: status.value } });
    requests.value = data;
  } catch (e) {
    error.value = 'We cannot load the requests now.';
  } finally {
    loading.value = false;
  }
}

watch(status, load);
onMounted(load);
</script>

<template>
  <div class="space-y-4">
    <TabBar v-model="status" :items="tabs" />

    <p v-if="error" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>

    <section class="card overflow-x-auto">
      <p class="mb-3 text-sm text-gray-500">{{ loading ? 'Loading...' : `${requests.length} request(s)` }}</p>

      <p v-if="!loading && requests.length === 0" class="text-sm text-gray-500">No request found.</p>

      <table v-else class="w-full text-left text-sm">
        <thead class="border-b text-gray-500">
          <tr>
            <th class="py-2">Customer</th>
            <th>Provider</th>
            <th>Service</th>
            <th>Job</th>
            <th>Sent</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="r in requests" :key="r.id" class="border-b last:border-0">
            <td class="py-3 font-semibold">{{ r.customer }}</td>
            <td>{{ r.provider }}</td>
            <td>{{ r.service }}</td>
            <td class="max-w-xs truncate">{{ r.description }}</td>
            <td class="whitespace-nowrap text-gray-500">{{ r.created }}</td>
            <td><StatusBadge :status="r.status" /></td>
          </tr>
        </tbody>
      </table>
    </section>
  </div>
</template>