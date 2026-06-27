import symApiClient from './sym-client';

export const studentsApi = {
  async getAll(branchId = null) {
    const params = branchId ? { branch_id: branchId } : {};
    const { data } = await symApiClient.get('/students', { params });
    return data;
  },

  async getById(id) {
    const { data } = await symApiClient.get(`/students/${id}`);
    return data;
  },

  async create(studentData) {
    const { data } = await symApiClient.post('/students', studentData);
    return data;
  },

  async update(id, studentData) {
    const { data } = await symApiClient.put(`/students/${id}`, studentData);
    return data;
  },

  async delete(id) {
    const { data } = await symApiClient.delete(`/students/${id}`);
    return data;
  },

  /*
  |--------------------------------------------------------------------------
  | Работа с файлами
  |--------------------------------------------------------------------------
  */

  async uploadFile(studentId, file, type) {
    const formData = new FormData();
    formData.append('file', file);
    formData.append('type', type);

    const { data } = await symApiClient.post(`/students/${studentId}/files`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    });
    return data;
  },

  async deleteFile(fileId) {
    const { data } = await symApiClient.delete(`/files/${fileId}`);
    return data;
  }
};