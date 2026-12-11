<script setup>
import { ref, watch, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import { auth } from '../stores/auth';

const route = useRoute();
const router = useRouter();

const provider = ref(null);
const loading = ref(true);

const description = ref('');
const date = ref('');
const errors = ref({});
const message = ref('');
const sending = ref(false);

const err = (field) => (errors.value[field] ? errors.value[field][0] : '');

async function load() {
  loading.value = true;
  provider.value = null;
  try {
    const { data } = await axios.get(`/api/providers/${route.params.id}`);
    provider.value = data;
  } catch (e) {
    provider.value = null;
  } finally {
    loading.value = false;
  }
}

async function sendRequest() {
  errors.value = {};
  message.value = '';
  sending.value = true;
  try {
    await axios.post('/api/requests', {
      provider_profile_id: provider.value.id,
      description: description.value,
      preferred_date: date.value || null,
    });
    router.push('/dashboard/customer');
  } catch (e) {
    if (e.response && e.response.status === 422) {
      errors.value = e.response.data.errors || {};
      message.value = e.response.data.errors ? '' : e.response.data.message;
    } else {
      message.value = (e.response && e.response.data.message) || 'Something went wrong. Please try again.';
    }
  } finally {
    sending.value = false;
  }
}

watch(() => route.params.id, load);
onMounted(load);
</script>

<template>
  <div v-if="loading" class="container-page section">
    <p class="text-gray-600">Loading...</p>
  </div>

  <div v-else-if="provider" class="container-page section space-y-6">
    <p class="text-sm text-gray-500">
      <router-link to="/find-service" class="hover:underline">Find Service</router-link>
      / {{ provider.name }}
    </p>

    <section class="card flex flex-col gap-4 sm:flex-row sm:items-center">
      <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-full bg-blue-100 text-3xl font-bold text-blue-700">
        {{ provider.initials }}
      </div>
      <div class="flex-1">
        <h1 class="text-3xl font-bold text-gray-800">{{ provider.name }}</h1>
        <p class="text-gray-600">{{ provider.title }} · {{ provider.category }}</p>
        <p class="text-sm text-gray-600">
          <template v-if="provider.reviews">{{ provider.rating }} rating · {{ provider.reviews }} reviews</template>
          <template v-else>New provider · no reviews yet</template>
        </p>
        <p class="text-sm text-gray-500">{{ provider.location }}</p>
        <p class="mt-1 font-semibold text-blue-700">From ${{ provider.price }} / {{ provider.unit }}</p>
      </div>
      <a href="#request" class="btn btn-primary">Request service</a>
    </section>

    <div class="grid gap-6 lg:grid-cols-3">
      <div class="space-y-6 lg:col-span-2">
        <section class="card">
          <h2 class="mb-2 text-xl font-semibold">About</h2>
          <p class="text-gray-600">{{ provider.bio || 'This provider did not write a description yet.' }}</p>
        </section>

        <section class="card">
          <h2 class="mb-3 text-xl font-semibold">Reviews</h2>
          <p v-if="provider.review_list.length === 0" class="text-sm text-gray-500">No review yet.</p>
          <div v-for="r in provider.review_list" :key="r.id" class="mb-4 last:mb-0">
            <div class="flex justify-between">
              <span class="font-semibold">{{ r.name }}</span>
              <span class="text-sm font-semibold text-blue-600">{{ r.score }}</span>
            </div>
            <p class="text-sm text-gray-600">{{ r.comment }}</p>
          </div>
        </section>
      </div>

      <div class="space-y-6">
        <section class="card space-y-3">
          <h2 class="text-xl font-semibold">Contact</h2>
          <template v-if="provider.email">
            <div>
              <p class="text-sm text-gray-500">Phone</p>
              <p>{{ provider.phone || 'Not given' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-500">Email</p>
              <p>{{ provider.email }}</p>
            </div>
          </template>
          <p v-else class="text-sm text-gray-600">
            <router-link to="/login" class="text-blue-600 hover:underline">Login</router-link>
            to see the contact details.
          </p>
        </section>

        <section id="request" class="card">
          <h2 class="mb-3 text-xl font-semibold">Send a request</h2>

          <router-link v-if="!auth.user" to="/login" class="btn btn-primary w-full">
            Login to send a request
          </router-link>

          <p v-else-if="auth.user.role !== 'customer'" class="text-sm text-gray-600">
            Only customers can send a request.
          </p>

          <form v-else @submit.prevent="sendRequest" class="space-y-3">
            <p v-if="message" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ message }}</p>

            <div>
              <textarea v-model="description" rows="3" class="input" placeholder="Describe the job (at least 10 letters)"></textarea>
              <p v-if="err('description')" class="mt-1 text-sm text-red-600">{{ err('description') }}</p>
            </div>
            <div>
              <input v-model="date" type="date" class="input" />
              <p v-if="err('preferred_date')" class="mt-1 text-sm text-red-600">{{ err('preferred_date') }}</p>
            </div>
            <p v-if="err('provider_profile_id')" class="text-sm text-red-600">{{ err('provider_profile_id') }}</p>

            <button type="submit" class="btn btn-primary w-full" :disabled="sending">
              {{ sending ? 'Please wait...' : 'Send request' }}
            </button>
          </form>
        </section>
      </div>
    </div>
  </div>

  <div v-else class="container-page section">
    <p class="card">Provider not found.</p>
    <router-link to="/find-service" class="mt-4 inline-block text-blue-600 hover:underline">
      Back to Find Service
    </router-link>
  </div>
</template>