<script setup>
import { ref, reactive, onMounted } from 'vue';
import { usersApi } from '@/api/users';
import { branchesApi } from '@/api/branches';

const users = ref([]);
const branches = ref([]);
const isLoading = ref(false);
const isModalOpen = ref(false);
const isEditing = ref(false);
const currentUserId = ref(null);
const showPassword = ref(false);

const form = reactive({
  name: '',
  username: '',
  password: '',
  role: 'admin',
  branch_id: ''
});

const fetchData = async () => {
  isLoading.value = true;
  try {
    const [usersResponse, branchesResponse] = await Promise.all([
      usersApi.getAll(),
      branchesApi.getAll()
    ]);

    if (usersResponse && usersResponse.data) {
      users.value = Array.isArray(usersResponse.data) ? usersResponse.data : (usersResponse.data.data || []);
    } else if (Array.isArray(usersResponse)) {
      users.value = usersResponse;
    } else {
      users.value = [];
    }

    if (branchesResponse && branchesResponse.data) {
      branches.value = Array.isArray(branchesResponse.data) ? branchesResponse.data : (branchesResponse.data.data || []);
    } else if (Array.isArray(branchesResponse)) {
      branches.value = branchesResponse;
    } else {
      branches.value = [];
    }

  } catch (error) {
    console.error('Ошибка загрузки данных:', error);
    alert('Не удалось загрузить данные пользователей или филиалов');
  } finally {
    isLoading.value = false;
  }
};

const openCreateModal = () => {
  isEditing.value = false;
  currentUserId.value = null;
  showPassword.value = false;
  form.name = '';
  form.username = '';
  form.password = '';
  form.role = 'admin';
  form.branch_id = '';
  isModalOpen.value = true;
};

const openEditModal = (user) => {
  isEditing.value = true;
  currentUserId.value = user.id;
  showPassword.value = false;
  form.name = user.name;
  form.username = user.username;
  form.password = ''; 
  form.role = user.role;
  
  form.branch_id = user.branch_id || user.branch?.id || '';
  
  isModalOpen.value = true;
};

const handleSave = async () => {
  if (!form.name.trim() || !form.username.trim() || !form.role) {
    alert('Пожалуйста, заполните обязательные поля: Логин, Имя и Роль');
    return;
  }

  if (form.role === 'admin' && !form.branch_id) {
    alert('Для администратора необходимо выбрать филиал');
    return;
  }

  if (!isEditing.value && !form.password) {
    alert('Пароль обязателен при создании нового пользователя');
    return;
  }

  try {
    const payload = {
      name: form.name.trim(),
      username: form.username.trim(),
      role: form.role,
      branch_id: form.branch_id ? Number(form.branch_id) : null
    };

    if (form.password) {
      payload.password = form.password;
    }

    if (isEditing.value) {
      await usersApi.update(currentUserId.value, payload);
    } else {
      await usersApi.create(payload);
    }

    isModalOpen.value = false;
    await fetchData();
  } catch (error) {
    console.error('Ошибка сохранения пользователя:', error);
    alert(error.response?.data?.message || 'Произошла ошибка при сохранении');
  }
};

const handleDelete = async (id) => {
  if (confirm('Вы уверены, что хотите удалить этого пользователя?')) {
    try {
      await usersApi.delete(id);
      await fetchData();
    } catch (error) {
      console.error('Ошибка удаления:', error);
      alert('Не удалось удалить пользователя');
    }
  }
};

const getBranchCity = (user) => {
  if (user.role === 'superadmin') return '🌍 Глобальный доступ';
  const branchId = user.branch_id || user.branch?.id;
  if (!branchId) return '📍 Филиал не привязан';

  if (user.branch && user.branch.city) {
    return `📍 ${user.branch.city} (${user.branch.address || ''})`;
  }

  if (Array.isArray(branches.value) && branches.value.length > 0) {
    const found = branches.value.find(b => b.id === Number(branchId));
    if (found) return `📍 ${found.city} (${found.address})`;
  }

  return `📍 Филиал №${branchId}`;
};

