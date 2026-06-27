import apiClient from './client';

export const projectsApi = {
  async getAll() {
    const { data } = await apiClient.get('/projects');
    return data;
  },

  async getById(id) {
    const { data } = await apiClient.get(`/projects/${id}`);
    return data;
  },


  async create(projectData) {
    const { data } = await apiClient.post('/projects', projectData);
    return data;
  },

  async update(id, projectData) {
    const { data } = await apiClient.put(`/projects/${id}`, projectData);
    return data;
  },

  async delete(id) {
    const { data } = await apiClient.delete(`/projects/${id}`);
    return data;
  }
};