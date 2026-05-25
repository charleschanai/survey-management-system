<template>
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 mb-8">
            <div class="relative z-10">
                <h1 class="text-2xl font-bold text-white">Available Surveys</h1>
                <p class="mt-2 text-white/80">Take surveys and share your feedback</p>
            </div>
        </div>

        <!-- Category filter -->
        <div class="flex flex-wrap gap-2 mb-6">
            <button @click="selectedCategory = null"
                :class="!selectedCategory ? 'bg-indigo-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
                class="px-4 py-2 rounded-xl text-sm font-medium transition-all shadow-sm border border-gray-200 dark:border-gray-700">
                All
            </button>
            <button v-for="cat in categories" :key="cat.id" @click="selectedCategory = cat.id"
                :class="selectedCategory === cat.id ? 'text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
                :style="selectedCategory === cat.id ? { backgroundColor: cat.color } : {}"
                class="px-4 py-2 rounded-xl text-sm font-medium transition-all shadow-sm border border-gray-200 dark:border-gray-700">
                {{ cat.name }}
            </button>
        </div>

        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="i in 6" :key="i" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 animate-pulse">
                <div class="h-5 bg-gray-200 dark:bg-gray-700 rounded-lg w-3/4 mb-3"></div>
                <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded-lg w-full mb-2"></div>
                <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded-lg w-1/2"></div>
            </div>
        </div>

        <div v-else-if="filteredSurveys.length === 0" class="text-center py-20 bg-white dark:bg-gray-800 rounded-2xl shadow-lg">
            <div class="text-6xl mb-4">📋</div>
            <p class="text-gray-500 dark:text-gray-400 text-lg">No surveys available right now</p>
            <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Check back later for new surveys</p>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="survey in filteredSurveys" :key="survey.id"
                class="group bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white truncate group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                            {{ survey.title }}
                        </h3>
                        <span v-if="survey.category" :style="{ backgroundColor: survey.category.color + '20', color: survey.category.color }"
                            class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-medium">
                            {{ survey.category.name }}
                        </span>
                    </div>
                    <span v-if="survey.has_responded"
                        class="flex-shrink-0 px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-full text-xs font-medium">
                        ✓ Done
                    </span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 line-clamp-2">{{ survey.description || 'No description' }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 dark:text-gray-500">{{ survey.questions?.length || 0 }} questions</span>
                    <router-link v-if="!survey.has_responded" :to="`/surveys/${survey.id}`"
                        class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                        Take Survey
                    </router-link>
                    <span v-else class="text-xs text-gray-400">Completed</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, computed, ref } from 'vue';
import { useSurveyStore } from '../../stores/survey';
import api from '../../api/axios';

const surveyStore = useSurveyStore();
const categories = ref([]);
const selectedCategory = ref(null);

const loading = computed(() => surveyStore.loading);
const surveys = computed(() => surveyStore.surveys);

const filteredSurveys = computed(() => {
    if (!selectedCategory.value) return surveys.value;
    return surveys.value.filter(s => s.category_id === selectedCategory.value);
});

onMounted(async () => {
    await surveyStore.fetchAvailable();
    try {
        const { data } = await api.get('/categories');
        categories.value = data.categories;
    } catch {}
});
</script>
