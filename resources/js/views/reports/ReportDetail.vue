<template>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">
            <div v-if="loading" class="space-y-6">
                <div class="bg-white/70 backdrop-blur-xl rounded-3xl p-8 border border-white/20 shadow-xl">
                    <div class="animate-pulse space-y-4">
                        <div class="h-8 bg-gray-200 rounded-xl w-2/3"></div>
                        <div class="h-4 bg-gray-200 rounded-lg w-1/2"></div>
                    </div>
                </div>
            </div>

            <template v-else-if="report">
                <div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 sm:p-10 text-white mb-8 shadow-2xl shadow-indigo-500/20 relative overflow-hidden">
                    <div class="relative">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 w-14 h-14 bg-white/10 backdrop-blur-xl rounded-2xl flex items-center justify-center border border-white/20">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h1 class="text-2xl sm:text-3xl font-bold">{{ report.survey.title }}</h1>
                                <p v-if="report.survey.description" class="text-white/80 mt-1">{{ report.survey.description }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6">
                            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-4 border border-white/10 text-center">
                                <div class="text-2xl sm:text-3xl font-bold">{{ report.totalResponses }}</div>
                                <div class="text-xs text-white/70 mt-1">Total Responses</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-4 border border-white/10 text-center">
                                <div class="text-2xl sm:text-3xl font-bold">{{ report.reviewedResponses }}</div>
                                <div class="text-xs text-white/70 mt-1">Reviewed</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-4 border border-white/10 text-center">
                                <div class="text-2xl sm:text-3xl font-bold">{{ report.survey.questions.length }}</div>
                                <div class="text-xs text-white/70 mt-1">Questions</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-4 border border-white/10 text-center">
                                <div class="text-2xl sm:text-3xl font-bold">{{ reviewRate }}%</div>
                                <div class="text-xs text-white/70 mt-1">Review Rate</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="report.totalResponses > 0" class="bg-white/70 backdrop-blur-2xl rounded-3xl p-8 border border-white/20 shadow-xl mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Response Overview</h2>
                    <div class="h-64">
                        <Doughnut :data="overviewChartData" :options="overviewChartOptions" />
                    </div>
                </div>

                <div class="space-y-6">
                    <div v-for="question in report.survey.questions" :key="question.id"
                        class="bg-white/70 backdrop-blur-2xl rounded-3xl p-8 border border-white/20 shadow-xl hover:shadow-2xl transition-all duration-300">
                        <div class="flex items-start mb-6">
                            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-indigo-500/20">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-lg font-bold text-gray-900">{{ question.question_text }}</h3>
                                <div class="flex items-center space-x-3 mt-2">
                                    <span class="inline-flex items-center px-3 py-1 bg-indigo-100 text-indigo-700 rounded-xl text-xs font-medium">
                                        {{ question.type.replace('_', ' ') }}
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 bg-purple-100 text-purple-700 rounded-xl text-xs font-medium">
                                        {{ report.questionStats[question.id]?.total_answers || 0 }} answers
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Chart for distribution-based questions -->
                        <div v-if="hasChart(question, report.questionStats[question.id])" class="mb-6 h-64">
                            <canvas :ref="el => { chartRefs[question.id] = el }"></canvas>
                        </div>

                        <!-- Distribution bars -->
                        <div v-if="report.questionStats[question.id]?.distribution" class="space-y-3">
                            <div v-for="(stat, option) in report.questionStats[question.id].distribution" :key="option"
                                class="group p-4 bg-gray-50 rounded-2xl hover:bg-indigo-50/30 transition-all duration-200">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-700 truncate">{{ option }}</span>
                                    <span class="text-sm text-gray-500">{{ stat.count }} ({{ stat.percentage }}%)</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div :style="{ width: stat.percentage + '%' }"
                                        class="bg-gradient-to-r from-indigo-500 to-purple-600 h-3 rounded-full transition-all duration-500"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Rating average -->
                        <div v-if="report.questionStats[question.id]?.average !== undefined">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="flex space-x-1">
                                    <template v-for="n in 5" :key="n">
                                        <svg :class="Math.round(report.questionStats[question.id].average) >= n ? 'text-yellow-400' : 'text-gray-300'" class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    </template>
                                </div>
                                <span class="text-2xl font-bold text-gray-900">{{ report.questionStats[question.id].average }}</span>
                                <span class="text-gray-500">/ 5</span>
                            </div>
                        </div>

                        <!-- Text responses -->
                        <div v-if="report.questionStats[question.id]?.responses !== undefined">
                            <div v-if="report.questionStats[question.id].responses.length > 0" class="space-y-2 mt-4">
                                <div v-for="(text, i) in report.questionStats[question.id].responses" :key="i"
                                    class="p-4 bg-gray-50 rounded-2xl border border-gray-100 text-sm text-gray-700 hover:bg-indigo-50/30 transition-all">
                                    <span class="text-xs font-medium text-indigo-500 mr-2">#{{ i + 1 }}</span>
                                    {{ text }}
                                </div>
                            </div>
                            <div v-else class="text-gray-400 text-sm mt-4 flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <span>No text responses yet.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, computed, nextTick, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useReportStore } from '../../stores/report';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

const route = useRoute();
const reportStore = useReportStore();

const report = ref(null);
const loading = ref(true);
const chartRefs = ref({});
const charts = {};

const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#f59e0b', '#10b981', '#06b6d4', '#f97316', '#ef4444'];

const reviewRate = computed(() => {
    if (!report.value?.totalResponses) return 0;
    return Math.round((report.value.reviewedResponses / report.value.totalResponses) * 100);
});

const overviewChartData = computed(() => ({
    labels: ['Reviewed', 'Pending'],
    datasets: [{
        data: [report.value?.reviewedResponses || 0, (report.value?.totalResponses || 0) - (report.value?.reviewedResponses || 0)],
        backgroundColor: ['#10b981', '#f59e0b'],
        borderWidth: 0,
    }],
}));

const overviewChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
        },
    },
    cutout: '60%',
};

function hasChart(question, stats) {
    if (!stats?.distribution) return false;
    return ['multiple_choice', 'checkboxes', 'dropdown', 'yes_no', 'rating'].includes(question.type);
}

function initCharts() {
    if (!report.value) return;
    report.value.survey.questions.forEach(question => {
        const stats = report.value.questionStats[question.id];
        if (!hasChart(question, stats)) return;

        const canvas = chartRefs.value[question.id];
        if (!canvas) return;

        const ctx = canvas.getContext('2d');
        if (charts[question.id]) {
            charts[question.id].destroy();
        }

        const labels = Object.keys(stats.distribution);
        const data = Object.values(stats.distribution).map(v => v.count);
        const bgColors = labels.map((_, i) => colors[i % colors.length]);

        charts[question.id] = new Chart(ctx, {
            type: question.type === 'rating' ? 'bar' : 'pie',
            data: {
                labels,
                datasets: [{
                    data,
                    backgroundColor: bgColors,
                    borderWidth: question.type === 'rating' ? 0 : 2,
                    borderColor: '#fff',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: question.type === 'rating' ? 'top' : 'right',
                        labels: { boxWidth: 12, padding: 10, font: { size: 11 } },
                    },
                },
                scales: question.type === 'rating' ? {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                } : {},
            },
        });
    });
}

watch(report, () => {
    nextTick(initCharts);
});

onMounted(async () => {
    report.value = await reportStore.fetchReport(route.params.id);
    loading.value = false;
});
</script>
