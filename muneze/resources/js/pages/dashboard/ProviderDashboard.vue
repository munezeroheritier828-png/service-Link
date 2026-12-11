<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import { auth } from '../../stores/auth';
import DashboardBanner from '../../components/DashboardBanner.vue';
import StatCard from '../../components/StatCard.vue';
import StatusBadge from '../../components/StatusBadge.vue';
import RequestCard from '../../components/RequestCard.vue';
import TabBar from '../../components/TabBar.vue';
import BarRow from '../../components/BarRow.vue';

const profile = ref(null);
const stats = ref({ new: 0, accepted: 0, completed: 0, declined: 0, rating: null, reviews: 0 });
const requests = ref([]);
const reviews = ref([]);
const loading = ref(true);
const error = ref('');
const busyId = ref(null);
const tab = ref('all');
let firstLoad = true;

const firstName = computed(() => (auth.user ? auth.user.name.split(' ')[0] : ''));

const tabs = [
  { value: 'all', label: 'All' },
  { value: 'pending', label: 'Pending' },
  { value: 'accepted', label: 'Accepted' },
  { value: 'completed', label: 'Completed' },
  { value: 'closed', label: 'Closed' },
];

const cards = computed(() => [
  { label: 'New requests', value: String(stats.value.new), note: 'Waiting for your answer', tone: 'warning', accent: 'yellow' },
  { label: 'Accepted jobs', value: String(stats.value.accepted), note: 'In progress', tone: 'muted', accent: 'blue' },
  { label: 'Completed jobs', value: String(stats.value.completed), note: 'Finished jobs', tone: 'success', accent: 'green' },
  {
    label: 'Rating',
    value: stats.value.rating ? String(stats.value.rating) : '-',
    note: stats.value.reviews ? `${stats.value.reviews} review(s)` : 'No review yet',
    tone: 'muted',
    accent: 'gray',
  },
]);

const shown = computed(() => {
  if (tab.value === 'all') return requests.value;
  if (tab.value === 'closed') return requests.value.filter((r) => ['declined', 'cancelled'].includes(r.status));
  return requests.value.filter((r) => r.status === tab.value);
});

const answeredRate = computed(() => {
  const s = stats.value;
  const total = s.new + s.accepted + s.completed + s.declined;
  return total ? Math.round(((total - s.new) / total) * 100) : 0;
});

const maxCount = computed(() => {
  const s = stats.value;
  return Math.max(1, s.new, s.accepted, s.completed, s.declined);
});

async function load() {
  try {
    const { data } = await axios.get('/api/provider/dashboard');
    profile.value = data.profile;
    stats.value = data.stats;
    requests.value = data.requests;
    reviews.value = data.reviews;

    if (firstLoad) {
      tab.value = data.stats.new > 0 ? 'pending' : 'all';
      firstLoad = false;
    }
  } catch (e) {
    error.value = (e.response && e.response.data.message) || 'We cannot load your dashboard now.';
  } finally {
    loading.value = false;
  }
}

async function act(request, status) {
  busyId.value = request.id;
  error.value = '';
  try {
    await axios.put(`/api/requests/${request.id}/status`, { status });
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
    <p v-if="error" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>
    <p v-if="loading" class="text-gray-600">Loading...</p>

    <template v-if="profile">
      <DashboardBanner
        color="green"
        :title="`Hello, ${firstName}`"
        :subtitle="`${profile.title} · ${profile.category} · ${profile.location}`"
      >
        <StatusBadge :status="profile.status" />
        <router-link to="/dashboard/provider/profile" class="btn btn-white btn-sm">Edit profile</router-link>
        <router-link
          v-if="profile.status === 'approved'"
          :to="`/provider/${profile.id}`"
          class="btn border border-white/60 text-white hover:bg-white/10 btn-sm"
        >
          View my public page
        </router-link>
      </DashboardBanner>

      <div v-if="profile.status === 'pending'" class="rounded-xl bg-yellow-50 p-4 text-sm text-yellow-800">
        Your profile waits for the admin approval. Customers cannot find you until it is approved.
      </div>
      <div v-else-if="profile.status === 'rejected'" class="rounded-xl bg-red-50 p-4 text-sm text-red-700">
        The admin did not approve your profile. Please contact the support.
      </div>

      <div v-if="!profile.bio" class="rounded-xl bg-blue-50 p-4 text-sm text-blue-800">
        Your profile has no description yet.
        <router-link to="/dashboard/provider/profile" class="font-semibold underline">Write it now</router-link>
        to get more requests.
      </div>

      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <StatCard v-for="c in cards" :key="c.label" v-bind="c" />
      </div>

      <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
          <h2 class="text-xl font-semibold">Requests for you</h2>
          <TabBar v-model="tab" :items="tabs" />

          <p v-if="shown.length === 0" class="card text-center text-gray-600">No request here yet.</p>

          <div class="space-y-3">
            <RequestCard
              v-for="r in shown"
              :key="r.id"
              :request="r"
              mode="provider"
              :busy="busyId === r.id"
              @action="(a) => act(r, a)"
            />
          </div>
        </div>

        <aside class="space-y-4">
          <section class="card space-y-3">
            <div class="flex items-baseline justify-between">
              <h2 class="text-lg font-semibold">Your activity</h2>
              <span class="text-sm text-gray-500">You answered {{ answeredRate }}%</span>
            </div>
            <BarRow label="Waiting" :value="stats.new" :max="maxCount" color="yellow" />
            <BarRow label="Accepted" :value="stats.accepted" :max="maxCount" color="blue" />
            <BarRow label="Completed" :value="stats.completed" :max="maxCount" color="green" />
            <BarRow label="Declined" :value="stats.declined" :max="maxCount" color="red" />
          </section>

          <section class="card">
            <h2 class="mb-3 text-lg font-semibold">Latest reviews</h2>
            <p v-if="reviews.length === 0" class="text-sm text-gray-500">No review yet.</p>

            <div v-for="r in reviews" :key="r.id" class="border-b py-3 last:border-0">
              <div class="flex items-center justify-between">
                <span class="font-semibold">{{ r.name }}</span>
                <span class="text-sm font-semibold text-yellow-600">{{ r.rating }} / 5</span>
              </div>
              <p v-if="r.comment" class="text-sm text-gray-600">{{ r.comment }}</p>
              <p class="text-xs text-gray-400">{{ r.when }}</p>
            </div>
          </section>

          <section class="card space-y-2 text-sm">
            <h2 class="text-lg font-semibold">Your profile</h2>
            <p><span class="text-gray-500">Job:</span> {{ profile.title }}</p>
            <p><span class="text-gray-500">Service:</span> {{ profile.category }}</p>
            <p><span class="text-gray-500">Location:</span> {{ profile.location }}</p>
            <p><span class="text-gray-500">Price:</span> From ${{ profile.price }} / {{ profile.unit }}</p>
          </section>
        </aside>
      </div>
    </template>
  </div>
</template>