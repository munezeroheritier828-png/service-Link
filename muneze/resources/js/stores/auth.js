import { reactive } from 'vue';
import axios from 'axios';

export const auth = reactive({
  user: null,
  loaded: false,
});

// Where does each role start after login?
export function homeFor(role) {
  return {
    customer: '/dashboard/customer',
    provider: '/dashboard/provider',
    admin: '/dashboard/admin',
  }[role] || '/';
}

export async function fetchUser() {
  try {
    const { data } = await axios.get('/api/user');
    auth.user = data && typeof data === 'object' && data.id ? data : null;
  } catch (error) {
    auth.user = null;
  }
  auth.loaded = true;
}

export async function login(email, password) {
  const { data } = await axios.post('/api/login', { email, password });
  auth.user = data;
  return data;
}

export async function register(form) {
  const { data } = await axios.post('/api/register', form);
  auth.user = data;
  return data;
}

export async function logout() {
  await axios.post('/api/logout');
  auth.user = null;
}