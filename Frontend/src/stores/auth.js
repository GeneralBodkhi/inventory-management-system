import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { authApi } from '@/api/auth';

export const useAuthStore = defineStore('auth', () => {

  const user = ref(
    JSON.parse(localStorage.getItem('user_session') || 'null')
  );

  const token = ref(
    localStorage.getItem('auth_token')
  );

  const isLoading = ref(false);

  /*
  |--------------------------------------------------------------------------
  | Getters
  |--------------------------------------------------------------------------
  */

  const isAuthenticated = computed(() => {
    return !!token.value && !!user.value;
  });

  const isSuperAdmin = computed(() => {
    return user.value?.role === 'superadmin';
  });

  const isAdmin = computed(() => {
    return user.value?.role === 'admin';
  });

  const currentBranchId = computed(() => {
    return user.value?.branch_id || user.value?.branch?.id || null;
  });

  /*
  |--------------------------------------------------------------------------
  | Actions
  |--------------------------------------------------------------------------
  */

  async function login(credentials) {
    isLoading.value = true;

    try {
      const data = await authApi.login(credentials);

      token.value = data.access_token;
      user.value = data.user;

      localStorage.setItem('auth_token', data.access_token);
      localStorage.setItem(
        'user_session',
        JSON.stringify(data.user)
      );

      return true;

    } catch (error) {
      console.error('Login failed:', error);
      throw error;

    } finally {
      isLoading.value = false;
    }
  }

  async function checkAuth() {

    if (!token.value || !user.value) {
      logout();
      return false;
    }

    return true;
  }

  async function logout() {

    try {
      if (token.value) {
        await authApi.logout();
      }

    } catch (error) {
      console.error('Logout API error:', error);

    } finally {

      token.value = null;
      user.value = null;

      localStorage.removeItem('auth_token');
      localStorage.removeItem('user_session');
    }
  }

  return {

    user,
    token,
    isLoading,

    isAuthenticated,
    isSuperAdmin,
    isAdmin,
    currentBranchId,

    login,
    checkAuth,
    logout,
  };
});