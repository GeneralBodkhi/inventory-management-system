import apiClient from './client';

export const warehouseApi = {
  async getAll() {
    const { data } = await apiClient.get('/warehouse-parts');
    return data;
  },

  async getById(id) {
    const { data } = await apiClient.get(`/warehouse-parts/${id}`);
    return data;
  },

  async create(warehouseData) {
    const { data } = await apiClient.post('/warehouse-parts', warehouseData);
    return data;
  },

  async update(id, warehouseData) {
    const { data } = await apiClient.put(`/warehouse-parts/${id}`, warehouseData);
    return data;
  },

  async delete(id) {
    const { data } = await apiClient.delete(`/warehouse-parts/${id}`);
    return data;
  }
};