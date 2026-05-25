import { defineStore } from 'pinia';
import api, { csrf } from '../api/axios';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        loading: false,
    }),
    getters: {
        isAuthenticated: (state) => !!state.user,
        isSurveyer: (state) => state.user?.role === 'surveyer' || state.user?.role === 'admin',
        isUser: (state) => state.user?.role === 'user',
        isAdmin: (state) => state.user?.role === 'admin',
    },
    actions: {
        async fetchUser() {
            try {
                const { data } = await api.get('/user');
                this.user = data.user;
                return data.user;
            } catch {
                this.user = null;
                return null;
            }
        },
        async login(credentials) {
            await csrf();
            const { data } = await api.post('/login', credentials);
            this.user = data.user;
            return data;
        },
        async register(formData) {
            await csrf();
            const { data } = await api.post('/register', formData);
            this.user = data.user;
            return data;
        },
        async logout() {
            await api.post('/logout');
            this.user = null;
        },
        async updateProfile(formData) {
            const { data } = await api.put('/profile', formData);
            this.user = data.user;
            return data;
        },
        async updatePassword(formData) {
            const { data } = await api.put('/profile/password', formData);
            return data;
        },
        async deleteAccount(formData) {
            await api.delete('/profile', { data: formData });
            this.user = null;
        },
        async verifyTwoFactor(code) {
            await csrf();
            const { data } = await api.post('/login/2fa', { code });
            this.user = data.user;
            return data;
        },
        async enableTwoFactor(password) {
            const { data } = await api.post('/profile/2fa/enable', { password });
            this.user = data.user;
            return data;
        },
        async disableTwoFactor(password) {
            const { data } = await api.post('/profile/2fa/disable', { password });
            this.user = data.user;
            return data;
        },
    },
});
