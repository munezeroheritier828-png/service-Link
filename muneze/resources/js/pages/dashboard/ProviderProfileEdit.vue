<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';

const form = reactive({
  category_id: '',
  title: '',
  location: '',
  bio: '',
  price_from: 0,
  price_unit: 'hour',
});

const categories = ref([]);
const errors = ref({});
const message = ref('');
const saved = ref('');
const loading = ref(true);
const sending = ref(false);

const err = (field) => (errors.value[field] ? errors.value[field][0] : '');

onMounted(async () => {
  try {
    const [dash, cats] = await Promise.all([axios.get('/api/provider/dashboard'), axios.get('/api/categories')]);
    const p = dash.data.profile;
    categories.value = cats.data;
    form.category_id = p.category_id;
    form.title = p.title;
    form.location = p.location;
    form.bio = p.bio || '';
    form.price_from = p.price;
    form.price_unit = p.unit;
  } catch (e) {
    message.value = 'We cannot load your profile now.';
  } finally {
    loading.value = false;
  }
});

async function submit() {
  errors.value = {};
  message.value = '';
  saved.value = '';
  sending.value = true;
  try {
    await axios.put('/api/provider/profile', { ...form });
    saved.value = 'Your profile was saved.';
  } catch (e) {
    if (e.response && e.response.status === 422) {
      errors.value = e.response.data.errors || {};
      message.value = 'Please check the red messages.';
    } else {
      message.value = 'Something went wrong. Please try again.';
    }
  } finally {
    sending.value = false;
  }
}
</script>

<template>
  <div class="mx-auto max-w-2xl">
    <p v-if="loading" class="text-gray-600">Loading...</p>

    <form v-else @submit.prevent="submit" class="card space-y-4 p-6">
      <div>
        <h2 class="text-xl font-semibold">Your public profile</h2>
        <p class="text-sm text-gray-600">Customers see this information on your page.</p>
      </div>

      <p v-if="message" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ message }}</p>
      <p v-if="saved" class="rounded bg-green-50 p-3 text-sm text-green-700">{{ saved }}</p>

      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">Service category</label>
          <select v-model="form.category_id" class="input">
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
          <p v-if="err('category_id')" class="mt-1 text-sm text-red-600">{{ err('category_id') }}</p>
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">Job title</label>
          <input v-model="form.title" type="text" class="input" />
          <p v-if="err('title')" class="mt-1 text-sm text-red-600">{{ err('title') }}</p>
        </div>
      </div>

      <div>
        <label class="mb-1 block text-sm font-medium text-gray-700">Location</label>
        <input v-model="form.location" type="text" class="input" />
        <p v-if="err('location')" class="mt-1 text-sm text-red-600">{{ err('location') }}</p>
      </div>

      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">Price from ($)</label>
          <input v-model="form.price_from" type="number" min="0" step="0.5" class="input" />
          <p v-if="err('price_from')" class="mt-1 text-sm text-red-600">{{ err('price_from') }}</p>
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">Price for each</label>
          <select v-model="form.price_unit" class="input">
            <option value="hour">hour</option>
            <option value="day">day</option>
            <option value="job">job</option>
            <option value="trip">trip</option>
          </select>
        </div>
      </div>

      <div>
        <label class="mb-1 block text-sm font-medium text-gray-700">About you</label>
        <textarea v-model="form.bio" rows="5" class="input" placeholder="Tell the customers about your work and your experience"></textarea>
        <p v-if="err('bio')" class="mt-1 text-sm text-red-600">{{ err('bio') }}</p>
      </div>

      <button type="submit" class="btn btn-success" :disabled="sending">
        {{ sending ? 'Please wait...' : 'Save profile' }}
      </button>
    </form>
  </div>
</template>