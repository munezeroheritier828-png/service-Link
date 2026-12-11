<script setup>
import { reactive, ref } from 'vue';
import axios from 'axios';
import { auth } from '../../stores/auth';

const profile = reactive({
  name: auth.user.name,
  phone: auth.user.phone || '',
});
const pass = reactive({ current_password: '', password: '', password_confirmation: '' });

const profileErrors = ref({});
const passErrors = ref({});
const profileOk = ref('');
const passOk = ref('');
const profileFail = ref('');
const passFail = ref('');

const first = (errors, field) => (errors[field] ? errors[field][0] : '');

async function saveProfile() {
  profileErrors.value = {};
  profileOk.value = '';
  profileFail.value = '';
  try {
    const { data } = await axios.put('/api/account', { ...profile });
    auth.user = data;
    profileOk.value = 'Your information was saved.';
  } catch (e) {
    if (e.response && e.response.status === 422) profileErrors.value = e.response.data.errors || {};
    else profileFail.value = 'Something went wrong. Please try again.';
  }
}

async function savePassword() {
  passErrors.value = {};
  passOk.value = '';
  passFail.value = '';
  try {
    const { data } = await axios.put('/api/account/password', { ...pass });
    passOk.value = data.message;
    pass.current_password = '';
    pass.password = '';
    pass.password_confirmation = '';
  } catch (e) {
    if (e.response && e.response.status === 422) passErrors.value = e.response.data.errors || {};
    else passFail.value = 'Something went wrong. Please try again.';
  }
}
</script>

<template>
  <div class="mx-auto max-w-2xl space-y-6">
    <form @submit.prevent="saveProfile" class="card space-y-4 p-6">
      <h2 class="text-xl font-semibold">My information</h2>

      <p v-if="profileOk" class="rounded bg-green-50 p-3 text-sm text-green-700">{{ profileOk }}</p>
      <p v-if="profileFail" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ profileFail }}</p>

      <div>
        <label class="mb-1 block text-sm font-medium text-gray-700">Email</label>
        <input :value="auth.user.email" type="text" class="input bg-gray-100" disabled />
      </div>

      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">Full name</label>
          <input v-model="profile.name" type="text" class="input" />
          <p v-if="first(profileErrors, 'name')" class="mt-1 text-sm text-red-600">{{ first(profileErrors, 'name') }}</p>
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">Phone</label>
          <input v-model="profile.phone" type="text" class="input" />
          <p v-if="first(profileErrors, 'phone')" class="mt-1 text-sm text-red-600">{{ first(profileErrors, 'phone') }}</p>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">Save</button>
    </form>

    <form @submit.prevent="savePassword" class="card space-y-4 p-6">
      <h2 class="text-xl font-semibold">Change my password</h2>

      <p v-if="passOk" class="rounded bg-green-50 p-3 text-sm text-green-700">{{ passOk }}</p>
      <p v-if="passFail" class="rounded bg-red-50 p-3 text-sm text-red-700">{{ passFail }}</p>

      <div>
        <label class="mb-1 block text-sm font-medium text-gray-700">Current password</label>
        <input v-model="pass.current_password" type="password" class="input" />
        <p v-if="first(passErrors, 'current_password')" class="mt-1 text-sm text-red-600">{{ first(passErrors, 'current_password') }}</p>
      </div>

      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">New password</label>
          <input v-model="pass.password" type="password" class="input" placeholder="At least 8 letters" />
          <p v-if="first(passErrors, 'password')" class="mt-1 text-sm text-red-600">{{ first(passErrors, 'password') }}</p>
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-700">Repeat the new password</label>
          <input v-model="pass.password_confirmation" type="password" class="input" />
        </div>
      </div>

      <button type="submit" class="btn btn-primary">Change password</button>
    </form>
  </div>
</template>