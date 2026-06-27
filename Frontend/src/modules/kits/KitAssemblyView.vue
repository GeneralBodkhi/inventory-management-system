<script setup>
import { ref, reactive, onMounted } from 'vue';
import { useAuthStore } from '@/stores/auth';
import { kitsApi } from '@/api/kits'; 
import { kitsItemApi } from '@/api/kitsItem';

const authStore = useAuthStore();

const kits = ref([]);
const componentsList = ref([]);
const isLoading = ref(false);
const isModalOpen = ref(false);
const isEditing = ref(false);
const currentKitId = ref(null);

const form = reactive({
  number: '',
  items: [] 
});

const fetchData = async () => {
  isLoading.value = true;
  try {
    const [kitsRes, componentsRes] = await Promise.all([
      kitsApi.getAll(),
      kitsItemApi.getAll()
    ]);
    
    kits.value = kitsRes?.data?.data || kitsRes?.data || kitsRes || [];
    
    componentsList.value = componentsRes?.data?.data || componentsRes?.data || componentsRes || [];
  } catch (error) {
    console.error('Ошибка загрузки данных:', error);
    alert('Не удалось загрузить данные системы');
  } finally {
    isLoading.value = false;
  }
};

const openCreateModal = () => {
  isEditing.value = false;
  currentKitId.value = null;
  form.number = '';
  form.items = [{ part_id: '', quantity: 1 }];
  isModalOpen.value = true;
};

const openEditModal = (kit) => {
  isEditing.value = true;
  currentKitId.value = kit.id;
  form.number = kit.number;
  
  form.items = Array.isArray(kit.items) 
    ? kit.items.map(item => ({
        part_id: Number(item.id),
        quantity: Number(item.pivot?.count || 1) 
      })) 
    : [];
  
  isModalOpen.value = true;
};

const addItemRow = () => {
  form.items.push({ part_id: '', quantity: 1 });
};

const removeItemRow = (index) => {
  form.items.splice(index, 1);
};

const handleSave = async () => {
  if (!String(form.number).trim()) {
    alert('Пожалуйста, введите номер комплекта');
    return;
  }

  if (form.items.length === 0) {
    alert('В комплекте должен быть минимум один компонент');
    return;
  }

  const hasEmptySelection = form.items.some(item => !item.part_id);
  if (hasEmptySelection) {
    alert('Пожалуйста, выберите детали во всех строках');
    return;
  }

  try {
    const userBranchId = authStore.user?.branch?.id || authStore.user?.branch_id;

    const payload = {
      number: String(form.number).trim(),
      branch_id: userBranchId ? Number(userBranchId) : null,
      items: form.items.map(item => ({
        id: Number(item.part_id),
        quantity: Number(item.quantity)
      }))
    };

    if (isEditing.value) {
      await kitsApi.update(currentKitId.value, payload);
    } else {
      await kitsApi.create(payload);
    }

    isModalOpen.value = false;
    await fetchData();
  } catch (error) {
    console.error('Ошибка при сохранении комплекта:', error);
    if (error.response?.data?.errors) {
      const errors = error.response.data.errors;
      alert(`Ошибка валидации бэкенда:\n${Object.values(errors).flat().join('\n')}`);
    } else {
      alert(error.response?.data?.message || 'Произошла ошибка при сохранении');
    }
  }
};

const handleDelete = async (id) => {
  if (confirm('Вы уверены, что хотите удалить этот комплект?')) {
    try {
      await kitsApi.delete(id);
      await fetchData();
    } catch (error) {
      alert('Не удалось удалить комплект');
    }
  }
};

const getComponentDetailName = (id) => {
  const comp = componentsList.value.find(c => c.id === id);
  return comp ? comp.name : `Деталь #${id}`;
};

onMounted(() => {
  fetchData();
});
</script>

<template>
  <div class="app-card-container">
    <div class="page-header">
      <h1>📦 Сборка комплектов</h1>
      <button @click="openCreateModal" class="btn btn-primary">+ Создать комплект</button>
    </div>

    <div v-if="isLoading" class="loading-state">Загрузка данных...</div>

    <div v-else class="table-responsive">
      <table class="app-table">
        <thead>
          <tr>
            <th style="width: 80px;">ID</th>
            <th>Номер комплекта</th>
            <th>Филиал</th>
            <th style="width: 380px;">Состав набора (Детали)</th>
            <th style="width: 240px;">Действия</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="kit in kits" :key="kit.id">
            <td><code>#{{ kit.id }}</code></td>
            <td><strong>Комплект №{{ kit.number }}</strong></td>
            <td>📍 {{ kit.branch?.city || 'Основной филиал' }}</td>
            <td>
              <div class="items-summary">
                <span v-for="item in kit.items" :key="item.id" class="item-tag">
                  🧩 {{ item.name || getComponentDetailName(item.id) }} 
                  <b class="qty-label">x{{ item.pivot?.count || 1 }} шт.</b>
                </span>
                <span v-if="!kit.items?.length" class="no-items">Пустой состав</span>
              </div>
            </td>
            <td class="actions-td">
              <div class="actions-wrapper">
                <button @click="openEditModal(kit)" class="btn btn-edit">✏️ Изменить</button>
                <button @click="handleDelete(kit.id)" class="btn btn-delete">🗑️ Удалить</button>
              </div>
            </td>
          </tr>
          
          <tr v-if="kits.length === 0">
            <td colspan="5" style="text-align: center; color: #64748b; padding: 40px;">
              Комплектов пока нет. Соберите первый!
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isModalOpen" class="modal-backdrop" @click.self="isModalOpen = false">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ isEditing ? '✏️ Редактирование состава' : '✨ Сборка нового комплекта' }}</h2>
          <button @click="isModalOpen = false" class="close-btn">&times;</button>
        </div>

        <form @submit.prevent="handleSave" class="modal-form">
          <div class="form-group">
            <label>Номер / Спецификация комплекта</label>
            <input v-model="form.number" type="text" placeholder="Например: KIT-MSK-102" required />
          </div>

          <div class="items-section">
            <div class="items-header">
              <h3>Состав деталей</h3>
              <button type="button" @click="addItemRow" class="btn btn-add-item">+ Добавить строку</button>
            </div>

            <div v-for="(item, index) in form.items" :key="index" class="item-row">
              
              <select v-model="item.part_id" class="select-item-id" required>
                <option value="" disabled>Выберите деталь из списка...</option>
                <option v-for="comp in componentsList" :key="comp.id" :value="comp.id">
                  {{ comp.name }} (ID: {{ comp.id }})
                </option>
              </select>

              <input 
                v-model="item.quantity" 
                type="number" 
                min="1" 
                placeholder="Кол-во" 
                required 
                class="input-item-qty"
              />
              <button type="button" @click="removeItemRow(index)" class="btn-remove-item" title="Удалить деталь">❌</button>
            </div>
          </div>

          <div class="modal-actions">
            <button type="button" @click="isModalOpen = false" class="btn btn-cancel">Отмена</button>
            <button type="submit" class="btn btn-save">Сохранить комплект</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
