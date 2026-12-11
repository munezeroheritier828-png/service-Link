<script setup>
import { computed } from 'vue';
import { auth } from '../stores/auth';
import { categories } from '../data/categories';

const year = new Date().getFullYear();

const explore = [
  { to: '/', label: 'Home' },
  { to: '/find-service', label: 'Find Service' },
  { to: '/services', label: 'Services' },
];

// The first 4 categories
const popular = categories.slice(0, 4).map((c) => ({
  label: c.name,
  to: { path: '/find-service', query: { category: c.name } },
}));

// Different links for visitors and for logged-in users
const account = computed(() =>
  auth.user
    ? [{ label: 'Find a provider', to: '/find-service' }]
    : [
        { label: 'Login', to: '/login' },
        { label: 'Sign up', to: '/register' },
        { label: 'Provider', to: { path: '/register', query: { as: 'provider' } } },
      ]
);

function toTop() {
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<template>
  <footer class="bg-gray-800 text-gray-300">
    <div class="container-page grid gap-8 py-12 sm:grid-cols-2 lg:grid-cols-4">
      <!-- About -->
      <div>
        <p class="text-2xl font-bold text-white">ServiceLink</p>
        <p class="mt-2 text-sm">Connecting customers with trusted service providers.</p>
        <div class="mt-4 space-y-1 text-sm">
          <p>support@servicelink.test</p>
          <p>0000 000 000</p>
        </div>
      </div>

      <!-- Explore -->
      <div>
        <h3 class="mb-3 font-semibold text-white">Explore</h3>
        <ul class="space-y-2 text-sm">
          <li v-for="l in explore" :key="l.label">
            <router-link :to="l.to" class="hover:text-white hover:underline">{{ l.label }}</router-link>
          </li>
        </ul>
      </div>

      <!-- Popular services -->
      <div>
        <h3 class="mb-3 font-semibold text-white">Popular services</h3>
        <ul class="space-y-2 text-sm">
          <li v-for="l in popular" :key="l.label">
            <router-link :to="l.to" class="hover:text-white hover:underline">{{ l.label }}</router-link>
          </li>
        </ul>
      </div>

      <!-- Account -->
      <div>
        <h3 class="mb-3 font-semibold text-white">Account</h3>
        <ul class="space-y-2 text-sm">
          <li v-for="l in account" :key="l.label">
            <router-link :to="l.to" class="hover:text-white hover:underline">{{ l.label }}</router-link>
          </li>
        </ul>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="border-t border-gray-700">
      <div class="container-page flex flex-col items-center justify-between gap-2 py-4 text-sm text-gray-400 sm:flex-row">
        <p>© {{ year }} ServiceLink. All rights reserved.</p>
        <button type="button" class="hover:text-white" @click="toTop">Back to top ↑</button>
      </div>
    </div>
  </footer>
</template>