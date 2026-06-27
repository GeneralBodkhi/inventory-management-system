<script setup>
import { ref, reactive, onMounted } from 'vue';
import { projectsApi } from '@/api/projects';
import { branchesApi } from '@/api/branches';
import { partsApi } from '@/api/parts'; 
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore();

const projects = ref([]);
const branches = ref([]);
const partTypes = ref([]); 
const isLoading = ref(false);

const isModalOpen = ref(false);
const isEditing = ref(false);
const currentProjectId = ref(null);

const form = reactive({
  name: '',
  branch_id: '',
  difficulty_level: 'medium',
  parts: []
});

const fetchData = async () => {
  isLoading.value = true;
  try {
    const [projectsRes, branchesRes, partsRes] = await Promise.all([
      projectsApi.getAll(),
      branchesApi.getAll(),
      partsApi.getAllTypes() 
    ]);
    
    projects.value = projectsRes?.data?.data || projectsRes?.data || projectsRes || [];
    branches.value = branchesRes?.data?.data || branchesRes?.data || branchesRes || [];
    partTypes.value = partsRes?.data?.data || partsRes?.data || partsRes || [];
  } catch (error) {
    console.error('Ошибка загрузки данных проектов:', error);
    alert('Не удалось загрузить списки данных');
  } finally {
    isLoading.value = false;
  }
};

const openCreateModal = () => {
  const userBranchId = authStore.user?.branch?.id || authStore.user?.branch_id;

  isEditing.value = false;
  currentProjectId.value = null;
  form.name = '';
  form.branch_id = authStore.isSuperAdmin ? '' : (Number(userBranchId) || '');
  form.difficulty_level = 'medium';
  form.parts = [{ id: '', count: 1, is_available: true }]; 
  isModalOpen.value = true;
};

const openEditModal = (project) => {
  isEditing.value = true;
  currentProjectId.value = project.id;
  form.name = project.name;
  form.branch_id = project.branch_id || project.branch?.id;
  form.difficulty_level = project.difficulty_level || 'medium';
  
  form.parts = Array.isArray(project.parts)
    ? project.parts.map(pt => ({ 
        id: Number(pt.id),
        count: Number(pt.count ?? 1), 
        is_available: Boolean(pt.is_available)
      }))
    : [];
    
  isModalOpen.value = true;
};

const addPartRow = () => {
  form.parts.push({ id: '', count: 1, is_available: true });
};

const removePartRow = (index) => {
  form.parts.splice(index, 1);
};

const handleSave = async () => {
  if (!form.name.trim() || !form.branch_id) {
    alert('Заполните название проекта и выберите филиал');
    return;
  }

  const validParts = form.parts
    .filter(p => p.id !== '')
    .map(p => ({
      id: Number(p.id),                      
      part_type_id: Number(p.id),           
      count: Number(p.count),
      is_available: Boolean(p.is_available)
    }));

  try {
    const payload = {
      name: form.name.trim(),
      branch_id: Number(form.branch_id),
      difficulty_level: form.difficulty_level,
      parts: validParts
    };

    if (isEditing.value) {
      await projectsApi.update(currentProjectId.value, payload);
    } else {
      await projectsApi.create(payload);
    }

    isModalOpen.value = false;
    await fetchData();
  } catch (error) {
    console.error('Ошибка сохранения проекта:', error);
    if (error.response?.data?.errors) {
      alert(`Ошибка валидации бэкенда:\n${Object.values(error.response.data.errors).flat().join('\n')}`);
    } else {
      alert(error.response?.data?.message || 'Произошла ошибка при сохранении');
    }
  }
};

const handleDelete = async (id) => {
  if (confirm('Удалить проект? Все связи с деталями в project_parts будут стерты.')) {
    try {
      await projectsApi.delete(id);
      await fetchData();
    } catch (error) {
      alert('Не удалось удалить проект');
    }
  }
};

const getBranchCity = (id) => branches.value.find(b => b.id === id)?.city || `Филиал #${id}`;

onMounted(() => {
  fetchData();
});
</script>