onMounted(() => {
  fetchData();
});
</script>

<template>
  <div class="app-card-container">
    <div class="page-header">
      <h1>👥 Управление сотрудниками</h1>
      <button @click="openCreateModal" class="btn btn-primary">+ Добавить пользователя</button>
    </div>

    <div v-if="isLoading" class="loading-state">Загрузка пользователей...</div>

    <div v-else class="table-responsive">
      <table class="app-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Логин для входа</th>
            <th>Имя сотрудника</th>
            <th>Роль</th>
            <th>Закрепленный филиал</th>
            <th>Действия</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="user in users" :key="user.id">
            <td><code>#{{ user.id }}</code></td>
            <td>
              <code class="username-code" v-if="user.username">@{{ user.username }}</code>
              <span v-else style="color: #94a3b8; font-style: italic;">не указан</span>
            </td>
            <td><strong>{{ user.name }}</strong></td>
            <td>
              <span class="badge" :class="user.role">
                {{ user.role }}
              </span>
            </td>
            <td>
              <span>{{ getBranchCity(user) }}</span>
            </td>
            <td class="actions-td">
              <button @click="openEditModal(user)" class="btn btn-edit">✏️ Изменить</button>
              <button @click="handleDelete(user.id)" class="btn btn-delete">🗑️ Удалить</button>
            </td>
          </tr>
          <tr v-if="users.length === 0">
            <td colspan="6" style="text-align: center; color: #64748b; padding: 20px;">
              Пользователи не найдены.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isModalOpen" class="modal-backdrop">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ isEditing ? '✏️ Редактирование прав' : '✨ Новый пользователь' }}</h2>
          <button @click="isModalOpen = false" class="close-btn">&times;</button>
        </div>

        <form @submit.prevent="handleSave" class="modal-form">
          <div class="form-group">
            <label for="username">Логин (ID для авторизации)</label>
            <input 
              id="username" 
              v-model="form.username" 
              type="text" 
              placeholder="Например: admin_lipetsk" 
              required 
              :disabled="isEditing"
            />
          </div>

          <div class="form-group">
            <label for="name">Имя сотрудника (ФИО)</label>
            <input id="name" v-model="form.name" type="text" placeholder="Например: Иванов Иван Петрович" required />
          </div>

          <div class="form-group">
            <label for="password">
              Пароль 
              <span v-if="isEditing" class="hint">(заполняйте только для смены)</span>
            </label>
            <div class="password-input-wrapper">
              <input 
                id="password" 
                v-model="form.password" 
                :type="showPassword ? 'text' : 'password'" 
                placeholder="Минимум 8 символов..." 
                :required="!isEditing" 
              />
              <button 
                type="button" 
                class="password-toggle-btn" 
                @click="showPassword = !showPassword"
                title="Показать/скрыть пароль"
              >
                {{ showPassword ? '👁️' : '🕶️' }}
              </button>
            </div>
          </div>

          <div class="form-group">
            <label for="role">Уровень доступа (Роль)</label>
            <select id="role" v-model="form.role">
              <option value="admin">Admin (Администратор филиала)</option>
              <option value="superadmin">Superadmin (Глобальный директор)</option>
            </select>
          </div>

          <div class="form-group" v-if="form.role !== 'superadmin'">
            <label for="branch">Привязка к филиалу</label>
            <select id="branch" v-model="form.branch_id" :required="form.role === 'admin'">
              <option value="" disabled>Выберите филиал...</option>
              <option v-for="branch in branches" :key="branch.id" :value="branch.id">
                {{ branch.city }} ({{ branch.address }})
              </option>
            </select>
          </div>
          <div class="form-group" v-else>
            <label>Привязка к филиалу</label>
            <input type="text" value="Не требуется (Глобальный доступ)" disabled style="background: #f1f5f9; color: #64748b;" />
          </div>

          <div class="modal-actions">
            <button type="button" @click="isModalOpen = false" class="btn btn-cancel">Отмена</button>
            <button type="submit" class="btn btn-primary">Сохранить</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
