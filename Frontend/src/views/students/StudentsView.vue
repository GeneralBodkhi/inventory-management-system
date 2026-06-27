<script setup>
import { ref, reactive, onMounted, computed } from 'vue';
import { studentsApi } from '@/api/students';
import { branchesApi } from '@/api/branches';
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore();

const students = ref([]);
const branches = ref([]);
const isLoading = ref(false);
const isModalOpen = ref(false);
const isEditing = ref(false);
const currentStudentId = ref(null);

const fileInput = ref(null);
const fileType = ref('OC');
const isUploading = ref(false);

const validationErrors = ref({});

const form = reactive({
  name: '',
  level: ''
});

const isActionsAllowed = computed(() => {
  return authStore.user?.role === 'admin';
});

const fetchData = async () => {
  isLoading.value = true;
  validationErrors.value = {};
  try {
    const branchId = authStore.currentBranchId;

    const [studentsResponse, branchesResponse] = await Promise.all([
      studentsApi.getAll(branchId),
      branchesApi.getAll()
    ]);

    students.value = Array.isArray(studentsResponse) ? studentsResponse : [];

    if (branchesResponse && branchesResponse.data) {
      branches.value = Array.isArray(branchesResponse.data) ? branchesResponse.data : (branchesResponse.data.data || []);
    } else if (Array.isArray(branchesResponse)) {
      branches.value = branchesResponse;
    } else {
      branches.value = [];
    }

  } catch (error) {
    console.error('Ошибка загрузки данных:', error);
    alert('Не удалось загрузить данные студентов или филиалов');
  } finally {
    isLoading.value = false;
  }
};

const getBranchDisplay = (branchId) => {
  if (!branchId) return '🌍 Глобальный доступ / Нет привязки';

  if (Array.isArray(branches.value) && branches.value.length > 0) {
    const found = branches.value.find(b => b.id === Number(branchId));
    if (found) return `📍 ${found.city} (${found.address})`;
  }

  return `📍 Филиал №${branchId}`;
};

const openCreateModal = () => {
  if (!isActionsAllowed.value) return;
  isEditing.value = false;
  currentStudentId.value = null;
  validationErrors.value = {};
  form.name = '';
  form.level = '';
  isModalOpen.value = true;
};

const openEditModal = async (student) => {
  isEditing.value = true;
  currentStudentId.value = student.id;
  validationErrors.value = {};
  form.name = student.name;
  form.level = student.level || '';
  isModalOpen.value = true;
  
  await refreshCurrentStudent();
};

const refreshCurrentStudent = async () => {
  try {
    const freshData = await studentsApi.getById(currentStudentId.value);
    const index = students.value.findIndex(s => s.id === currentStudentId.value);
    if (index !== -1) {
      students.value[index] = freshData;
    }
  } catch (error) {
    console.error('Не удалось обновить данные студента:', error);
  }
};

const getCurrentStudentFiles = () => {
  const current = students.value.find(s => s.id === currentStudentId.value);
  return current?.files || [];
};

const handleSave = async () => {
  if (!isActionsAllowed.value) return;

  if (!form.name.trim() || !form.level.trim()) {
    alert('Пожалуйста, заполните имя и уровень студента');
    return;
  }

  validationErrors.value = {};

  try {
    const payload = {
      name: form.name.trim(),
      level: form.level.trim(),
      branch_id: authStore.currentBranchId ? Number(authStore.currentBranchId) : null
    };

    if (isEditing.value) {
      await studentsApi.update(currentStudentId.value, payload);
    } else {
      await studentsApi.create(payload);
    }

    isModalOpen.value = false;
    await fetchData();
  } catch (error) {
    console.error('Ошибка сохранения:', error);
    if (error.response?.status === 422 && error.response?.data?.errors) {
      validationErrors.value = error.response.data.errors;
    } else {
      alert(error.response?.data?.message || 'Произошла ошибка при сохранении');
    }
  }
};

