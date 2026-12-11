<script setup>
import Navbar from '../components/Navbar.vue';
import Footer from '../components/Footer.vue';
import { auth } from '../stores/auth';
</script>

<template>
  <div class="flex min-h-screen flex-col bg-gray-50 text-gray-800">
    <Navbar />

    <p
      v-if="auth.user && auth.user.provider_profile && auth.user.provider_profile.status === 'pending'"
      class="bg-yellow-100 px-4 py-2 text-center text-sm text-yellow-800"
    >
      Your provider account waits for the admin approval. Customers will see you after it.
    </p>

    <main class="flex-1">
      <slot />
    </main>
    <Footer />
  </div>
</template>