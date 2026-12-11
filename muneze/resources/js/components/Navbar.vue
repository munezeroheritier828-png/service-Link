<script setup>
import { useRouter } from 'vue-router';
import { auth, logout, homeFor } from '../stores/auth';

const router = useRouter();

const links = [
  { to: '/', label: 'Home' },
  { to: '/find-service', label: 'Find Service' },
  { to: '/services', label: 'Services' },
];

async function signOut() {
  await logout();
  router.push('/');
}
</script>

<template>
  <header class="bg-blue-700 shadow">
    <nav class="container-page flex flex-wrap items-center justify-between gap-3 py-3">
      <router-link to="/" class="text-xl font-bold text-white">ServiceLink</router-link>

      <div class="flex flex-wrap items-center gap-1">
        <router-link
          v-for="link in links"
          :key="link.to"
          :to="link.to"
          class="rounded px-3 py-1 text-white hover:bg-blue-600"
          exact-active-class="bg-blue-900"
        >
          {{ link.label }}
        </router-link>

        <template v-if="auth.user">
          <router-link :to="homeFor(auth.user.role)" class="rounded px-3 py-1 text-white hover:bg-blue-600">
            Dashboard
          </router-link>
          <span class="px-2 text-sm text-blue-100">{{ auth.user.name }}</span>
          <button class="px-3 text-white hover:underline" @click="signOut">Log out</button>
        </template>

        <template v-else>
          <router-link to="/login" class="px-3 text-white hover:underline">Login</router-link>
          <router-link to="/register" class="px-3 text-white hover:underline">Sign up</router-link>
          <router-link :to="{ path: '/register', query: { as: 'provider' } }" class="btn btn-white btn-sm">
            Provider
          </router-link>
        </template>
      </div>
    </nav>
  </header>
</template>