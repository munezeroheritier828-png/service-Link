<script setup>
import { ref, watch, onMounted } from 'vue';
import axios from 'axios';

const customers = ref([]);
const q = ref('');
const loading = ref(true);
const error = ref('');

async function load() {
  loading.value = true;
  error.value = '';
  try {
    const { data } = await axios.get('/api/admin/customers', { params: { q: q.value } });
    customers.value = data;
  } catch (e) {
    error.value = 'We cannot load the customers now.';
  } finally {
    loading.value = false;
  }
}

let timer;
watch(q, () => {
  clearTimeout(timer);
  timer = setTimeout(load, 300);
});

onMounted(load);
</script>

<template>
  <div class="space-y-4">
    <input v-model="q" type="text" class="input max-w-xs" placeholder="Search a name or an email" />

    <p v-if="error" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>

    <section class="card overflow-x-auto">
      <p class="mb-3 text-sm text-gray-500">{{ loading ? 'Loading...' : `${customers.length} customer(s)` }}</p>

      <p v-if="!loading && customers.length === 0" class="text-sm text-gray-500">No customer found.</p>

      <table v-else class="w-full text-left text-sm">
        <thead class="border-b text-gray-500">
          <tr>
            <th class="py-2">Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Requests</th>
            <th>Joined</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in customers" :key="c.id" class="border-b last:border-0">
            <td class="py-3 font-semibold">{{ c.name }}</td>
            <td>{{ c.email }}</td>
            <td>{{ c.phone || '-' }}</td>
            <td>{{ c.requests }}</td>
            <td>{{ c.joined }}</td>
          </tr>
        </tbody>
      </table>
    </section>
  </div>
</template>