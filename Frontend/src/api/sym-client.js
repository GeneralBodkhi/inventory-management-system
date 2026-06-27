import axios from 'axios';

const symApiClient = axios.create({
  baseURL: import.meta.env.VITE_SYM_API_URL || 'http://127.0.0.1:8001/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  timeout: 10000
});

symApiClient.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

symApiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    const status = error.response?.status;

    if (status === 401) {
      localStorage.removeItem('auth_token');
      if (window.location.pathname !== '/login') {
        window.location.href = '/login';
      }
    }

    if (status === 403) {
      alert('Ошибка доступа: у вас недостаточно прав в Symfony-сервисе');
    }

    return Promise.reject(error);
  }
);

export default symApiClient;