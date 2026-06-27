import apiClient from './client';

export const kitsItemApi = {
  async getAll() {
    const { data } = await apiClient.get('/kit-item');
    return data;
  },

  async getById(id) {
    const { data } = await apiClient.get(`/kit-item/${id}`);
    return data;
  },

  async create(itemData) {
    const { data } = await apiClient.post('/kit-item', itemData);
    return data;
  },

  async update(id, itemData) {
    const { data } = await apiClient.put(`/kit-item/${id}`, itemData);
    return data;
  },

  async delete(id) {
    const { data } = await apiClient.delete(`/kit-item/${id}`);
    return data;
  }
};