<template>
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 mb-8">
            <div class="relative z-10">
                <h1 class="text-2xl font-bold text-white">My Responses</h1>
                <p class="mt-2 text-white/80">All surveys you have completed</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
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
                <div class="flex items-end">
                    <button @click="clearFilters" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 font-medium">
                        Clear Filters
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Responses ({{ pagination?.total || 0 }})</h2>
            </div>

            <div v-if="loading" class="p-6 space-y-4">
                <div v-for="i in 3" :key="i" class="animate-pulse h-16 bg-gray-100 dark:bg-gray-700 rounded-xl"></div>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800/50">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Survey</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Submitted</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Reviewed</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="r in responses" :key="r.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ r.survey?.title }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ new Date(r.created_at).toLocaleDateString() }}</td>
                            <td class="px-6 py-4">
                                <span :class="r.is_reviewed ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300'"
                                    class="px-3 py-1 rounded-full text-xs font-medium">
                                    {{ r.is_reviewed ? 'Reviewed' : 'Pending' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <router-link :to="`/responses/${r.id}`"
                                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition">
                                    View Details
                                </router-link>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div v-if="responses.length === 0" class="text-center py-16">
                    <div class="text-5xl mb-4">📝</div>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">You haven't responded to any surveys yet</p>
                    <router-link to="/surveys"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                        Browse Available Surveys
                    </router-link>
                </div>
            </div>

            <Pagination v-if="pagination" :pagination="pagination" @page-change="loadResponses" />
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '../../api/axios';
import Pagination from '../../components/Pagination.vue';

const responses = ref([]);
const loading = ref(true);
const pagination = ref(null);

const filters = ref({ status: '', date_from: '', date_to: '' });

function clearFilters() {
    filters.value = { status: '', date_from: '', date_to: '' };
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

        const { data } = await api.get('/responses', { params });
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

onMounted(() => loadResponses());
</script>
