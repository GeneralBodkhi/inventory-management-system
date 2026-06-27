import apiClient from './client';

export const usersApi = {
  async getAll() {
    const { data } = await apiClient.get('/users');
    return data;
  },

  async getById(id) {
    const { data } = await apiClient.get(`/users/${id}`);
    return data;
  },

  async create(userData) {
    const { data } = await apiClient.post('/users', userData);
    return data;
  },

  async update(id, userData) {
    const { data } = await apiClient.put(`/users/${id}`, userData);
    return data;
  },

  async delete(id) {
    const { data } = await apiClient.delete(`/users/${id}`);
    return data;
  }
};