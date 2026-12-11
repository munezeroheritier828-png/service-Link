<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import { auth } from '../../stores/auth';
import DashboardBanner from '../../components/DashboardBanner.vue';
import StatCard from '../../components/StatCard.vue';
import RequestCard from '../../components/RequestCard.vue';
import TabBar from '../../components/TabBar.vue';
import ReviewModal from '../../components/ReviewModal.vue';

const stats = ref({ total: 0, pending: 0, accepted: 0, completed: 0 });
const requests = ref([]);
const recommended = ref([]);
const loading = ref(true);
const error = ref('');
const notice = ref('');
const busyId = ref(null);
const tab = ref('all');
const reviewing = ref(null);

const firstName = computed(() => (auth.user ? auth.user.name.split(' ')[0] : ''));

const tabs = [
  { value: 'all', label: 'All' },
  { value: 'pending', label: 'Pending' },
  { value: 'accepted', label: 'Accepted' },
  { value: 'completed', label: 'Completed' },
  { value: 'closed', label: 'Closed' },
];

const cards = computed(() => [
  { label: 'Total requests', value: String(stats.value.total), note: 'All your requests', tone: 'muted', accent: 'gray' },
  { label: 'Pending', value: String(stats.value.pending), note: 'Waiting for an answer', tone: 'warning', accent: 'yellow' },
  { label: 'Accepted', value: String(stats.value.accepted), note: 'In progress', tone: 'muted', accent: 'blue' },
  { label: 'Completed', value: String(stats.value.completed), note: 'Finished jobs', tone: 'success', accent: 'green' },
]);

const shown = computed(() => {
  if (tab.value === 'all') return requests.value;
  if (tab.value === 'closed') return requests.value.filter((r) => ['declined', 'cancelled'].includes(r.status));
  return requests.value.filter((r) => r.status === tab.value);
});

const nextJob = computed(() => requests.value.find((r) => r.status === 'accepted') || null);

// Completed jobs that wait for a review
const toReview = computed(() => requests.value.filter((r) => r.status === 'completed' && !r.reviewed));

async function load() {
  try {
    const { data } = await axios.get('/api/customer/dashboard');
    stats.value = data.stats;
    requests.value = data.requests;
  } catch (e) {
    error.value = 'We cannot load your requests now. Please try again.';
  } finally {
    loading.value = false;
  }
}

async function act(request, action) {
  if (action === 'review') {
    reviewing.value = request;
    return;
  }
  if (action === 'cancel' && !confirm('Do you want to cancel this request?')) return;

  busyId.value = request.id;
  error.value = '';
  notice.value = '';
  try {
    await axios.put(`/api/requests/${request.id}/cancel`);
    await load();
  } catch (e) {
    error.value = (e.response && e.response.data.message) || 'Something went wrong.';
  } finally {
    busyId.value = null;
  }
}

async function reviewSaved() {
  reviewing.value = null;
  notice.value = 'Thank you! Your review was saved.';
  await load();
}

onMounted(() => {
  load();
  axios.get('/api/providers')
    .then(({ data }) => { recommended.value = data.slice(0, 3); })
    .catch(() => {});
});
</script>

<template>
  <div class="space-y-6">
    <DashboardBanner
      color="blue"
      :title="`Welcome back, ${firstName}`"
      subtitle="Find a provider, send a request and follow your jobs here."
    >
      <router-link to="/find-service" class="btn btn-white">Find a provider</router-link>
      <router-link to="/services" class="btn border border-white/60 text-white hover:bg-white/10">
        See services
      </router-link>
    </DashboardBanner>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <StatCard v-for="c in cards" :key="c.label" v-bind="c" />
    </div>

    <p v-if="error" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>
    <p v-if="notice" class="rounded bg-green-50 p-3 text-sm text-green-700">{{ notice }}</p>

    <p v-if="toReview.length" class="rounded-xl bg-yellow-50 p-4 text-sm text-yellow-800">
      You have {{ toReview.length }} completed job(s) without a review. Your review helps other customers.
    </p>

    <div class="grid gap-6 lg:grid-cols-3">
      <div class="space-y-4 lg:col-span-2">
        <section v-if="nextJob" class="rounded-xl border border-blue-200 bg-blue-50 p-5">
          <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Your next job</p>
          <h3 class="mt-1 text-lg font-semibold text-gray-800">{{ nextJob.provider }}</h3>
          <p class="text-sm text-gray-600">{{ nextJob.service }}</p>
          <p class="mt-1 text-sm text-gray-800">{{ nextJob.description }}</p>
          <p v-if="nextJob.preferred_date" class="mt-1 text-sm font-semibold text-blue-700">
            Date: {{ nextJob.preferred_date }}
          </p>
        </section>

        <h2 class="text-xl font-semibold">My requests</h2>
        <TabBar v-model="tab" :items="tabs" />

        <p v-if="loading" class="text-gray-600">Loading...</p>

        <div v-else-if="shown.length === 0" class="card text-center text-gray-600">
          <p>No request here yet.</p>
          <router-link to="/find-service" class="mt-2 inline-block text-blue-600 hover:underline">
            Find a provider and send your first request
          </router-link>
        </div>

        <div class="space-y-3">
          <RequestCard
            v-for="r in shown"
            :key="r.id"
            :request="r"
            mode="customer"
            :busy="busyId === r.id"
            @action="(a) => act(r, a)"
          />
        </div>
      </div>

      <aside class="space-y-4">
        <section class="card">
          <h2 class="mb-3 text-lg font-semibold">Recommended for you</h2>
          <p v-if="recommended.length === 0" class="text-sm text-gray-500">No provider yet.</p>

          <router-link
            v-for="p in recommended"
            :key="p.id"
            :to="`/provider/${p.id}`"
            class="flex items-center gap-3 border-b py-3 last:border-0 hover:bg-gray-50"
          >
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700">
              {{ p.initials }}
            </div>
            <div class="min-w-0 flex-1">
              <p class="truncate font-semibold text-gray-800">{{ p.name }}</p>
              <p class="truncate text-xs text-gray-500">{{ p.title }} · {{ p.location }}</p>
            </div>
            <span class="text-sm font-semibold text-blue-700">{{ p.rating || 'New' }}</span>
          </router-link>

          <router-link to="/find-service" class="mt-3 inline-block text-sm text-blue-600 hover:underline">
            See all providers
          </router-link>
        </section>

        <section class="card text-sm text-gray-600">
          <h2 class="mb-2 text-lg font-semibold text-gray-800">Good to know</h2>
          <ul class="list-disc space-y-1 pl-5">
            <li>Describe the job clearly. The provider answers faster.</li>
            <li>You can cancel a request while it is pending or accepted.</li>
            <li>After a job is completed, write a review.</li>
          </ul>
        </section>
      </aside>
    </div>

    <ReviewModal v-if="reviewing" :request="reviewing" @close="reviewing = null" @saved="reviewSaved" />
  </div>
</template>