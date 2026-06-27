<script setup>
import { ref, reactive, onMounted } from 'vue';
import { branchesApi } from '@/api/branches';

const branches = ref([]);
const isLoading = ref(false);
const isModalOpen = ref(false);
const isEditing = ref(false);
const currentBranchId = ref(null);

const form = reactive({
  city: '',
  address: ''
});

const fetchBranches = async () => {
  isLoading.value = true;
  try {
    const response = await branchesApi.getAll();
    
    if (response && response.data) {
      branches.value = Array.isArray(response.data) ? response.data : (response.data.data || []);
    } else if (Array.isArray(response)) {
      branches.value = response;
    } else {
      branches.value = [];
    }
    
  } catch (error) {
    console.error('Ошибка загрузки филиалов:', error);
    alert('Не удалось загрузить список филиалов');
  } finally {
    isLoading.value = false;
  }
};

const openCreateModal = () => {
  isEditing.value = false;
  currentBranchId.value = null;
  form.city = '';
  form.address = '';
  isModalOpen.value = true;
};

const openEditModal = (branch) => {
  isEditing.value = true;
  currentBranchId.value = branch.id;
  form.city = branch.city;
  form.address = branch.address;
  isModalOpen.value = true;
};

const handleSave = async () => {
  if (!form.city.trim() || !form.address.trim()) {
    alert('Заполните все поля формы');
    return;
  }

  try {
    const payload = {
      city: form.city.trim(),
      address: form.address.trim()
    };

    if (isEditing.value) {
      await branchesApi.update(currentBranchId.value, payload);
    } else {
      await branchesApi.create(payload);
    }

    isModalOpen.value = false;
    await fetchBranches();
  } catch (error) {
    console.error('Ошибка при сохранении филиала:', error);
    alert(error.response?.data?.message || 'Произошла ошибка при сохранении');
  }
};

const handleDelete = async (id) => {
  if (confirm('Вы уверены, что хотите удалить этот филиал? Все связанные данные могут быть затронуты.')) {
    try {
      await branchesApi.delete(id);
      await fetchBranches();
    } catch (error) {
      console.error('Ошибка удаления филиала:', error);
      alert('Не удалось удалить филиал. Возможно, к нему привязаны сотрудники или склады.');
    }
  }
};

onMounted(() => {
  fetchBranches();
});
</script>

<template>
  <div class="app-card-container">
    <div class="page-header">
      <h1>📍 Управление филиалами</h1>
      <button @click="openCreateModal" class="btn btn-primary">+ Добавить филиал</button>
    </div>

    <div v-if="isLoading" class="loading-state">Загрузка данных...</div>

    <div v-else class="table-responsive">
      <table class="app-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Город</th>
            <th>Адрес</th>
            <th>Действия</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="branch in branches" :key="branch.id">
            <td><code>#{{ branch.id }}</code></td>
            <td><strong>{{ branch.city }}</strong></td>
            <td>{{ branch.address }}</td>
            <td class="actions-td">
              <button @click="openEditModal(branch)" class="btn btn-edit">✏️ Изменить</button>
              <button @click="handleDelete(branch.id)" class="btn btn-delete">🗑️ Удалить</button>
            </td>
          </tr>
          <tr v-if="branches.length === 0">
            <td colspan="4" style="text-align: center; color: #64748b; padding: 30px;">
              Список филиалов пуст.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isModalOpen" class="modal-backdrop">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ isEditing ? '✏️ Редактировать филиал' : '🏢 Новый филиал' }}</h2>
          <button @click="isModalOpen = false" class="close-btn">&times;</button>
        </div>

        <form @submit.prevent="handleSave" class="modal-form">
          <div class="form-group">
            <label for="city">Город</label>
            <input 
              id="city"
              v-model="form.city" 
              type="text" 
              placeholder="Например: Москва" 
              required 
            />
          </div>

          <div class="form-group">
            <label for="address">Фактический адрес</label>
            <input 
              id="address"
              v-model="form.address" 
              type="text" 
              placeholder="Например: ул. Ленина, д. 10, оф. 4" 
              required 
            />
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
