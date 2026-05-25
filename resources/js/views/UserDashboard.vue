<template>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 via-indigo-50/30 to-purple-50/30 dark:from-gray-900 dark:via-gray-900 dark:to-indigo-950/20">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Hero Section -->
            <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 lg:p-10">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-40"></div>
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-1/3 translate-x-1/3 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-56 h-56 bg-white/10 rounded-full translate-y-1/3 -translate-x-1/3 blur-3xl"></div>
                <div class="absolute top-1/2 left-1/2 w-40 h-40 bg-pink-300/20 rounded-full blur-2xl animate-pulse"></div>
                <div class="relative z-10 flex items-center gap-6">
                    <div class="hidden sm:flex items-center justify-center w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/20 shadow-lg">
                        <span class="text-2xl font-bold text-white">{{ userInitials }}</span>
                    </div>
                    <div class="flex-1">
                        <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight">
                            Welcome back, {{ authStore.user?.name }}!
                        </h1>
                        <p class="mt-2 text-white/80 text-lg">Here's your survey activity overview</p>
                    </div>
                    <router-link to="/surveys"
                        class="hidden lg:inline-flex items-center px-6 py-3 bg-white/20 backdrop-blur-sm text-white font-medium rounded-xl hover:bg-white/30 transition-all border border-white/20 shadow-lg hover:shadow-xl">
                        Browse All Surveys
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </router-link>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="group relative bg-white dark:bg-gray-800/90 rounded-2xl shadow-sm border border-gray-200/80 dark:border-gray-700/50 p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200 dark:shadow-indigo-900/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-900 dark:text-white tabular-nums">{{ stats.total_surveys }}</span>
                    </div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Surveys Available</h3>
                    <div class="mt-3 h-2 bg-gray-100 dark:bg-gray-700/50 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-indigo-500 to-indigo-400 rounded-full transition-all duration-1000" :style="{ width: '100%' }"></div>
                    </div>
                </div>

                <div class="group relative bg-white dark:bg-gray-800/90 rounded-2xl shadow-sm border border-gray-200/80 dark:border-gray-700/50 p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/5 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-green-200 dark:shadow-green-900/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-900 dark:text-white tabular-nums">{{ stats.completed }}</span>
                    </div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Completed</h3>
                    <div class="mt-3 h-2 bg-gray-100 dark:bg-gray-700/50 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-green-500 to-emerald-400 rounded-full transition-all duration-1000" :style="{ width: completionRate + '%' }"></div>
                    </div>
                </div>

                <div class="group relative bg-white dark:bg-gray-800/90 rounded-2xl shadow-sm border border-gray-200/80 dark:border-gray-700/50 p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-br from-amber-500/5 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-200 dark:shadow-amber-900/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-900 dark:text-white tabular-nums">{{ stats.pending }}</span>
                    </div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Pending</h3>
                    <div class="mt-3 h-2 bg-gray-100 dark:bg-gray-700/50 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-amber-500 to-orange-400 rounded-full transition-all duration-1000" :style="{ width: pendingRate + '%' }"></div>
                    </div>
                </div>
            </div>

            <!-- Main Content: Surveys + Progress -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Available Surveys -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800/90 rounded-2xl shadow-sm border border-gray-200/80 dark:border-gray-700/50 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Available Surveys</h2>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Click a survey to start</p>
                            </div>
                            <router-link to="/surveys" class="inline-flex items-center text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition-colors">
                                View all
                                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </router-link>
                        </div>

                        <!-- Loading -->
                        <div v-if="loading" class="space-y-4">
                            <div v-for="i in 3" :key="i" class="animate-pulse">
                                <div class="h-24 bg-gray-100 dark:bg-gray-700 rounded-xl"></div>
                            </div>
                        </div>

                        <!-- Survey Cards -->
                        <div v-else class="space-y-4">
                            <div v-for="survey in surveys" :key="survey.id"
                                @click="navigateToSurvey(survey)"
                                class="group relative bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 cursor-pointer hover:shadow-md hover:border-indigo-300 dark:hover:border-indigo-600 hover:-translate-y-0.5 transition-all duration-200">
                                <!-- Category colored accent bar -->
                                <div class="absolute left-0 top-3 bottom-3 w-1 rounded-r-full"
                                    :style="{ backgroundColor: survey.category?.color || '#6366f1' }">
                                </div>

                                <div class="flex items-start justify-between ml-3">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <!-- Category Badge -->
                                            <span v-if="survey.category"
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                                :style="{ backgroundColor: survey.category.color + '20', color: survey.category.color }">
                                                {{ survey.category.name }}
                                            </span>
                                            <!-- Status Badge -->
                                            <span v-if="survey.user_status === 'completed'"
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 rounded-full text-xs font-medium">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                Done
                                            </span>
                                            <span v-else
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300 rounded-full text-xs font-medium">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                Pending
                                            </span>
                                        </div>
                                        <h3 class="mt-2 text-base font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors truncate">
                                            {{ survey.title }}
                                        </h3>
                                        <p v-if="survey.description" class="mt-1 text-sm text-gray-500 dark:text-gray-400 line-clamp-1">
                                            {{ survey.description }}
                                        </p>
                                        <div class="mt-2 flex items-center gap-4 text-xs text-gray-400 dark:text-gray-500">
                                            <span class="flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                {{ survey.questions?.length || 0 }} questions
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4 flex-shrink-0 self-center">
                                        <div v-if="survey.user_status === 'pending'"
                                            class="flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 group-hover:bg-indigo-100 dark:group-hover:bg-indigo-900/50 group-hover:scale-110 transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                        </div>
                                        <div v-else
                                            class="flex items-center justify-center w-10 h-10 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 group-hover:bg-gray-200 dark:group-hover:bg-gray-600 transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="surveys.length === 0" class="text-center py-12">
                                <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-2xl flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">No surveys available yet.</p>
                                <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Check back later for new surveys.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Card -->
                <div>
                    <div class="bg-white dark:bg-gray-800/90 rounded-2xl shadow-sm border border-gray-200/80 dark:border-gray-700/50 p-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Your Progress</h2>
                        <div class="relative flex flex-col items-center">
                            <svg class="w-44 h-44 -rotate-90" viewBox="0 0 160 160">
                                <circle cx="80" cy="80" r="68" fill="none" stroke="currentColor" stroke-width="12"
                                    class="text-gray-100 dark:text-gray-700/50"/>
                                <circle cx="80" cy="80" r="68" fill="none" stroke="currentColor" stroke-width="12"
                                    :stroke-dasharray="circleCircumference"
                                    :stroke-dashoffset="circleDashOffset"
                                    class="text-indigo-500 transition-all duration-1000 ease-out"
                                    stroke-linecap="round"/>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-4xl font-bold text-gray-900 dark:text-white tabular-nums">{{ displayProgress }}%</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Complete</span>
                            </div>
                        </div>
                        <div class="mt-6 space-y-3 pt-4 border-t border-gray-100 dark:border-gray-700/50">
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                                    <span class="text-gray-500 dark:text-gray-400">Completed</span>
                                </div>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ stats.completed }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                    <span class="text-gray-500 dark:text-gray-400">Pending</span>
                                </div>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ stats.pending }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm pt-2 border-t border-gray-100 dark:border-gray-700/50">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                                    <span class="text-gray-500 dark:text-gray-400">Total</span>
                                </div>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ stats.total_surveys }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white dark:bg-gray-800/90 rounded-2xl shadow-sm border border-gray-200/80 dark:border-gray-700/50 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Your latest survey interactions</p>
                    </div>
                </div>
                <div v-if="surveys.length === 0" class="text-center py-8">
                    <div class="w-12 h-12 mx-auto mb-3 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-gray-500 dark:text-gray-400">No activity yet. Start by taking a survey!</p>
                </div>
                <div v-else class="relative">
                    <!-- Timeline vertical line -->
                    <div class="absolute left-4 top-2 bottom-2 w-0.5 bg-gray-200 dark:bg-gray-700"></div>
                    <div class="space-y-0">
                        <div v-for="(survey, index) in surveys.slice(0, 5)" :key="survey.id"
                            class="relative flex items-start gap-4 pb-6 last:pb-0">
                            <!-- Timeline dot -->
                            <div class="relative z-10 flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center"
                                :class="survey.user_status === 'completed'
                                    ? 'bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400'
                                    : 'bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400'">
                                <svg v-if="survey.user_status === 'completed'" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <!-- Content -->
                            <div class="flex-1 min-w-0 pt-1">
                                <p class="text-sm text-gray-900 dark:text-white">
                                    <span class="font-medium">{{ survey.user_status === 'completed' ? 'Completed' : 'Started' }}</span>
                                    <span class="text-gray-500 dark:text-gray-400"> on </span>
                                    <span class="font-medium text-indigo-600 dark:text-indigo-400">{{ survey.title }}</span>
                                </p>
                                <p class="mt-0.5 text-xs text-gray-400 dark:text-gray-500">
                                    {{ survey.questions?.length || 0 }} questions
                                    <span v-if="survey.category" class="mx-1.5">·</span>
                                    <span v-if="survey.category">{{ survey.category.name }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<script setup>
import { onMounted, computed, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import api from '../api/axios';

const router = useRouter();
const authStore = useAuthStore();
const surveys = ref([]);
const stats = ref({ total_surveys: 0, completed: 0, pending: 0 });
const loading = ref(true);

const completionRate = computed(() => {
    const total = stats.value.total_surveys;
    return total > 0 ? (stats.value.completed / total) * 100 : 0;
});

const pendingRate = computed(() => {
    const total = stats.value.total_surveys;
    return total > 0 ? (stats.value.pending / total) * 100 : 0;
});

const displayProgress = computed(() => {
    const val = completionRate.value;
    return isNaN(val) ? 0 : Math.round(val);
});

const circleCircumference = computed(() => {
    return 2 * Math.PI * 68;
});

const circleDashOffset = computed(() => {
    const circumference = circleCircumference.value;
    return circumference - (displayProgress.value / 100) * circumference;
});

const userInitials = computed(() => {
    const name = authStore.user?.name || '';
    return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2) || 'U';
});

function navigateToSurvey(survey) {
    if (survey.user_status === 'pending') {
        router.push(`/surveys/${survey.id}`);
    } else {
        router.push(`/responses/${survey.response_id}`);
    }
}

onMounted(async () => {
    try {
        const { data } = await api.get('/dashboard');
        surveys.value = data.surveys;
        stats.value = data.stats;
    } finally {
        loading.value = false;
    }
});
</script>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
