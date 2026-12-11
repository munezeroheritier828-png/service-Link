<script setup>
import { ref, watch, onMounted } from 'vue';
import axios from 'axios';
import StatusBadge from '../../components/StatusBadge.vue';
import TabBar from '../../components/TabBar.vue';

const providers = ref([]);
const status = ref('');
const q = ref('');
const loading = ref(true);
const error = ref('');
const busyId = ref(null);

const tabs = [
  { value: '', label: 'All' },
  { value: 'pending', label: 'Pending' },
  { value: 'approved', label: 'Approved' },
  { value: 'rejected', label: 'Rejected' },
];

async function load() {
  loading.value = true;
  error.value = '';
  try {
    const { data } = await axios.get('/api/admin/providers', { params: { status: status.value, q: q.value } });
    providers.value = data;
  } catch (e) {
    error.value = 'We cannot load the providers now.';
  } finally {
    loading.value = false;
  }
}

let timer;
watch([status, q], () => {
  clearTimeout(timer);
  timer = setTimeout(load, 300);
});

async function decide(provider, newStatus) {
  busyId.value = provider.id;
  error.value = '';
  try {
    await axios.put(`/api/admin/providers/${provider.id}/status`, { status: newStatus });
    await load();
  } catch (e) {
    error.value = (e.response && e.response.data.message) || 'Something went wrong.';
  } finally {
    busyId.value = null;
  }
}

onMounted(load);
</script>

<template>
  <div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <TabBar v-model="status" :items="tabs" />
      <input v-model="q" type="text" class="input max-w-xs" placeholder="Search a name, email or job" />
    </div>

    <p v-if="error" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>

    <section class="card overflow-x-auto">
      <p class="mb-3 text-sm text-gray-500">{{ loading ? 'Loading...' : `${providers.length} provider(s)` }}</p>

      <p v-if="!loading && providers.length === 0" class="text-sm text-gray-500">No provider found.</p>

      <table v-else class="w-full text-left text-sm">
        <thead class="border-b text-gray-500">
          <tr>
            <th class="py-2">Provider</th>
            <th>Job</th>
            <th>Location</th>
            <th>Requests</th>
            <th>Rating</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in providers" :key="p.id" class="border-b last:border-0">
            <td class="py-3">
              <p class="font-semibold">{{ p.name }}</p>
              <p class="text-xs text-gray-500">{{ p.email }}</p>
            </td>
            <td>
              {{ p.title }}
              <p class="text-xs text-gray-500">{{ p.category }}</p>
            </td>
            <td>{{ p.location }}</td>
            <td>{{ p.requests }}</td>
            <td>{{ p.rating || '-' }}</td>
            <td><StatusBadge :status="p.status" /></td>
            <td class="space-x-2 whitespace-nowrap text-right">
              <button
                v-if="p.status !== 'approved'"
                class="btn btn-success btn-sm"
                :disabled="busyId === p.id"
                @click="decide(p, 'approved')"
              >
                Approve
              </button>
              <button
                v-if="p.status !== 'rejected'"
                class="btn btn-light btn-sm"
                :disabled="busyId === p.id"
                @click="decide(p, 'rejected')"
              >
                {{ p.status === 'approved' ? 'Suspend' : 'Reject' }}
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </section>
  </div>
</template>