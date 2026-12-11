<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const categories = ref([]);
const name = ref('');
const editingId = ref(null);
const editName = ref('');
const loading = ref(true);
const error = ref('');
const notice = ref('');

function showError(e) {
  const data = e.response && e.response.data;
  error.value =
    (data && data.errors && Object.values(data.errors)[0][0]) ||
    (data && data.message) ||
    'Something went wrong.';
}

async function load() {
  try {
    const { data } = await axios.get('/api/admin/categories');
    categories.value = data;
  } catch (e) {
    error.value = 'We cannot load the services now.';
  } finally {
    loading.value = false;
  }
}

async function add() {
  error.value = '';
  notice.value = '';
  try {
    await axios.post('/api/admin/categories', { name: name.value });
    name.value = '';
    notice.value = 'The service was added.';
    await load();
  } catch (e) {
    showError(e);
  }
}

function startEdit(c) {
  editingId.value = c.id;
  editName.value = c.name;
}

async function saveEdit(c) {
  error.value = '';
  notice.value = '';
  try {
    await axios.put(`/api/admin/categories/${c.id}`, { name: editName.value });
    editingId.value = null;
    notice.value = 'The service was changed.';
    await load();
  } catch (e) {
    showError(e);
  }
}

async function remove(c) {
  if (!confirm(`Delete the service "${c.name}"?`)) return;
  error.value = '';
  notice.value = '';
  try {
    await axios.delete(`/api/admin/categories/${c.id}`);
    notice.value = 'The service was deleted.';
    await load();
  } catch (e) {
    showError(e);
  }
}

onMounted(load);
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <form @submit.prevent="add" class="card flex flex-col gap-3 sm:flex-row">
      <input v-model="name" type="text" class="input" placeholder="New service name (example: Photography)" />
      <button type="submit" class="btn btn-primary whitespace-nowrap">Add service</button>
    </form>

    <p v-if="error" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ error }}</p>
    <p v-if="notice" class="rounded bg-green-50 p-3 text-sm text-green-700">{{ notice }}</p>

    <section class="card">
      <p class="mb-3 text-sm text-gray-500">{{ loading ? 'Loading...' : `${categories.length} service(s)` }}</p>

      <div v-for="c in categories" :key="c.id" class="flex flex-wrap items-center gap-3 border-b py-3 last:border-0">
        <template v-if="editingId === c.id">
          <input v-model="editName" type="text" class="input max-w-xs" @keyup.enter="saveEdit(c)" />
          <button class="btn btn-success btn-sm" @click="saveEdit(c)">Save</button>
          <button class="btn btn-light btn-sm" @click="editingId = null">Cancel</button>
        </template>

        <template v-else>
          <span class="flex-1 font-semibold">{{ c.name }}</span>
          <span class="text-sm text-gray-500">{{ c.providers }} provider(s)</span>
          <button class="btn btn-light btn-sm" @click="startEdit(c)">Rename</button>
          <button class="btn btn-light btn-sm text-red-600" @click="remove(c)">Delete</button>
        </template>
      </div>
    </section>
  </div>
</template>