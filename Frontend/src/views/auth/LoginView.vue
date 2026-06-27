<!-- src/views/auth/LoginView.vue -->
<script setup>
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const authStore = useAuthStore();

const form = reactive({
  username: '',
  password: ''
});

const errorMessage = ref('');

const onSubmit = async () => {
  if (!form.username.trim() || !form.password.trim()) {
    errorMessage.value = 'Заполните все поля';
    return;
  }

  errorMessage.value = '';

  try {
    const success = await authStore.login({
      username: form.username,
      password: form.password
    });

    if (success) {
      router.push('/');
    }
  } catch (error) {
    if (error.response?.data?.message) {
      errorMessage.value = error.response.data.message;
    } else {
      errorMessage.value = 'Не удалось связаться с сервером. Проверьте сеть.';
    }
  }
};
</script>

<template>
  <div class="login-card">
    <div class="card-header">
      <h2>Авторизация</h2>
      <p>Система контроля складских остатков</p>
    </div>

    <!-- Вывод ошибки, если она есть -->
    <div v-if="errorMessage" class="error-alert">
      ⚠️ {{ errorMessage }}
    </div>

    <form @submit.prevent="onSubmit" class="login-form">
      <div class="form-group">
        <label for="username">Имя пользователя (Логин)</label>
        <input
          id="username"
          v-model="form.username"
          type="text"
          placeholder="Введите логин..."
          :disabled="authStore.isLoading"
          autocomplete="username"
        />
      </div>

      <div class="form-group">
        <label for="password">Пароль</label>
        <input
          id="password"
          v-model="form.password"
          type="password"
          placeholder="Введите пароль..."
          :disabled="authStore.isLoading"
          autocomplete="current-password"
        />
      </div>

      <button 
        type="submit" 
        class="submit-btn" 
        :disabled="authStore.isLoading"
      >
        <span v-if="authStore.isLoading">Вход в систему...</span>
        <span v-else>Войти</span>
      </button>
    </form>
  </div>
</template>