const handleDelete = async (id) => {
  if (!isActionsAllowed.value) return;
  if (confirm('Вы уверены? При удалении студента все его файлы удалятся автоматически с диска!')) {
    try {
      await studentsApi.delete(id);
      await fetchData();
    } catch (error) {
      console.error('Ошибка удаления студента:', error);
      alert('Не удалось удалить студента');
    }
  }
};

const handleFileUpload = async () => {
  if (!isActionsAllowed.value) return;
  const file = fileInput.value?.files[0];
  if (!file) {
    alert('Выберите файл для загрузки');
    return;
  }

  isUploading.value = true;
  try {
    await studentsApi.uploadFile(currentStudentId.value, file, fileType.value);
    if (fileInput.value) fileInput.value.value = ''; 
    await refreshCurrentStudent();
  } catch (error) {
    console.error('Ошибка загрузки файла:', error);
    if (error.response?.status === 422 && error.response?.data?.errors) {
      alert(`Ошибка: ${error.response.data.errors.file}`);
    } else {
      alert('Не удалось загрузить файл (макс. 10MB, проверьте расширение)');
    }
  } finally {
    isUploading.value = false;
  }
};

const handleFileDelete = async (fileId) => {
  if (!isActionsAllowed.value) return;
  if (confirm('Удалить этот файл физически с сервера?')) {
    try {
      await studentsApi.deleteFile(fileId);
      await refreshCurrentStudent();
    } catch (error) {
      console.error('Ошибка удаления файла:', error);
      alert('Не удалось удалить файл');
    }
  }
};

onMounted(() => {
  fetchData();
});
</script>

