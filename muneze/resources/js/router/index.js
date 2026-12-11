import { createRouter, createWebHistory } from 'vue-router';
import { auth, fetchUser, homeFor } from '../stores/auth';
import Home from '../pages/Home.vue';
import FindService from '../pages/FindService.vue';
import Services from '../pages/Services.vue';
import Provider from '../pages/ProviderProfile.vue';
import Login from '../pages/Login.vue';
import Register from '../pages/Register.vue';
import CustomerDashboard from '../pages/dashboard/CustomerDashboard.vue';
import ProviderDashboard from '../pages/dashboard/ProviderDashboard.vue';
import ProviderProfileEdit from '../pages/dashboard/ProviderProfileEdit.vue';
import AdminDashboard from '../pages/dashboard/AdminDashboard.vue';
import AdminProviders from '../pages/dashboard/AdminProviders.vue';
import AdminCustomers from '../pages/dashboard/AdminCustomers.vue';
import AdminRequests from '../pages/dashboard/AdminRequests.vue';
import AdminServices from '../pages/dashboard/AdminServices.vue';
import Account from '../pages/dashboard/Account.vue';

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', component: Home },
    { path: '/find-service', component: FindService },
    { path: '/services', component: Services },
    { path: '/provider/:id', component: Provider },
    { path: '/login', component: Login, meta: { guestOnly: true } },
    { path: '/register', component: Register, meta: { guestOnly: true } },

    // /dashboard sends each person to his own dashboard
    { path: '/dashboard', component: Home, meta: { roleRedirect: true } },

    // Customer
    {
      path: '/dashboard/customer',
      component: CustomerDashboard,
      meta: { layout: 'dashboard', roles: ['customer'], title: 'My dashboard' },
    },

    // Provider
    {
      path: '/dashboard/provider',
      component: ProviderDashboard,
      meta: { layout: 'dashboard', roles: ['provider'], title: 'Provider dashboard' },
    },
    {
      path: '/dashboard/provider/profile',
      component: ProviderProfileEdit,
      meta: { layout: 'dashboard', roles: ['provider'], title: 'Edit my profile' },
    },

    // Admin
    {
      path: '/dashboard/admin',
      component: AdminDashboard,
      meta: { layout: 'dashboard', roles: ['admin'], title: 'Admin dashboard' },
    },
    {
      path: '/dashboard/admin/providers',
      component: AdminProviders,
      meta: { layout: 'dashboard', roles: ['admin'], title: 'Providers' },
    },
    {
      path: '/dashboard/admin/customers',
      component: AdminCustomers,
      meta: { layout: 'dashboard', roles: ['admin'], title: 'Customers' },
    },
    {
      path: '/dashboard/admin/requests',
      component: AdminRequests,
      meta: { layout: 'dashboard', roles: ['admin'], title: 'Requests' },
    },
    {
      path: '/dashboard/admin/services',
      component: AdminServices,
      meta: { layout: 'dashboard', roles: ['admin'], title: 'Services' },
    },

    // All roles
    {
      path: '/dashboard/account',
      component: Account,
      meta: { layout: 'dashboard', roles: ['customer', 'provider', 'admin'], title: 'My account' },
    },

    { path: '/admin', redirect: '/dashboard/admin' },
  ],
  scrollBehavior() {
    return { top: 0 };
  },
});

router.beforeEach(async (to) => {
  if (!auth.loaded) {
    await fetchUser();
  }

  if (to.meta.roleRedirect) {
    return auth.user ? homeFor(auth.user.role) : '/login';
  }

  // A page is only for the roles in the list
  if (to.meta.roles && (!auth.user || !to.meta.roles.includes(auth.user.role))) {
    return auth.user ? homeFor(auth.user.role) : '/login';
  }

  if (to.meta.guestOnly && auth.user) {
    return homeFor(auth.user.role);
  }
});

export default router;