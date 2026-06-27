import apiClient from './client';

export const kitsApi = {
  async getAll() {
    const { data } = await apiClient.get('/kits');
    return data;
  },

  async getById(id) {
    const { data } = await apiClient.get(`/kits/${id}`);
    return data;
  },

  async create(kitData) {
    const { data } = await apiClient.post('/kits', kitData);
    return data;
  },

  async update(id, kitData) {
    const { data } = await apiClient.put(`/kits/${id}`, kitData);
    return data;
  },

  async delete(id) {
    const { data } = await apiClient.delete(`/kits/${id}`);
    return data;
  }
};