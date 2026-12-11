<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import DashboardBanner from '../../components/DashboardBanner.vue';
import StatCard from '../../components/StatCard.vue';
import StatusBadge from '../../components/StatusBadge.vue';
import BarRow from '../../components/BarRow.vue';

const data = ref({
  stats: {},
  status_counts: {},
  categories: [],
  top_providers: [],
  requests: [],
  approvals: [],
});
const loading = ref(true);
const error = ref('');
const busyId = ref(null);

const s = computed(() => data.value.stats);

const cards = computed(() => [
  {
    label: 'Total customers',
    value: String(s.value.customers ?? 0),
    note: `+${s.value.new_customers ?? 0} this week`,
    tone: 'success',
    accent: 'blue',
  },
  {
    label: 'Approved providers',
    value: String(s.value.providers ?? 0),
    note: `+${s.value.new_providers ?? 0} this week`,
    tone: 'success',
    accent: 'green',
  },
  {
    label: 'Open requests',
    value: String(s.value.open_requests ?? 0),
    note: 'Pending or accepted',
    tone: 'muted',
    accent: 'purple',
  },
  {
    label: 'Pending approvals',
    value: String(s.value.pending_approvals ?? 0),
    note: 'Needs your review',
    tone: 'warning',
    accent: 'yellow',
  },
]);

const statusRows = computed(() =>
  [
    ['Pending', 'pending', 'yellow'],
    ['Accepted', 'accepted', 'blue'],
    ['Completed', 'completed', 'green'],
    ['Declined', 'declined', 'red'],
    ['Cancelled', 'cancelled', 'gray'],
  ].map(([label, key, color]) => ({
    label,
    color,
    value: Number(data.value.status_counts[key] || 0),
  }))
);

const maxStatus = computed(() => Math.max(1, ...statusRows.value.map((r) => r.value)));
const maxCategory = computed(() => Math.max(1, ...data.value.categories.map((c) => c.total)));

async function load() {
  try {
    const res = await axios.get('/api/admin/dashboard');
    data.value = res.data;
  } catch (e) {
    error.value = 'We cannot load the dashboard now. Please try again.';
  } finally {
    loading.value = false;
  }
}

async function decide(provider, status) {
  busyId.value = provider.id;
  error.value = '';
  try {
    await axios.put(`/api/admin/providers/${provider.id}/status`, { status });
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
  <div class="space-y-6">
    <DashboardBanner
      color="purple"
      title="Platform overview"
      subtitle="Customers, providers and requests of ServiceLink in one place."
    >
      <button class="btn btn-white btn-sm" @click="load">Refresh</button>
    </DashboardBanner>

    <p v-if="error" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>
    <p v-if="loading" class="text-gray-600">Loading...</p>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <StatCard v-for="c in cards" :key="c.label" v-bind="c" />
    </div>

    <!-- Row 1: requests and approvals -->
    <div class="grid gap-6 lg:grid-cols-3">
      <section class="card lg:col-span-2">
        <h2 class="mb-3 text-lg font-semibold">Recent requests</h2>

        <p v-if="!loading && data.requests.length === 0" class="text-sm text-gray-500">No request yet.</p>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-sm">
            <thead class="border-b text-gray-500">
              <tr>
                <th class="py-2">Customer</th>
                <th>Provider</th>
                <th>Service</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="r in data.requests" :key="r.id" class="border-b last:border-0">
                <td class="py-3">{{ r.customer }}</td>
                <td>{{ r.provider }}</td>
                <td>{{ r.service }}</td>
                <td><StatusBadge :status="r.status" /></td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="card">
        <h2 class="mb-3 text-lg font-semibold">Pending approvals</h2>
        <p v-if="!loading && data.approvals.length === 0" class="text-sm text-gray-500">
          No provider is waiting.
        </p>

        <div v-for="a in data.approvals" :key="a.id" class="border-b py-3 last:border-0">
          <p class="font-semibold">{{ a.name }}</p>
          <p class="text-sm text-gray-600">{{ a.job }}</p>
          <p class="text-xs text-gray-400">Applied {{ a.applied }}</p>
          <div class="mt-2 flex gap-2">
            <button class="btn btn-success btn-sm" :disabled="busyId === a.id" @click="decide(a, 'approved')">
              Approve
            </button>
            <button class="btn btn-light btn-sm" :disabled="busyId === a.id" @click="decide(a, 'rejected')">
              Reject
            </button>
          </div>
        </div>
      </section>
    </div>

    <!-- Row 2: charts and top providers -->
    <div class="grid gap-6 lg:grid-cols-3">
      <section class="card space-y-3">
        <div class="flex items-baseline justify-between">
          <h2 class="text-lg font-semibold">Requests by status</h2>
          <span class="text-sm text-gray-500">{{ s.requests_total ?? 0 }} total</span>
        </div>
        <BarRow
          v-for="r in statusRows"
          :key="r.label"
          :label="r.label"
          :value="r.value"
          :max="maxStatus"
          :color="r.color"
        />
        <p class="pt-1 text-sm text-gray-600">
          Completion rate: <span class="font-semibold text-green-700">{{ s.completion_rate ?? 0 }}%</span>
        </p>
      </section>

      <section class="card space-y-3">
        <h2 class="text-lg font-semibold">Providers by category</h2>
        <p v-if="!loading && data.categories.length === 0" class="text-sm text-gray-500">No data yet.</p>
        <BarRow
          v-for="c in data.categories"
          :key="c.name"
          :label="c.name"
          :value="c.total"
          :max="maxCategory"
          color="purple"
        />
      </section>

      <section class="card">
        <h2 class="mb-3 text-lg font-semibold">Top rated providers</h2>
        <p v-if="!loading && data.top_providers.length === 0" class="text-sm text-gray-500">No data yet.</p>

        <router-link
          v-for="(p, i) in data.top_providers"
          :key="p.id"
          :to="`/provider/${p.id}`"
          class="flex items-center gap-3 border-b py-3 last:border-0 hover:bg-gray-50"
        >
          <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-purple-100 text-sm font-bold text-purple-700">
            {{ i + 1 }}
          </span>
          <div class="min-w-0 flex-1">
            <p class="truncate font-semibold text-gray-800">{{ p.name }}</p>
            <p class="truncate text-xs text-gray-500">{{ p.title }}</p>
          </div>
          <span class="text-sm font-semibold text-purple-700">
            {{ p.rating || '-' }}
            <span class="text-xs font-normal text-gray-400">({{ p.reviews }})</span>
          </span>
        </router-link>
      </section>
    </div>
  </div>
</template>