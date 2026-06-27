import apiClient from './client';

export const branchesApi = {
  async getAll() {
    const { data } = await apiClient.get('/branches');
    return data;
  },

  async getById(id) {
    const { data } = await apiClient.get(`/branches/${id}`);
    return data;
  },

  async create(branchData) {
    const { data } = await apiClient.post('/branches', branchData);
    return data;
  },

  async update(id, branchData) {
    const { data } = await apiClient.put(`/branches/${id}`, branchData);
    return data;
  },

  async delete(id) {
    const { data } = await apiClient.delete(`/branches/${id}`);
    return data;
  }
};