<template>
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 mb-8">
            <div class="relative z-10">
                <h1 class="text-2xl font-bold text-white">All Surveys 📋</h1>
                <p class="mt-2 text-white/80">Manage all surveys in the system</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">All Surveys ({{ pagination?.total || 0 }})</h2>
            </div>

            <div v-if="loading" class="p-6 space-y-4">
                <div v-for="i in 5" :key="i" class="animate-pulse h-14 bg-gray-100 dark:bg-gray-700 rounded-xl"></div>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800/50">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Owner</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Questions</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Responses</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="survey in surveys" :key="survey.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ survey.title }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ survey.surveyer?.name || 'Unknown' }}</td>
                            <td class="px-6 py-4">
                                <span v-if="survey.category" :style="{ backgroundColor: survey.category.color + '20', color: survey.category.color }"
                                    class="px-3 py-1 rounded-full text-xs font-medium">
                                    {{ survey.category.name }}
                                </span>
                                <span v-else class="text-xs text-gray-400">—</span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="survey.status === 'published' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300'
                                    : survey.status === 'closed' ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300'
                                    : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300'"
                                    class="px-3 py-1 rounded-full text-xs font-medium">
                                    {{ survey.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ survey.questions_count }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ survey.responses_count }}</td>
                            <td class="px-6 py-4 text-right">
                                <button @click="deleteSurvey(survey)" :disabled="deleting === survey.id"
                                    class="text-xs px-3 py-1.5 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition font-medium">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div v-if="surveys.length === 0" class="text-center py-16">
                    <p class="text-gray-500 dark:text-gray-400">No surveys found.</p>
                </div>
            </div>

            <Pagination v-if="pagination" :pagination="pagination" @page-change="loadSurveys" />
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '../../api/axios';
import Pagination from '../../components/Pagination.vue';

const surveys = ref([]);
const loading = ref(true);
const deleting = ref(null);
const pagination = ref(null);

async function loadSurveys(page = 1) {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/surveys', { params: { page } });
        if (data.data) {
            surveys.value = data.data;
            pagination.value = {
                currentPage: data.current_page,
                lastPage: data.last_page,
                total: data.total,
                perPage: data.per_page,
            };
        } else {
            surveys.value = data.surveys || data;
        }
    } finally {
        loading.value = false;
    }
}

async function deleteSurvey(survey) {
    if (!confirm(`Delete survey "${survey.title}"?`)) return;
    deleting.value = survey.id;
    try {
        await api.delete(`/admin/surveys/${survey.id}`);
        surveys.value = surveys.value.filter(s => s.id !== survey.id);
        window.__toast?.('Survey deleted.', 'success');
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to delete survey.', 'error');
    } finally {
        deleting.value = null;
    }
}

onMounted(() => loadSurveys());
</script>
