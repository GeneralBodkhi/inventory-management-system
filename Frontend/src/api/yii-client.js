import axios from 'axios';

const yiiClient = axios.create({
    baseURL: 'http://localhost:8080',
});

yiiClient.interceptors.request.use(config => {
    const token = localStorage.getItem('auth_token'); 
    
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

export default yiiClient;