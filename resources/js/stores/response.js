import { defineStore } from 'pinia';
import api from '../api/axios';

export const useResponseStore = defineStore('response', {
    state: () => ({
        responses: [],
        currentResponse: null,
        loading: false,
        pagination: null,
    }),
    actions: {
        async fetchMyResponses(params = {}) {
            this.loading = true;
            try {
                const { data } = await api.get('/responses', { params });
                if (data.data) {
                    this.responses = data.data;
                    this.pagination = {
                        currentPage: data.current_page,
                        lastPage: data.last_page,
                        total: data.total,
                        perPage: data.per_page,
                        from: data.from,
                        to: data.to,
                    };
                } else {
                    this.responses = data.responses || data;
                }
            } finally {
                this.loading = false;
            }
        },
        async fetchResponse(id) {
            this.loading = true;
            try {
                const { data } = await api.get(`/responses/${id}`);
                this.currentResponse = data.response;
                return data.response;
            } finally {
                this.loading = false;
            }
        },
        async fetchSurveyerResponses(params = {}) {
            this.loading = true;
            try {
                const { data } = await api.get('/surveyer/responses', { params });
                if (data.data) {
                    this.responses = data.data;
                    this.pagination = {
                        currentPage: data.current_page,
                        lastPage: data.last_page,
                        total: data.total,
                        perPage: data.per_page,
                        from: data.from,
                        to: data.to,
                    };
                } else {
                    this.responses = data.responses || data;
                }
            } finally {
                this.loading = false;
            }
        },
        async fetchSurveyerResponse(id) {
            this.loading = true;
            try {
                const { data } = await api.get(`/surveyer/responses/${id}`);
                this.currentResponse = data.response;
                return data.response;
            } finally {
                this.loading = false;
            }
        },
        async addFeedback(id, feedback) {
            const { data } = await api.post(`/surveyer/responses/${id}/feedback`, { feedback });
            return data;
        },
        async bulkReview(ids) {
            const { data } = await api.post('/surveyer/responses/bulk-review', { ids });
            return data;
        },
    },
});
