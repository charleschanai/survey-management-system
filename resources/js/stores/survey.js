import { defineStore } from 'pinia';
import api from '../api/axios';

function downloadBlob(blob, filename) {
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

export const useSurveyStore = defineStore('survey', {
    state: () => ({
        surveys: [],
        currentSurvey: null,
        loading: false,
    }),
    actions: {
        async fetchAvailable() {
            this.loading = true;
            try {
                const { data } = await api.get('/surveys/available');
                this.surveys = data.surveys;
            } finally {
                this.loading = false;
            }
        },
        async fetchMySurveys() {
            this.loading = true;
            try {
                const { data } = await api.get('/surveyer/surveys');
                this.surveys = data.surveys;
            } finally {
                this.loading = false;
            }
        },
        async fetchSurvey(id) {
            this.loading = true;
            try {
                const { data } = await api.get(`/surveys/${id}`);
                this.currentSurvey = data.survey;
                return data.survey;
            } finally {
                this.loading = false;
            }
        },
        async createSurvey(formData) {
            const { data } = await api.post('/surveyer/surveys', formData);
            return data;
        },
        async updateSurvey(id, formData) {
            const { data } = await api.put(`/surveyer/surveys/${id}`, formData);
            return data;
        },
        async deleteSurvey(id) {
            const { data } = await api.delete(`/surveyer/surveys/${id}`);
            return data;
        },
        async publishSurvey(id) {
            const { data } = await api.post(`/surveyer/surveys/${id}/publish`);
            return data;
        },
        async closeSurvey(id) {
            const { data } = await api.post(`/surveyer/surveys/${id}/close`);
            return data;
        },
        async reopenSurvey(id) {
            const { data } = await api.post(`/surveyer/surveys/${id}/reopen`);
            return data;
        },
        async duplicateSurvey(id) {
            const { data } = await api.post(`/surveyer/surveys/${id}/duplicate`);
            return data;
        },
        async updateQuestions(id, questions) {
            const { data } = await api.put(`/surveyer/surveys/${id}/questions`, { questions });
            return data;
        },
        async exportCsv(id) {
            const { data } = await api.get(`/surveyer/surveys/${id}/export-csv`, { responseType: 'blob' });
            return data;
        },
        async bulkDeleteSurveys(ids) {
            const { data } = await api.post('/surveyer/surveys/bulk-delete', { ids });
            return data;
        },
        async submitSurvey(id, answers) {
            const { data } = await api.post(`/surveys/${id}/submit`, { answers });
            return data;
        },
        async toggleAnonymous(id) {
            const { data } = await api.post(`/surveyer/surveys/${id}/toggle-anonymous`);
            return data;
        },
        async fetchPublicSurvey(uuid) {
            const { data } = await api.get(`/public/surveys/${uuid}`);
            return data.survey;
        },
        async submitPublicSurvey(uuid, answers) {
            const { data } = await api.post(`/public/surveys/${uuid}/submit`, { answers });
            return data;
        },
        async exportExcel(id) {
            const { data } = await api.get(`/surveyer/surveys/${id}/export-excel`, { responseType: 'blob' });
            downloadBlob(data, `survey-${id}.xlsx`);
        },
        async exportPdf(id) {
            const { data } = await api.get(`/surveyer/surveys/${id}/export-pdf`, { responseType: 'blob' });
            downloadBlob(data, `survey-${id}.pdf`);
        },
    },
});