<template>
  <div class="app-card-container">
    <div class="page-header">
      <div>
        <h1>🏗️ Производственные проекты</h1>
        <p class="subtitle">Спецификации и технологические карты проектов по филиалам</p>
      </div>
      <button @click="openCreateModal" class="btn btn-primary">+ Создать проект</button>
    </div>

    <div v-if="isLoading" class="loading-state">Загрузка текущих проектов...</div>

    <div v-else class="table-responsive">
      <table class="app-table">
        <thead>
          <tr>
            <th style="width: 80px;">ID</th>
            <th>Название проекта</th>
            <th>Ответственный филиал</th>
            <th style="width: 140px; text-align: center;">Сложность</th>
            <th style="width: 380px;">Необходимые детали (Состав)</th>
            <th style="width: 220px; text-align: center;">Действия</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="project in projects" :key="project.id">
            <td><code>#{{ project.id }}</code></td>
            <td><strong class="project-title">{{ project.name }}</strong></td>
            <td>📍 {{ getBranchCity(project.branch_id || project.branch?.id) }}</td>
            <td style="text-align: center;">
              <span class="diff-badge" :class="project.difficulty_level">
                {{ project.difficulty_level }}
              </span>
            </td>
            <td>
              <div v-if="project.parts && project.parts.length > 0" class="parts-list-tags">
                <span 
                  v-for="part in project.parts" 
                  :key="part.id" 
                  class="part-tag"
                  :class="{ 'not-ready': !part.is_available }"
                >
                  ⚙️ {{ part.name }} 
                  <b class="qty-badge">x{{ part.count ?? 1 }} шт.</b>
                </span>
              </div>
              <span v-else class="empty-parts">Спецификация не настроена</span>
            </td>
            <td class="actions-td">
              <div class="actions-wrapper">
                  <button @click="openEditModal(project)" class="btn btn-edit">✏️ Изменить</button>
                  <button @click="handleDelete(project.id)" class="btn btn-delete">🗑️ Удалить</button>
              </div>
            </td>
          </tr>
          <tr v-if="projects.length === 0">
            <td colspan="6" style="text-align: center; color: #64748b; padding: 40px;">
              Активных проектов не найдено. Нажмите «Создать проект».
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isModalOpen" class="modal-backdrop" @click.self="isModalOpen = false">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ isEditing ? '✏️ Редактировать проект' : '✨ Новый проект' }}</h2>
          <button @click="isModalOpen = false" class="close-btn">&times;</button>
        </div>

        <form @submit.prevent="handleSave" class="modal-form">
          <div class="form-group">
            <label for="name">Название проекта</label>
            <input id="name" v-model="form.name" type="text" placeholder="Например: Сборка ЧПУ станка v2" required />
          </div>

          <div class="form-group">
            <label for="branch">Закрепить за филиалом</label>
            <select id="branch" v-model="form.branch_id" :disabled="!authStore.isSuperAdmin" required>
              <option value="" disabled>Выберите локацию...</option>
              <option v-for="b in branches" :key="b.id" :value="b.id">
                {{ b.city }} ({{ b.address }})
              </option>
            </select>
          </div>

          <div class="form-group">
            <label for="difficulty">Уровень сложности</label>
            <select id="difficulty" v-model="form.difficulty_level">
              <option value="low">🟢 Низкий (Low)</option>
              <option value="medium">🟡 Средний (Medium)</option>
              <option value="high">🔴 Высокий (High)</option>
            </select>
          </div>

          <div class="parts-section">
            <div class="parts-section-header">
              <label>Спецификация необходимых деталей</label>
              <button type="button" @click="addPartRow" class="btn-add-row">+ Добавить деталь</button>
            </div>
            
            <div v-for="(part, index) in form.parts" :key="index" class="part-form-row">
              <select v-model="part.id" required class="select-part-type">
                <option value="" disabled>Выберите деталь...</option>
                <option v-for="type in partTypes" :key="type.id" :value="type.id">
                  {{ type.name }}
                </option>
              </select>

              <input 
                v-model="part.count" 
                type="number" 
                min="1" 
                placeholder="Кол-во" 
                required 
                class="input-part-qty"
              />

              <label class="checkbox-label" title="Деталь готова к выдаче">
                <input v-model="part.is_available" type="checkbox" />
                <span>Готово</span>
              </label>

              <button type="button" @click="removePartRow(index)" class="btn-remove-row" title="Убрать">❌</button>
            </div>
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
