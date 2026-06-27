// src/router/index.js
import { createRouter, createWebHistory } from 'vue-router';
import { routes } from './routes';
import { useAuthStore } from '@/stores/auth';

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
});

router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore();

  if (authStore.token && !authStore.isAuthenticated) {
    await authStore.checkAuth();
  }

  const isAuth = authStore.isAuthenticated;
  const userRole = authStore.user?.role;

  if (to.meta.requiresAuth && !isAuth) {
    return next({ name: 'login' });
  }

  if (to.meta.guestOnly && isAuth) {
    return next({ name: 'dashboard' });
  }

  if (to.meta.roles && !to.meta.roles.includes(userRole)) {
    alert('У вас нет прав для доступа к этому разделу');
    return next({ name: 'dashboard' });
  }

  next();
});

export default router;