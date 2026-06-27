import apiClient from './client';

export const warehouseKitsApi = {
  async getAll() {
    const { data } = await apiClient.get('/warehouse-kits');
    return data;
  },

  async create(payload) {
    const { data } = await apiClient.post('/warehouse-kits', payload);
    return data;
  },

  async update(id, payload) {
    const { data } = await apiClient.put(`/warehouse-kits/${id}`, payload);
    return data;
  },

  async delete(id) {
    const { data } = await apiClient.delete(`/warehouse-kits/${id}`);
    return data;
  }
};