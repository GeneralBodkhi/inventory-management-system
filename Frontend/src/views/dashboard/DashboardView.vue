<script setup>
import { ref, onMounted, computed } from 'vue';
import yiiClient from '@/api/yii-client';

const posts = ref([]);
const users = ref([]);
const branches = ref([]);

const isModalOpen = ref(false);
const isEditing = ref(false);

const form = ref({ 
  id: null,
  title: '', 
  content: '', 
  visibility_type: 'all', 
  branch_id: '', 
  target_admin_id: '' 
});

const user = JSON.parse(localStorage.getItem('user_session') || '{}');
const isSuperAdmin = computed(() => user.role === 'superadmin');

const fetchPosts = async () => { try { const { data } = await yiiClient.get('/dashboard'); posts.value = data; } catch(e) {} };
const fetchUsers = async () => { try { const { data } = await yiiClient.get('/users'); users.value = data; } catch(e) {} };
const fetchBranches = async () => { try { const { data } = await yiiClient.get('/branches'); branches.value = data; } catch(e) {} };

const openCreateModal = () => {
  isEditing.value = false;
  form.value = { title: '', content: '', visibility_type: 'all', branch_id: '', target_admin_id: '' };
  isModalOpen.value = true;
};

const openEditModal = (post) => {
  isEditing.value = true;
  form.value = { ...post };
  isModalOpen.value = true;
};

const handleSave = async () => {
  if (form.value.visibility_type === 'branch' && !form.value.branch_id) return alert("Выберите филиал");
  if (form.value.visibility_type === 'admin' && !form.value.target_admin_id) return alert("Выберите администратора");

  if (isEditing.value) {
    await yiiClient.put(`/dashboard/${form.value.id}`, form.value);
  } else {
    await yiiClient.post('/dashboard', form.value);
  }
  
  isModalOpen.value = false;
  fetchPosts();
};

const deletePost = async (id) => { 
  if(confirm('Удалить пост?')) { 
    await yiiClient.delete(`/dashboard/${id}`); 
    fetchPosts(); 
  } 
};

const getVisibilityLabel = (post) => {
  if (post.visibility_type === 'all') return 'Общий';
  if (post.visibility_type === 'branch') {
    const branch = branches.value.find(b => b.id === Number(post.branch_id));
    return branch ? `Филиал: ${branch.city}, ${branch.address}` : 'Филиал не найден';
  }
  if (post.visibility_type === 'admin') {
    const admin = users.value.find(u => u.id === Number(post.target_admin_id));
    return admin ? `Сотруднику: ${admin.name}` : 'Сотрудник не найден';
  }
  return post.visibility_type;
};

onMounted(() => { fetchPosts(); fetchUsers(); fetchBranches(); });
</script>

<template>
  <div class="app-card-container">
    <div class="page-header">
      <div>
        <h1>📢 Управление постами</h1>
        <p class="subtitle">Информационная панель для филиалов и сотрудников</p>
      </div>
      <button v-if="isSuperAdmin" @click="openCreateModal" class="btn btn-primary">+ Добавить пост</button>
    </div>

    <div class="table-responsive">
      <table class="app-table">
        <thead>
          <tr>
            <th>Оповещение</th>
            <th>Кому</th>
            <th v-if="isSuperAdmin" style="width: 220px;">Действия</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="post in posts" :key="post.id">
            <td>
              <strong>{{ post.title }}</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 4px 0 0;">{{ post.content }}</p>
            </td>
            <td><span class="badge">{{ getVisibilityLabel(post) }}</span></td>
            <td v-if="isSuperAdmin" class="actions-td">
              <div class="actions-wrapper">
                <button @click="openEditModal(post)" class="btn btn-edit">✏️ Редактировать</button>
                <button @click="deletePost(post.id)" class="btn btn-delete">🗑️ Удалить</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isModalOpen" class="modal-backdrop" @click.self="isModalOpen = false">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ isEditing ? '✏️ Редактировать пост' : '✨ Новый пост' }}</h2>
          <button @click="isModalOpen = false" class="close-btn">&times;</button>
        </div>

        <form @submit.prevent="handleSave" class="modal-form">
          <div class="form-group">
            <label>Заголовок</label>
            <input v-model="form.title" type="text" placeholder="Заголовок поста" required />
          </div>

          <div class="form-group">
            <label>Текст поста</label>
            <textarea v-model="form.content" rows="4" placeholder="Введите содержание..." required></textarea>
          </div>

          <div class="form-group">
            <label>Тип доступа</label>
            <select v-model="form.visibility_type">
              <option value="all">Для всех</option>
              <option value="branch">Для филиала</option>
              <option value="admin">Сотруднику</option>
            </select>
          </div>

          <div v-if="form.visibility_type === 'branch'" class="form-group">
            <label>Выберите филиал</label>
            <select v-model="form.branch_id" required>
              <option v-for="b in branches" :key="b.id" :value="b.id">{{ b.city }}, {{ b.address }}</option>
            </select>
          </div>

          <div v-if="form.visibility_type === 'admin'" class="form-group">
            <label>Выберите админа</label>
            <select v-model="form.target_admin_id" required>
              <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
            </select>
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

<style scoped>
.modal-backdrop { position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; }
.modal-content { background: white; padding: 20px; border-radius: 8px; width: 400px; }
.form-group { margin-bottom: 15px; display: flex; flex-direction: column; }
.modal-actions { display: flex; gap: 10px; justify-content: flex-end; }
</style>