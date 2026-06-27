<script setup>
import { ref, reactive, onMounted } from 'vue';
import { partsApi } from '@/api/parts';

const partTypes = ref([]);
const isLoading = ref(false);
const isModalOpen = ref(false);
const isEditing = ref(false);
const currentTypeId = ref(null);

const form = reactive({
  name: '',
  comment: ''
});

const fetchTypes = async () => {
  isLoading.value = true;
  try {
    const response = await partsApi.getAllTypes();
    partTypes.value = Array.isArray(response) ? response : (response.data || []);
  } catch (error) {
    console.error('Ошибка при загрузке типов деталей:', error);
    alert('Не удалось загрузить типы деталей');
  } finally {
    isLoading.value = false;
  }
};

const openCreateModal = () => {
  isEditing.value = false;
  currentTypeId.value = null;
  form.name = '';
  form.comment = '';
  isModalOpen.value = true;
};

const openEditModal = (type) => {
  isEditing.value = true;
  currentTypeId.value = type.id;
  form.name = type.name;
  form.comment = type.comment || '';
  isModalOpen.value = true;
};

const handleSave = async () => {
  if (!form.name.trim()) {
    alert('Наименование типа детали обязательно для заполнения');
    return;
  }

  try {
    const payload = {
      name: form.name.trim(),
      comment: form.comment.trim()
    };

    if (isEditing.value) {
      await partsApi.updateType(currentTypeId.value, payload);
    } else {
      await partsApi.createType(payload);
    }

    isModalOpen.value = false;
    await fetchTypes();
  } catch (error) {
    console.error('Ошибка сохранения типа детали:', error);
    alert(error.response?.data?.message || 'Произошла ошибка при сохранении');
  }
};

const handleDelete = async (id) => {
  if (confirm('Вы уверены, что хотите удалить этот тип? Если к нему привязаны реальные детали, сервер вернет ошибку.')) {
    try {
      await partsApi.deleteType(id);
      await fetchTypes();
    } catch (error) {
      console.error('Ошибка удаления:', error);
      alert(error.response?.data?.message || 'Не удалось удалить тип детали. Возможно, он используется в системе.');
    }
  }
};

onMounted(() => {
  fetchTypes();
});
</script>

<template>
  <div class="app-card-container">
    <div class="page-header">
      <div>
        <h1>📂 Детали</h1>
        <p class="subtitle">Глобальный справочник номенклатуры комплектующих</p>
      </div>
      <button @click="openCreateModal" class="btn btn-primary">+ Добавить деталь</button>
    </div>

    <div v-if="isLoading" class="loading-state">Синхронизация справочника...</div>

    <div v-else class="table-responsive">
      <table class="app-table">
        <thead>
          <tr>
            <th style="width: 80px;">ID</th>
            <th style="width: 250px;">Наименование категории</th>
            <th>Описание / Примечание</th>
            <th style="width: 220px;">Действия</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="type in partTypes" :key="type.id">
            <td><code>#{{ type.id }}</code></td>
            <td><strong class="type-name">{{ type.name }}</strong></td>
            <td class="comment-cell">{{ type.comment || '—' }}</td>
            <td class="actions-td">
              <div class="actions-wrapper">
                <button @click="openEditModal(type)" class="btn btn-edit">✏️ Изменить</button>
                <button @click="handleDelete(type.id)" class="btn btn-delete">🗑️ Удалить</button>
              </div>
            </td>
          </tr>
          <tr v-if="partTypes.length === 0">
            <td colspan="4" style="text-align: center; color: #64748b; padding: 30px;">
              Категории деталей еще не созданы.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isModalOpen" class="modal-backdrop">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ isEditing ? '✏️ Изменение категории' : '✨ Новая категория деталей' }}</h2>
          <button @click="isModalOpen = false" class="close-btn">&times;</button>
        </div>

        <form @submit.prevent="handleSave" class="modal-form">
          <div class="form-group">
            <label for="name">Название типа / Категории</label>
            <input 
              id="name" 
              v-model="form.name" 
              type="text" 
              placeholder="Например: Процессоры, Датчики давления..." 
              required 
            />
          </div>

          <div class="form-group">
            <label for="comment">Внутренний комментарий (необязательно)</label>
            <textarea 
              id="comment" 
              v-model="form.comment" 
              rows="4" 
              placeholder="Опишите назначение данной категории или особенности учета..."
            ></textarea>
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
