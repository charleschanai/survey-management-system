import { defineStore } from 'pinia';
import api from '../api/axios';

export const useReportStore = defineStore('report', {
    state: () => ({
        surveys: [],
        currentReport: null,
        loading: false,
    }),
    actions: {
        async fetchReports() {
            this.loading = true;
            try {
                const { data } = await api.get('/surveyer/reports');
                this.surveys = data.surveys;
            } finally {
                this.loading = false;
            }
        },
        async fetchReport(id) {
            this.loading = true;
            try {
                const { data } = await api.get(`/surveyer/reports/${id}`);
                this.currentReport = data;
                return data;
            } finally {
                this.loading = false;
            }
        },
    },
});
