<script setup>
import { ref, reactive, onMounted } from 'vue';
import { kitsItemApi } from '@/api/kitsItem';

const kitItems = ref([]);
const isLoading = ref(false);
const isModalOpen = ref(false);
const isEditing = ref(false);
const currentItemId = ref(null);

const form = reactive({
  name: '',
  comment: ''
});

const fetchKitItems = async () => {
  isLoading.value = true;
  try {
    const response = await kitsItemApi.getAll();
    kitItems.value = Array.isArray(response) ? response : (response.data || []);
  } catch (error) {
    console.error('Ошибка загрузки элементов комплектов:', error);
    alert('Не удалось загрузить справочник компонентов.');
  } finally {
    isLoading.value = false;
  }
};

const openCreateModal = () => {
  isEditing.value = false;
  currentItemId.value = null;
  form.name = '';
  form.comment = '';
  isModalOpen.value = true;
};

const openEditModal = (item) => {
  isEditing.value = true;
  currentItemId.value = item.id;
  form.name = item.name;
  form.comment = item.comment || '';
  isModalOpen.value = true;
};

const handleSave = async () => {
  if (!form.name.trim()) {
    alert('Наименование элемента обязательно для заполнения');
    return;
  }

  try {
    const payload = {
      name: form.name.trim(),
      comment: form.comment.trim()
    };

    if (isEditing.value) {
      await kitsItemApi.update(currentItemId.value, payload);
    } else {
      await kitsItemApi.create(payload);
    }

    isModalOpen.value = false;
    await fetchKitItems();
  } catch (error) {
    console.error('Ошибка при сохранении элемента:', error);
    alert(error.response?.data?.message || 'Произошла ошибка при сохранении');
  }
};

const handleDelete = async (id) => {
  if (confirm('Вы уверены, что хотите удалить этот компонент? Если он уже задействован в сборках, бэкенд отклонит запрос.')) {
    try {
      await kitsItemApi.delete(id);
      await fetchKitItems();
    } catch (error) {
      console.error('Ошибка удаления элемента:', error);
      alert(error.response?.data?.message || 'Не удалось удалить элемент. Возможно, он привязан к существующим комплектам.');
    }
  }
};

onMounted(() => {
  fetchKitItems();
});
</script>

<template>
  <div class="app-card-container">
    <div class="page-header">
      <div>
        <h1>🧩 Компоненты наборов</h1>
        <p class="subtitle">Управление справочником деталей, используемых при комплектации</p>
      </div>
      <button @click="openCreateModal" class="btn btn-primary">+ Добавить деталь</button>
    </div>

    <div v-if="isLoading" class="loading-state">Синхронизация с базой данных...</div>

    <div v-else class="table-responsive">
      <table class="app-table">
        <thead>
          <tr>
            <th style="width: 80px;">ID</th>
            <th style="width: 280px;">Наименование компонента</th>
            <th>Техническое описание / Примечание</th>
            <th style="width: 220px;">Действия</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in kitItems" :key="item.id">
            <td><code>#{{ item.id }}</code></td>
            <td><strong class="item-name">{{ item.name }}</strong></td>
            <td class="comment-cell">{{ item.comment || '—' }}</td>
            <td class="actions-td">
              <div class="actions-wrapper">
                <button @click="openEditModal(item)" class="btn btn-edit">✏️ Изменить</button>
                <button @click="handleDelete(item.id)" class="btn btn-delete">🗑️ Удалить</button>
              </div>
            </td>
          </tr>
          <tr v-if="kitItems.length === 0">
            <td colspan="4" style="text-align: center; color: #64748b; padding: 40px;">
              В справочнике пока нет компонентов. Нажмите «Добавить компонент», чтобы создать первый.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isModalOpen" class="modal-backdrop" @click.self="isModalOpen = false">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ isEditing ? '✏️ Редактировать компонент' : '✨ Новый компонент' }}</h2>
          <button @click="isModalOpen = false" class="close-btn">&times;</button>
        </div>

        <form @submit.prevent="handleSave" class="modal-form">
          <div class="form-group">
            <label for="name">Название компонента</label>
            <input 
              id="name" 
              v-model="form.name" 
              type="text" 
              placeholder="Например: Кабель micro-USB, Корпус пластиковый тип А..." 
              required 
            />
          </div>

          <div class="form-group">
            <label for="comment">Описание / Комментарий (необязательно)</label>
            <textarea 
              id="comment" 
              v-model="form.comment" 
              rows="4" 
              placeholder="Укажите характеристики, артикул, цвет или примечания для сборщика..."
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
