<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { warehouseApi } from '@/api/warehouseParts';
import { branchesApi } from '@/api/branches';
import { partsApi } from '@/api/parts';
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore();

const warehouseParts = ref([]);
const branches = ref([]);
const partTypes = ref([]);
const isLoading = ref(false);

const isModalOpen = ref(false);
const isEditing = ref(false);
const currentId = ref(null);
const selectedBranchFilter = ref('all');

const form = reactive({
  branch_id: '',
  part_type_id: '',
  count: 1
});

const fetchData = async () => {
  isLoading.value = true;
  try {
    const [warehouseRes, branchesRes, typesRes] = await Promise.all([
      warehouseApi.getAll(),
      branchesApi.getAll(),
      partsApi.getAllTypes()
    ]);

    warehouseParts.value = warehouseRes?.data?.data || warehouseRes?.data || warehouseRes || [];
    branches.value = branchesRes?.data?.data || branchesRes?.data || branchesRes || [];
    partTypes.value = typesRes?.data?.data || typesRes?.data || typesRes || [];

    console.log('Загруженные остатки деталей:', warehouseParts.value);

    const userBranchId = authStore.user?.branch?.id || authStore.user?.branch_id;
    if (!authStore.isSuperAdmin && userBranchId) {
      selectedBranchFilter.value = String(userBranchId);
    }
  } catch (error) {
    console.error('Ошибка загрузки склада деталей:', error);
    alert('Не удалось загрузить данные склада или справочники');
  } finally {
    isLoading.value = false;
  }
};

const filteredWarehouseParts = computed(() => {
  if (selectedBranchFilter.value === 'all') {
    return warehouseParts.value;
  }
  return warehouseParts.value.filter(item => {
    const itemBranchId = item.branch_id || item.branch?.id;
    return String(itemBranchId) === selectedBranchFilter.value;
  });
});

const openCreateModal = () => {
  const userBranchId = authStore.user?.branch?.id || authStore.user?.branch_id;
  
  isEditing.value = false;
  currentId.value = null;
  
  form.branch_id = authStore.isSuperAdmin ? '' : (Number(userBranchId) || '');
  form.part_type_id = '';
  form.count = 1;
  isModalOpen.value = true;
};

const openEditModal = (item) => {
  isEditing.value = true;
  currentId.value = item.id;
  form.branch_id = item.branch_id || item.branch?.id;
  form.part_type_id = item.part_type_id || item.part_type?.id;
  form.count = item.count;
  isModalOpen.value = true;
};

const handleSave = async () => {
  if (!form.branch_id || !form.part_type_id || form.count < 0) {
    alert('Пожалуйста, корректно заполните все поля формы');
    return;
  }

  try {
    const payload = {
      branch_id: Number(form.branch_id),
      part_type_id: Number(form.part_type_id),
      count: Number(form.count)
    };

    if (isEditing.value) {
      await warehouseApi.update(currentId.value, payload);
    } else {
      await warehouseApi.create(payload);
    }

    isModalOpen.value = false;
    await fetchData();
  } catch (error) {
    console.error('Ошибка сохранения складской позиции:', error);
    if (error.response?.data?.errors) {
      const serverErrors = Object.values(error.response.data.errors).flat().join('\n');
      alert(`Ошибка валидации бэкенда:\n${serverErrors}`);
    } else {
      alert(error.response?.data?.message || 'Произошла ошибка при сохранении изменений');
    }
  }
};

const handleDelete = async (id) => {
  if (confirm('Вы уверены, что хотите полностью списать эту запись со склада?')) {
    try {
      await warehouseApi.delete(id);
      await fetchData();
    } catch (error) {
      console.error('Ошибка удаления складской позиции:', error);
      alert('Не удалось удалить позицию.');
    }
  }
};

const getBranchCity = (id) => branches.value.find(b => b.id === id)?.city || `Филиал #${id}`;

const getPartTypeName = (item) => {
  if (item.part_type && item.part_type.name) return item.part_type.name;
  
  const targetId = item.part_type_id || item.part_type?.id;
  return partTypes.value.find(t => t.id === targetId)?.name || `Деталь #${targetId}`;
};

onMounted(() => {
  fetchData();
});
</script>

<template>
  <div class="app-card-container">
    <div class="page-header">
      <div>
        <h1>📦 Складской учет остатков деталей</h1>
        <p class="subtitle">Управление запасами одиночных комплектующих в разрезе филиалов</p>
      </div>
      <button @click="openCreateModal" class="btn btn-primary">📥 Оприходовать деталь</button>
    </div>

    <div class="filter-panel">
      <div class="filter-group">
        <label for="branchFilter">Выбрать склад филиала:</label>
        <select 
          id="branchFilter" 
          v-model="selectedBranchFilter" 
          :disabled="!authStore.isSuperAdmin"
        >
          <option value="all">🌐 Все филиалы (Глобальный остаток)</option>
          <option v-for="branch in branches" :key="branch.id" :value="String(branch.id)">
            📍 {{ branch.city }}
          </option>
        </select>
      </div>
    </div>

    <div v-if="isLoading" class="loading-state">Сверяем остатки на складах...</div>

    <div v-else class="table-responsive">
      <table class="app-table">
        <thead>
          <tr>
            <th style="width: 80px;">ID</th>
            <th>Филиал</th>
            <th>Категория / Тип детали</th>
            <th style="width: 150px; text-align: center;">Количество</th>
            <th style="width: 240px; text-align: center;">Действия</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in filteredWarehouseParts" :key="item.id">
            <td><code>#{{ item.id }}</code></td>
            <td><strong>{{ getBranchCity(item.branch_id || item.branch?.id) }}</strong></td>
            <td><span class="part-type-tag">⚙️ {{ getPartTypeName(item) }}</span></td>
            <td style="text-align: center;">
              <span class="count-badge" :class="{ 'empty': item.count === 0, 'low': item.count > 0 && item.count <= 5 }">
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
          <tr v-if="filteredWarehouseParts.length === 0">
            <td colspan="5" style="text-align: center; color: #64748b; padding: 40px;">
              По выбранному складу деталей на балансе не обнаружено.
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
          <div class="form-group">
            <label for="branch">Филиал (Склад хранения)</label>
            <select id="branch" v-model="form.branch_id" :disabled="isEditing || !authStore.isSuperAdmin" required>
              <option value="" disabled>Выберите филиал назначения...</option>
              <option v-for="branch in branches" :key="branch.id" :value="branch.id">
                {{ branch.city }} ({{ branch.address }})
              </option>
            </select>
          </div>

          <div class="form-group">
            <label for="part_type">Категория / Номенклатура детали</label>
            <select id="part_type" v-model="form.part_type_id" :disabled="isEditing" required>
              <option value="" disabled>Выберите тип детали...</option>
              <option v-for="type in partTypes" :key="type.id" :value="type.id">
                {{ type.name }} (ID: {{ type.id }})
              </option>
            </select>
          </div>

          <div class="form-group">
            <label for="count">Количество на балансе (шт.)</label>
            <input 
              id="count" 
              v-model="form.count" 
              type="number" 
              min="0" 
              placeholder="Введите точное число деталей..." 
              required 
            />
          </div>

          <div class="modal-actions">
            <button type="button" @click="isModalOpen = false" class="btn btn-cancel">Отмена</button>
            <button type="submit" class="btn btn-save">Принять на баланс</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
