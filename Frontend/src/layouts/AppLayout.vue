<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const authStore = useAuthStore();

const isDark = ref(false);

onMounted(() => {
  const savedTheme = localStorage.getItem('theme');
  if (savedTheme === 'dark' || 
     (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    enableDarkTheme();
  }
});

const toggleTheme = () => {
  console.log('Переключение темы. Сейчас:', isDark.value ? 'тёмная' : 'светлая');
  if (isDark.value) {
    disableDarkTheme();
  } else {
    enableDarkTheme();
  }
};

const enableDarkTheme = () => {
  isDark.value = true;
  document.documentElement.classList.add('dark');
  localStorage.setItem('theme', 'dark');
};

const disableDarkTheme = () => {
  isDark.value = false;
  document.documentElement.classList.remove('dark');
  localStorage.setItem('theme', 'light');
};

const activeSubmenu = ref({ arduino: true, lego: true });

const toggleSubmenu = (menu) => {
  activeSubmenu.value[menu] = !activeSubmenu.value[menu];
};

const handleLogout = async () => {
  if (confirm('Вы уверены, что хотите выйти?')) {
    await authStore.logout();
    router.push('/login');
  }
};
</script>

<template>
  <div class="app-layout">
    <aside class="sidebar">
      <!-- Логотип + Переключатель темы -->
      <div class="logo-header">
        <div class="logo">
          <h3>ERP Inventory</h3>
          <span class="user-role">{{ authStore.user?.role }}</span>
        </div>
        
        <button 
          @click="toggleTheme" 
          class="theme-btn"
          :title="isDark ? 'Включить светлую тему' : 'Включить тёмную тему'"
        >
          {{ isDark ? '🌙' : '☀️' }}
        </button>
      </div>
      
      <nav class="menu">
        <!-- меню без изменений -->
        <router-link to="/" class="menu-item" active-class="active">📊 Главная</router-link>

        <div v-if="authStore.isSuperAdmin" class="menu-group">
          <div class="group-title">🛡️ Администрирование</div>
          <router-link to="/branches" class="menu-item sub-item" active-class="active">📍 Филиалы</router-link>
          <router-link to="/users" class="menu-item sub-item" active-class="active">👥 Сотрудники</router-link>
        </div>

        <div v-if="authStore.isAdmin" class="menu-group">
          <button @click="toggleSubmenu('arduino')" class="group-trigger" type="button">
            <span>🤖 Arduino</span>
            <span class="arrow" :class="{ rotated: activeSubmenu.arduino }">▼</span>
          </button>
          <div v-show="activeSubmenu.arduino" class="submenu-list">
            <router-link to="/projects" class="menu-item sub-item" active-class="active">📁 Проекты</router-link>
            <router-link to="/parts/types" class="menu-item sub-item" active-class="active">📂 Типы деталей</router-link>
            <router-link to="/warehouse/parts" class="menu-item" active-class="active">📦 Свободные детали</router-link>
          </div>
        </div>

        <div v-if="authStore.isAdmin" class="menu-group">
          <button @click="toggleSubmenu('lego')" class="group-trigger" type="button">
            <span>🧱 Наборы Wedo</span>
            <span class="arrow" :class="{ rotated: activeSubmenu.lego }">▼</span>
          </button>
          <div v-show="activeSubmenu.lego" class="submenu-list">
            <router-link to="/kits/assembly" class="menu-item sub-item" active-class="active">⚙️ Комплекты</router-link>
            <router-link to="/kits/items" class="menu-item sub-item" active-class="active">🧩 Детали</router-link>
            <router-link to="/warehouse/kits" class="menu-item" active-class="active">📦 Свободные детали</router-link>
          </div>
        </div>

        <router-link 
          v-if="authStore.isSuperAdmin || authStore.isAdmin" 
          to="/students" 
          class="menu-item" 
          active-class="active"
        >
          🎓 Студенты
        </router-link>

        
      </nav>
    </aside>

    <div class="main-viewport">
      <header class="top-bar">
        <div class="branch-info">
          📍 Филиал: <strong>{{ authStore.user?.branch?.city || 'Все филиалы (Глобальный)' }}</strong>
        </div>
        <div class="user-profile">
          <span class="username">👤 {{ authStore.user?.name }}</span>
          <button @click="handleLogout" class="logout-btn">Выйти</button>
        </div>
      </header>

      <main class="content-area">
        <slot />
      </main>
    </div>
  </div>
</template>

<style scoped>
/* ========== ЛОГО + ТЕМА ========== */
.logo-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 20px 16px 20px;
  border-bottom: 1px solid #334155;
}

.logo {
  display: flex;
  flex-direction: column;
}

.logo h2 {
  margin: 0;
  font-size: 1.35rem;
  font-weight: 700;
  letter-spacing: 0.5px;
  color: white;
}

.user-role {
  font-size: 0.75rem;
  color: #38bdf8;
  text-transform: uppercase;
  font-weight: 600;
  margin-top: 3px;
}

/* Переключатель темы */
.theme-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #334155;
  color: #e2e8f0;
  border: none;
  font-size: 1.4rem;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.25s ease;
  flex-shrink: 0;
}

.theme-btn:hover {
  background: #475569;
  transform: scale(1.08);
}

/* Убираем старые бордеры от предыдущих версий */
.logo-header + .menu,
.sidebar .logo {
  border-bottom: none !important;
}
</style>