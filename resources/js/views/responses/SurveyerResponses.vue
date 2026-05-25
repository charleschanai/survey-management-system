<template>
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 mb-8">
            <div class="relative z-10">
                <h1 class="text-2xl font-bold text-white">All Responses</h1>
                <p class="mt-2 text-white/80">Review responses from your surveys</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Survey</label>
                    <select v-model="filters.survey_id" @change="applyFilters"
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm">
                        <option value="">All Surveys</option>
                        <option v-for="s in surveys" :key="s.id" :value="s.id">{{ s.title }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select v-model="filters.status" @change="applyFilters"
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm">
                        <option value="">All</option>
                        <option value="reviewed">Reviewed</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date From</label>
                    <input type="date" v-model="filters.date_from" @change="applyFilters"
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date To</label>
                    <input type="date" v-model="filters.date_to" @change="applyFilters"
                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm">
                </div>
            </div>
            <div class="flex justify-between items-center mt-4">
                <button @click="clearFilters" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 font-medium">
                    Clear Filters
                </button>
                <a href="/api/surveyer/responses/export-csv"
                    class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                    Export CSV
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Responses ({{ pagination?.total || 0 }})</h2>
                <div class="flex space-x-2">
                    <button v-if="selectedResponses.length > 0" @click="bulkReview"
                        class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-xl hover:bg-green-700 transition shadow-md">
                        Mark Reviewed ({{ selectedResponses.length }})
                    </button>
                </div>
            </div>

            <div v-if="loading" class="p-6 space-y-4">
                <div v-for="i in 5" :key="i" class="animate-pulse h-14 bg-gray-100 dark:bg-gray-700 rounded-xl"></div>
            </div>

            <div v-else>
                <div v-if="selectedResponses.length > 0" class="px-6 py-3 bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-between">
                    <span class="text-sm text-indigo-700 dark:text-indigo-300">{{ selectedResponses.length }} selected</span>
                    <button @click="selectedResponses = []" class="text-sm text-gray-600 hover:text-gray-800">Clear</button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/50">
                                <th class="px-6 py-4 text-left w-10">
                                    <input type="checkbox" @change="toggleAll" :checked="allSelected" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Survey</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Submitted</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="r in responses" :key="r.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-6 py-4">
                                    <input type="checkbox" :value="r.id" v-model="selectedResponses" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ r.survey?.title }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold text-xs">{{ r.user?.name?.charAt(0) }}</div>
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ r.user?.name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ new Date(r.created_at).toLocaleDateString() }}</td>
                                <td class="px-6 py-4">
                                    <span :class="r.is_reviewed ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300'"
                                        class="px-3 py-1 rounded-full text-xs font-medium">
                                        {{ r.is_reviewed ? 'Reviewed' : 'Pending' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <router-link :to="`/surveyer/responses/${r.id}`"
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition">
                                        View
                                    </router-link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div v-if="responses.length === 0" class="text-center py-16">
                        <p class="text-gray-500 dark:text-gray-400">No responses yet.</p>
                    </div>
                </div>
            </div>

            <Pagination v-if="pagination" :pagination="pagination" @page-change="loadResponses" />
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, computed } from 'vue';
import { useResponseStore } from '../../stores/response';
import api from '../../api/axios';
import Pagination from '../../components/Pagination.vue';

const responseStore = useResponseStore();
const responses = ref([]);
const surveys = ref([]);
const loading = ref(true);
const selectedResponses = ref([]);
const pagination = ref(null);

const filters = ref({ survey_id: '', status: '', date_from: '', date_to: '' });

const allSelected = computed(() => responses.value.length > 0 && selectedResponses.value.length === responses.value.length);

function toggleAll(e) {
    selectedResponses.value = e.target.checked ? responses.value.map(r => r.id) : [];
}

function clearFilters() {
    filters.value = { survey_id: '', status: '', date_from: '', date_to: '' };
    applyFilters();
}

async function applyFilters() {
    await loadResponses();
}

async function loadResponses(page = 1) {
    loading.value = true;
    try {
        const params = { page, ...filters.value };
        Object.keys(params).forEach(k => { if (!params[k]) delete params[k]; });

        const { data } = await api.get('/surveyer/responses', { params });
        if (data.data) {
            responses.value = data.data;
            pagination.value = {
                currentPage: data.current_page,
                lastPage: data.last_page,
                total: data.total,
                perPage: data.per_page,
                from: data.from,
                to: data.to,
            };
        }
    } finally {
        loading.value = false;
    }
}

async function bulkReview() {
    try {
        await responseStore.bulkReview(selectedResponses.value);
        window.__toast?.('Responses marked as reviewed.', 'success');
        selectedResponses.value = [];
        await loadResponses();
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to bulk review.', 'error');
    }
}

onMounted(async () => {
    try {
        const { data } = await api.get('/surveyer/surveys');
        surveys.value = data.surveys;
    } catch {}
    await loadResponses();
});
</script>
