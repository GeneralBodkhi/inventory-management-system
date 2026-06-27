<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { warehouseKitsApi } from '@/api/warehouseKits';
import { kitsItemApi } from '@/api/kitsItem'; 
import { kitsApi } from '@/api/kits';         
import { branchesApi } from '@/api/branches'; 
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore();

const warehouseStock = ref([]);
const componentsList = ref([]); 
const kitsList = ref([]);       
const branches = ref([]);
const isLoading = ref(false);

const isModalOpen = ref(false);
const isEditing = ref(false);
const currentId = ref(null);
const selectedBranchFilter = ref('all');

const form = reactive({
  branch_id: '',
  kit_id: '', 
  count: 1
});

const fetchData = async () => {
  isLoading.value = true;
  try {
    const [stockRes, componentsRes, kitsRes, branchesRes] = await Promise.all([
      warehouseKitsApi.getAll(),
      kitsItemApi.getAll(),
      kitsApi.getAll(),
      branchesApi.getAll()
    ]);

    warehouseStock.value = stockRes?.data?.data || stockRes?.data || stockRes || [];
    componentsList.value = componentsRes?.data?.data || componentsRes?.data || componentsRes || [];
    kitsList.value = kitsRes?.data?.data || kitsRes?.data || kitsRes || [];
    branches.value = branchesRes?.data?.data || branchesRes?.data || branchesRes || [];

    console.log('Складские остатки (warehouseStock):', warehouseStock.value);
    console.log('Каталог деталей (componentsList):', componentsList.value);

    const userBranchId = authStore.user?.branch?.id || authStore.user?.branch_id;
    if (!authStore.isSuperAdmin && userBranchId) {
      selectedBranchFilter.value = String(userBranchId);
    }
  } catch (error) {
    console.error('Ошибка синхронизации склада:', error);
    alert('Не удалось загрузить остатки комплектующих на складе');
  } finally {
    isLoading.value = false;
  }
};

const filteredStock = computed(() => {
  if (selectedBranchFilter.value === 'all') {
    return warehouseStock.value;
  }
  return warehouseStock.value.filter(item => String(item.branch_id) === selectedBranchFilter.value);
});

const currentUserBranchName = computed(() => {
  if (authStore.user?.branch?.city) return authStore.user.branch.city;
  const id = authStore.user?.branch?.id || authStore.user?.branch_id;
  return getBranchName(id);
});

const openCreateModal = () => {
  const userBranchId = authStore.user?.branch?.id || authStore.user?.branch_id;

  if (!userBranchId) {
    alert('Ошибка авторизации: к вашему аккаунту не привязан филиал.');
    return;
  }
  
  isEditing.value = false;
  currentId.value = null;
  
  form.branch_id = Number(userBranchId); 
  form.kit_id = '';
  form.count = 1;
  isModalOpen.value = true;
};

const openEditModal = (item) => {
  isEditing.value = true;
  currentId.value = item.id;
  form.branch_id = item.branch_id;
  form.kit_id = item.kit_id; 
  form.count = item.count;
  isModalOpen.value = true;
};

const handleSave = async () => {
  if (!form.branch_id || !form.kit_id || form.count < 0) {
    alert('Пожалуйста, заполните все поля формы');
    return;
  }

  try {
    const payload = {
      branch_id: Number(form.branch_id),
      kit_id: Number(form.kit_id),
      count: Number(form.count)
    };

    if (isEditing.value) {
      await warehouseKitsApi.update(currentId.value, payload);
    } else {
      await warehouseKitsApi.create(payload);
    }

    isModalOpen.value = false;
    await fetchData();
  } catch (error) {
    console.error('Ошибка при сохранении:', error);
    if (error.response?.data?.errors) {
      const serverErrors = Object.values(error.response.data.errors).flat().join('\n');
      alert(`Ошибка валидации бэкенда:\n${serverErrors}`);
    } else {
      alert(error.response?.data?.message || 'Ошибка при сохранении баланса');
    }
  }
};

