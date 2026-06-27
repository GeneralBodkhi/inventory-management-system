import apiClient from './client';

export const authApi = {

  /*
  |--------------------------------------------------------------------------
  | Login
  |--------------------------------------------------------------------------
  */

  async login(credentials) {

    const { data } = await apiClient.post(
      '/login',
      credentials
    );

    return data;
  },

  /*
  |--------------------------------------------------------------------------
  | Current User
  |--------------------------------------------------------------------------
  */

  async getMe() {

    const savedUser = localStorage.getItem('user_session');

    if (savedUser) {
      return JSON.parse(savedUser);
    }

    return Promise.reject({
      response: {
        status: 401
      }
    });
  },

  /*
  |--------------------------------------------------------------------------
  | Logout
  |--------------------------------------------------------------------------
  */

  async logout() {

    await apiClient.post('/logout');
  }
};