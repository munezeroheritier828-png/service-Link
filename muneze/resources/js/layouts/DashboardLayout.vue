<script setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { auth, logout } from '../stores/auth';

const route = useRoute();
const router = useRouter();

const accent = { customer: 'bg-blue-700', provider: 'bg-green-700', admin: 'bg-purple-700' };
const badgeClass = { customer: 'badge-info', provider: 'badge-success', admin: 'badge-warning' };
const roleName = { customer: 'Customer', provider: 'Provider', admin: 'Admin' };

const role = computed(() => (auth.user ? auth.user.role : 'customer'));

const menu = computed(() => ({
  customer: [
    { label: 'Dashboard', to: '/dashboard/customer' },
    { label: 'Find a provider', to: '/find-service' },
    { label: 'My account', to: '/dashboard/account' },
  ],
  provider: [
    { label: 'Dashboard', to: '/dashboard/provider' },
    { label: 'Edit profile', to: '/dashboard/provider/profile' },
    { label: 'My account', to: '/dashboard/account' },
  ],
  admin: [
    { label: 'Dashboard', to: '/dashboard/admin' },
    { label: 'Providers', to: '/dashboard/admin/providers' },
    { label: 'Customers', to: '/dashboard/admin/customers' },
    { label: 'Requests', to: '/dashboard/admin/requests' },
    { label: 'Services', to: '/dashboard/admin/services' },
    { label: 'My account', to: '/dashboard/account' },
  ],
}[role.value]));

// Admin pages we build later
const soon = computed(() => (role.value === 'admin' ? ['Reports', 'Settings'] : []));

async function signOut() {
  await logout();
  router.push('/login');
}
</script>

<template>
  <div class="flex min-h-screen bg-gray-100 text-gray-800">
    <aside class="hidden w-60 shrink-0 flex-col gap-1 bg-gray-800 p-4 md:flex">
      <p class="text-2xl font-bold text-white">ServiceLink</p>
      <p class="mb-6 text-sm text-gray-400">{{ roleName[role] }} area</p>

      <router-link
        v-for="item in menu"
        :key="item.to"
        :to="item.to"
        class="rounded px-3 py-2"
        :class="route.path === item.to ? [accent[role], 'font-semibold text-white'] : 'text-gray-300 hover:bg-gray-700'"
      >
        {{ item.label }}
      </router-link>

      <span v-for="item in soon" :key="item" class="cursor-default rounded px-3 py-2 text-gray-500">
        {{ item }} <small>(soon)</small>
      </span>

      <router-link to="/" class="mt-auto rounded px-3 py-2 text-gray-300 hover:bg-gray-700">
        Back to website
      </router-link>
    </aside>

    <div class="min-w-0 flex-1">
      <header class="flex items-center justify-between bg-white px-6 py-4 shadow">
        <h1 class="text-2xl font-bold">{{ route.meta.title }}</h1>
        <div class="flex items-center gap-3">
          <span class="hidden text-sm text-gray-600 sm:inline">{{ auth.user && auth.user.name }}</span>
          <span class="badge" :class="badgeClass[role]">{{ roleName[role] }}</span>
          <button class="btn btn-light btn-sm" @click="signOut">Log out</button>
        </div>
      </header>

      <!-- Small screens: the menu is a row of links -->
      <nav class="flex gap-4 overflow-x-auto bg-white px-6 py-2 text-sm text-blue-700 md:hidden">
        <router-link v-for="item in menu" :key="item.to" :to="item.to" class="whitespace-nowrap">
          {{ item.label }}
        </router-link>
        <router-link to="/">Website</router-link>
      </nav>

      <main class="p-6">
        <slot />
      </main>
    </div>
  </div>
</template>