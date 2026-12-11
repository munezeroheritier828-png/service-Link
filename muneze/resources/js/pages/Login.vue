<script setup>
import { ref, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { login, homeFor } from '../stores/auth';

const route = useRoute();
const router = useRouter();

const email = ref('');
const password = ref('');
const error = ref('');
const loading = ref(false);

const isProvider = computed(() => route.query.as === 'provider');

async function submit() {
  error.value = '';
  loading.value = true;
  try {
    const user = await login(email.value, password.value);
   router.push(homeFor(user.role));
  } catch (e) {
    const status = e.response && e.response.status;
    if (status === 422) {
      error.value = Object.values(e.response.data.errors)[0][0];
    } else if (status === 429) {
      error.value = 'Too many tries. Please wait one minute.';
    } else {
      error.value = 'Something went wrong. Please try again.';
    }
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <div class="container-page section">
    <div class="card mx-auto max-w-md space-y-4 p-8">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">
          {{ isProvider ? 'Provider login' : 'Login' }}
        </h1>
        <p class="text-sm text-gray-600">
          {{ isProvider ? 'Sign in to see your requests.' : 'Sign in to your ServiceLink account.' }}
        </p>
      </div>

      <p v-if="error" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>

      <form @submit.prevent="submit" class="space-y-3">
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">Email</label>
          <input v-model="email" type="email" class="input" placeholder="you@example.com" />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">Password</label>
          <input v-model="password" type="password" class="input" placeholder="Your password" />
        </div>
        <button type="submit" class="btn btn-primary w-full" :disabled="loading">
          {{ loading ? 'Please wait...' : 'Login' }}
        </button>
            <p class="text-center text-sm text-gray-600">
        No account yet?
        <router-link to="/register" class="text-blue-600 hover:underline">Sign up</router-link>
      </p>
      </form>
    </div>
  </div>
</template>