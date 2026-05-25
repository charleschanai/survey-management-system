<template>
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 mb-8">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white">Surveyer Dashboard</h1>
                        <p class="mt-2 text-white/80 text-lg">Manage your surveys and track responses</p>
                    </div>
                    <div class="flex space-x-3">
                        <router-link to="/surveyer/surveys/create"
                            class="px-6 py-3 bg-white/20 backdrop-blur-sm text-white font-medium rounded-xl hover:bg-white/30 transition-all border border-white/20">
                            + New Survey
                        </router-link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-11 h-11 bg-indigo-100 dark:bg-indigo-900/50 rounded-xl flex items-center justify-center text-xl">📋</div>
                    <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ stats.total_surveys }}</span>
                </div>
                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Surveys</p>
            </div>
            <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-11 h-11 bg-green-100 dark:bg-green-900/50 rounded-xl flex items-center justify-center text-xl">✅</div>
                    <span class="text-2xl font-bold text-green-600 dark:text-green-400">{{ stats.published }}</span>
                </div>
                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Published</p>
            </div>
            <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-11 h-11 bg-yellow-100 dark:bg-yellow-900/50 rounded-xl flex items-center justify-center text-xl">📝</div>
                    <span class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ stats.draft }}</span>
                </div>
                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Drafts</p>
            </div>
            <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all hover:-translate-y-1">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-11 h-11 bg-purple-100 dark:bg-purple-900/50 rounded-xl flex items-center justify-center text-xl">📊</div>
                    <span class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ stats.total_responses }}</span>
                </div>
                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Responses</p>
            </div>
        </div>

        <!-- Surveys Table -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Your Surveys</h2>
                <div class="flex space-x-2">
                    <button @click="exportAllCsv" class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                        Export CSV
                    </button>
                    <router-link to="/surveyer/surveys/create"
                        class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                        + Create New
                    </router-link>
                </div>
            </div>

            <div v-if="loading" class="p-6 space-y-4">
                <div v-for="i in 3" :key="i" class="animate-pulse h-16 bg-gray-100 dark:bg-gray-700 rounded-xl"></div>
            </div>

            <div v-else>
                <!-- Bulk actions -->
                <div v-if="selectedSurveys.length > 0" class="px-6 py-3 bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-between">
                    <span class="text-sm text-indigo-700 dark:text-indigo-300">{{ selectedSurveys.length }} selected</span>
                    <div class="flex space-x-2">
                        <button @click="bulkDelete" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-100 dark:bg-red-900/30 rounded-lg hover:bg-red-200 dark:hover:bg-red-900/50 transition">
                            Delete Selected
                        </button>
                        <button @click="selectedSurveys = []" class="px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                            Clear
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-800/50">
                                <th class="px-6 py-4 text-left w-10">
                                    <input type="checkbox" @change="toggleAll" :checked="allSelected" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Title</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Questions</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Responses</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="survey in surveys" :key="survey.id"
                                class="group hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-6 py-4">
                                    <input type="checkbox" :value="survey.id" v-model="selectedSurveys" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ survey.title }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="survey.status === 'published'
                                        ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300'
                                        : survey.status === 'closed'
                                        ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300'
                                        : 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300'"
                                        class="px-3 py-1 rounded-full text-xs font-medium">
                                        {{ survey.status === 'published' ? 'Published' : survey.status === 'closed' ? 'Closed' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ survey.questions_count || '–' }}</td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ survey.responses_count }}</span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-1">
                                    <router-link :to="`/surveyer/surveys/${survey.id}/edit`"
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition">
                                        Edit
                                    </router-link>
                                    <button v-if="survey.status === 'published'" @click="handleAction('close', survey)"
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 dark:bg-red-900/30 rounded-lg hover:bg-red-100 dark:hover:bg-red-900/50 transition">
                                        Close
                                    </button>
                                    <button v-if="survey.status === 'closed'" @click="handleAction('reopen', survey)"
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-green-600 bg-green-50 dark:bg-green-900/30 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/50 transition">
                                        Reopen
                                    </button>
                                    <button @click="handleAction('duplicate', survey)"
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-purple-600 bg-purple-50 dark:bg-purple-900/30 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/50 transition">
                                        Copy
                                    </button>
                                    <button @click="handleAction('delete', survey)"
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                                        Delete
                                    </button>
                                    <router-link :to="`/surveyer/reports/${survey.id}`"
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/30 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/50 transition">
                                        Reports
                                    </router-link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div v-if="surveys.length === 0" class="text-center py-16">
                        <div class="text-5xl mb-4">📋</div>
                        <p class="text-gray-500 dark:text-gray-400 mb-4">No surveys yet</p>
                        <router-link to="/surveyer/surveys/create"
                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                            Create Your First Survey
                        </router-link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, computed, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useSurveyStore } from '../stores/survey';
import api from '../api/axios';

const router = useRouter();
const surveyStore = useSurveyStore();

const surveys = ref([]);
const stats = ref({ total_surveys: 0, published: 0, draft: 0, total_responses: 0 });
const loading = ref(true);
const selectedSurveys = ref([]);

const allSelected = computed(() => surveys.value.length > 0 && selectedSurveys.value.length === surveys.value.length);

function toggleAll(e) {
    selectedSurveys.value = e.target.checked ? surveys.value.map(s => s.id) : [];
}

async function handleAction(action, survey) {
    if (action === 'delete' && !confirm(`Delete "${survey.title}"?`)) return;

    try {
        let data;
        switch (action) {
            case 'close': data = await surveyStore.closeSurvey(survey.id); break;
            case 'reopen': data = await surveyStore.reopenSurvey(survey.id); break;
            case 'duplicate': data = await surveyStore.duplicateSurvey(survey.id); break;
            case 'delete': data = await surveyStore.deleteSurvey(survey.id); break;
        }
        window.__toast?.(data.message, 'success');
        if (action === 'duplicate' && data.survey) {
            router.push(`/surveyer/surveys/${data.survey.id}/edit`);
            return;
        }
        await loadData();
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Action failed.', 'error');
    }
}

async function bulkDelete() {
    if (!confirm(`Delete ${selectedSurveys.value.length} surveys?`)) return;
    try {
        const data = await surveyStore.bulkDeleteSurveys(selectedSurveys.value);
        window.__toast?.(data.message, 'success');
        selectedSurveys.value = [];
        await loadData();
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Bulk delete failed.', 'error');
    }
}

async function exportAllCsv() {
    window.open('/api/surveyer/responses/export-csv', '_blank');
}

async function loadData() {
    try {
        const { data } = await api.get('/dashboard');
        surveys.value = data.surveys;
        stats.value = data.stats;
    } finally {
        loading.value = false;
    }
}

onMounted(loadData);
</script>