<template>
  <div class="app-card-container">
    <div class="page-header">
      <h1>🎓 Управление студентами</h1>
      <button v-if="isActionsAllowed" @click="openCreateModal" class="btn btn-primary">+ Добавить студента</button>
    </div>

    <div v-if="isLoading" class="loading-state">Загрузка данных...</div>

    <div v-else class="table-responsive">
      <table class="app-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Закрепленный филиал</th>
            <th>ФИО Студента</th>
            <th>Уровень</th>
            <th>Файлы</th>
            <th>Действия</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="student in students" :key="student.id">
            <td><code>#{{ student.id }}</code></td>
            <td>
              <span class="branch-text">{{ getBranchDisplay(student.branch_id) }}</span>
            </td>
            <td><strong>{{ student.name }}</strong></td>
            <td><span class="badge custom-level">{{ student.level }}</span></td>
            <td>
              <span v-if="student.files?.length" class="files-count">
                📎 Документов: {{ student.files.length }}
              </span>
              <span v-else style="color: #94a3b8; font-style: italic;">нет файлов</span>
            </td>
            <td class="actions-td">
              <button @click="openEditModal(student)" class="btn btn-edit">
                {{ isActionsAllowed ? '✏️ Изменить / Файлы' : '👁️ Просмотр / Файлы' }}
              </button>
              <button @click="handleDelete(student.id)" class="btn btn-delete">🗑️ Удалить</button>
            </td>
          </tr>
          <tr v-if="students.length === 0">
            <td colspan="6" style="text-align: center; color: #64748b; padding: 20px;">
              Студенты не найдены.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isModalOpen" class="modal-backdrop">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ isEditing ? (isActionsAllowed ? '✏️ Карточка студента' : '👁️ Просмотр карточки') : '✨ Новый студент' }}</h2>
          <button @click="isModalOpen = false" class="close-btn">&times;</button>
        </div>

        <form @submit.prevent="handleSave" class="modal-form">
          <div class="form-group">
            <label for="student-name">ФИО Студента</label>
            <input 
              id="student-name" 
              v-model="form.name" 
              type="text" 
              placeholder="Например: Александр Яковлев" 
              required 
              :disabled="!isActionsAllowed"
            />
            <span v-if="validationErrors.name" class="error-text">{{ validationErrors.name }}</span>
          </div>

          <div class="form-group">
            <label for="student-level">Уровень подготовки</label>
            <input 
              id="student-level" 
              v-model="form.level" 
              type="text" 
              placeholder="Например: Робототехника - 1 уровень, Junior" 
              required 
              :disabled="!isActionsAllowed"
            />
            <span v-if="validationErrors.level" class="error-text">{{ validationErrors.level }}</span>
          </div>

          <div class="form-group info-group">
            <label>Целевой филиал сохранения:</label>
            <input 
              type="text" 
              :value="getBranchDisplay(authStore.currentBranchId)" 
              disabled 
              style="background: #f1f5f9; color: #64748b; font-weight: 500;" 
            />
          </div>

          <div class="modal-actions">
            <button type="button" @click="isModalOpen = false" class="btn btn-cancel">
              {{ isActionsAllowed ? 'Отмена' : 'Закрыть' }}
            </button>
            <button v-if="isActionsAllowed" type="submit" class="btn btn-primary">Сохранить</button>
          </div>
        </form>

        <div v-if="isEditing" class="file-management-section">
          <h3>📁 Документы и файлы студента</h3>
          
          <ul class="files-list">
            <li v-for="file in getCurrentStudentFiles()" :key="file.id">
              <span class="file-info">
                <span class="file-type-badge">{{ file.type }}</span>
                <a :href="'http://127.0.0.1:8001' + file.path" target="_blank" class="file-link">Открыть документ #{{ file.id }}</a>
              </span>
              <button v-if="isActionsAllowed" type="button" @click="handleFileDelete(file.id)" class="btn-delete-file">❌</button>
            </li>
            <li v-if="getCurrentStudentFiles().length === 0" class="no-files-text">
              Файлы еще не загружались
            </li>
          </ul>

          <div v-if="isActionsAllowed" class="upload-zone">
            <h4>Загрузить новый документ:</h4>
            <div class="upload-controls">
              <select v-model="fileType" class="file-type-select">
                <option value="OC">ОС</option>
                <option value="Трек">Трек</option>
              </select>
              <input type="file" ref="fileInput" class="file-input-field" />
              <button 
                type="button" 
                @click="handleFileUpload" 
                :disabled="isUploading" 
                class="btn btn-primary"
              >
                {{ isUploading ? 'Загрузка...' : '📎 Отправить' }}
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<style scoped>
.error-text {
  color: #ef4444;
  font-size: 0.85rem;
  margin-top: 4px;
  display: block;
}
.branch-text {
  font-weight: 500;
}
.custom-level {
  background-color: #f1f5f9;
  color: #334155;
  border: 1px solid #cbd5e1;
  padding: 4px 8px;
  border-radius: 4px;
  font-weight: 500;
}
.info-group {
  margin-top: 12px;
}
.file-management-section {
  margin-top: 24px;
  padding-top: 20px;
  border-top: 2px dashed #e2e8f0;
}
.files-list {
  list-style: none;
  padding: 0;
  margin: 12px 0;
}
.files-list li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #f8fafc;
  padding: 8px 12px;
  border-radius: 6px;
  margin-bottom: 6px;
  border: 1px solid #e2e8f0;
}
.file-type-badge {
  background: #cbd5e1;
  color: #334155;
  padding: 2px 6px;
  border-radius: 4px;
  font-size: 0.75rem;
  font-weight: bold;
  margin-right: 8px;
}
.file-link {
  color: #2563eb;
  text-decoration: underline;
}
.btn-delete-file {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 1rem;
}
.upload-zone {
  background: #f1f5f9;
  padding: 12px;
  border-radius: 8px;
  margin-top: 12px;
}
.upload-controls {
  display: flex;
  gap: 10px;
  margin-top: 8px;
  align-items: center;
}
.file-type-select {
  padding: 6px;
  border-radius: 4px;
  border: 1px solid #cbd5e1;
}
.file-input-field {
  font-size: 0.9rem;
}
.files-count {
  font-weight: 500;
  color: #047857;
}
.no-files-text {
  color: #94a3b8;
  font-style: italic;
  text-align: center;
  padding: 8px;
}
</style>