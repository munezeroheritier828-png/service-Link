<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import { register, homeFor } from '../stores/auth';

const route = useRoute();
const router = useRouter();

const form = reactive({
  role: route.query.as === 'provider' ? 'provider' : 'customer',
  name: '',
  email: '',
  phone: '',
  password: '',
  password_confirmation: '',
  category_id: '',
  title: '',
  location: '',
});

const categories = ref([]);
const errors = ref({});
const message = ref('');
const loading = ref(false);

const isProvider = computed(() => form.role === 'provider');
const err = (field) => (errors.value[field] ? errors.value[field][0] : '');

onMounted(async () => {
  const { data } = await axios.get('/api/categories');
  categories.value = data;
});

async function submit() {
  errors.value = {};
  message.value = '';
  loading.value = true;
  try {
   const user = await register({ ...form });
router.push(homeFor(user.role));
  } catch (e) {
    const status = e.response && e.response.status;
    if (status === 422) {
      errors.value = e.response.data.errors;
      message.value = 'Please check the red messages.';
    } else if (status === 429) {
      message.value = 'Too many tries. Please wait one minute.';
    } else {
      message.value = 'Something went wrong. Please try again.';
    }
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <div class="container-page section">
    <div class="card mx-auto max-w-xl space-y-5 p-8">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">Create your account</h1>
        <p class="text-sm text-gray-600">Join ServiceLink in one minute.</p>
      </div>

      <div class="grid grid-cols-2 gap-2 rounded-lg bg-gray-100 p-1">
        <button
          type="button"
          class="rounded-md py-2 font-medium"
          :class="!isProvider ? 'bg-white text-blue-700 shadow' : 'text-gray-600'"
          @click="form.role = 'customer'"
        >
          I need a service
        </button>
        <button
          type="button"
          class="rounded-md py-2 font-medium"
          :class="isProvider ? 'bg-white text-blue-700 shadow' : 'text-gray-600'"
          @click="form.role = 'provider'"
        >
          I am a provider
        </button>
      </div>

      <p v-if="message" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ message }}</p>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">Full name</label>
          <input v-model="form.name" type="text" class="input" placeholder="Your name" />
          <p v-if="err('name')" class="mt-1 text-sm text-red-600">{{ err('name') }}</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Email</label>
            <input v-model="form.email" type="email" class="input" placeholder="you@example.com" />
            <p v-if="err('email')" class="mt-1 text-sm text-red-600">{{ err('email') }}</p>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Phone (optional)</label>
            <input v-model="form.phone" type="text" class="input" placeholder="Your phone" />
            <p v-if="err('phone')" class="mt-1 text-sm text-red-600">{{ err('phone') }}</p>
          </div>
        </div>

        <div v-if="isProvider" class="space-y-4 rounded-lg bg-blue-50 p-4">
          <p class="text-sm font-semibold text-blue-700">Your service</p>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Service category</label>
            <select v-model="form.category_id" class="input">
              <option value="">Choose a category</option>
              <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
            <p v-if="err('category_id')" class="mt-1 text-sm text-red-600">{{ err('category_id') }}</p>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Job title</label>
              <input v-model="form.title" type="text" class="input" placeholder="Example: Plumber" />
              <p v-if="err('title')" class="mt-1 text-sm text-red-600">{{ err('title') }}</p>
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Location</label>
              <input v-model="form.location" type="text" class="input" placeholder="Example: City center" />
              <p v-if="err('location')" class="mt-1 text-sm text-red-600">{{ err('location') }}</p>
            </div>
          </div>

          <p class="text-xs text-gray-600">
            The admin will check your account. After the approval, customers can find you.
          </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Password</label>
            <input v-model="form.password" type="password" class="input" placeholder="At least 8 letters" />
            <p v-if="err('password')" class="mt-1 text-sm text-red-600">{{ err('password') }}</p>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Repeat the password</label>
            <input v-model="form.password_confirmation" type="password" class="input" placeholder="Same password" />
          </div>
        </div>

        <button type="submit" class="btn btn-primary w-full" :disabled="loading">
          {{ loading ? 'Please wait...' : 'Sign up' }}
        </button>
      </form>

      <p class="text-center text-sm text-gray-600">
        You have an account?
        <router-link to="/login" class="text-blue-600 hover:underline">Login</router-link>
      </p>
    </div>
  </div>
</template>