const handleDelete = async (id) => {
  if (confirm('Списать комплектующие со склада филиала?')) {
    try {
      await warehouseKitsApi.delete(id);
      await fetchData();
    } catch (error) {
      alert('Не удалось списать позицию');
    }
  }
};

const getBranchName = (id) => branches.value.find(b => b.id === id)?.city || `Филиал #${id}`;

const getComponentName = (id) => {
  const component = componentsList.value.find(c => c.id === id);
  if (component) return component.name;
  return `Деталь #${id}`;
};

onMounted(() => {
  fetchData();
});
</script>

<template>
  <div class="app-card-container">
    <div class="page-header">
      <div>
        <h1>🏬 Склад деталей</h1>
        <p class="subtitle">Учет запасов деталей на балансе филиалов</p>
      </div>
      <button @click="openCreateModal" class="btn btn-primary">📥 Добавить деталь</button>
    </div>

    <div class="filter-panel">
      <div class="filter-group">
        <label for="branchFilter">Склад филиала:</label>
        <select id="branchFilter" v-model="selectedBranchFilter" :disabled="!authStore.isSuperAdmin">
          <option value="all">🌐 Все филиалы (Глобальный остаток)</option>
          <option v-for="b in branches" :key="b.id" :value="String(b.id)">
            📍 {{ b.city }}
          </option>
        </select>
      </div>
    </div>

    <div v-if="isLoading" class="loading-state">Загрузка остатков...</div>

    <div v-else class="table-responsive">
      <table class="app-table">
        <thead>
          <tr>
            <th style="width: 80px;">ID</th>
            <th>Филиал / Склад</th>
            <th>Наименование детали</th>
            <th style="width: 150px; text-align: center;">Количество</th>
            <th style="width: 240px; text-align: center;">Действия</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in filteredStock" :key="item.id">
            <td><code>#{{ item.id }}</code></td>
            <td><strong>{{ getBranchName(item.branch_id) }}</strong></td>
            <td><span class="component-tag">🧩 {{ getComponentName(item.kit_id) }}</span></td>
            <td style="text-align: center;">
              <span class="count-badge" :class="{ 'empty': item.count === 0 }">
                {{ item.count }} шт.
              </span>
            </td>
            <td class="actions-td">
              <div class="actions-wrapper">
                <button @click="openEditModal(item)" class="btn btn-edit">✏️ Изменить</button>
                <button @click="handleDelete(item.id)" class="btn btn-delete">🗑️ Удалить</button>
              </div>
            </td>
          </tr>
          <tr v-if="filteredStock.length === 0">
            <td colspan="5" style="text-align: center; color: #64748b; padding: 40px;">
              На складе выбранного филиала пока нет деталей. Нажмите «Оприходовать на склад».
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isModalOpen" class="modal-backdrop" @click.self="isModalOpen = false">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ isEditing ? '✏️ Корректировка остатка' : '📥 Оприходование на склад' }}</h2>
          <button @click="isModalOpen = false" class="close-btn">&times;</button>
        </div>

        <form @submit.prevent="handleSave" class="modal-form">
          
          <div class="branch-info-badge">
            Целевой склад филиала: <strong>{{ currentUserBranchName }}</strong>
          </div>

          <div class="form-group">
            <label for="component">Выберите деталь</label>
            <select id="component" v-model="form.kit_id" :disabled="isEditing" required>
              <option value="" disabled>Выберите деталь...</option>
              <option v-for="c in componentsList" :key="c.id" :value="c.id">
                {{ c.name }} (ID: {{ c.id }})
              </option>
            </select>
          </div>

          <div class="form-group">
            <label for="count">Количество (шт.)</label>
            <input id="count" v-model="form.count" type="number" min="0" required />
          </div>

          <div class="modal-actions">
            <button type="button" @click="isModalOpen = false" class="btn btn-cancel">Отмена</button>
            <button type="submit" class="btn btn-save">Сохранить</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
