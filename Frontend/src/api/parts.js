import apiClient from './client';

export const partsApi = {
  /*
  |--------------------------------------------------------------------------
  | Типы деталей (Part Types)
  |--------------------------------------------------------------------------
  */
  
  async getAllTypes() {
    const { data } = await apiClient.get('/part-types');
    return data;
  },

  async getTypeById(id) {
    const { data } = await apiClient.get(`/part-types/${id}`);
    return data;
  },

  async createType(typeData) {
    const { data } = await apiClient.post('/part-types', typeData);
    return data;
  },

  async updateType(id, typeData) {
    const { data } = await apiClient.put(`/part-types/${id}`, typeData);
    return data;
  },

  async deleteType(id) {
    const { data } = await apiClient.delete(`/part-types/${id}`);
    return data;
  }
};