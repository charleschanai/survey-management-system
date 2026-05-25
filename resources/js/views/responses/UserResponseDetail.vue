<template>
    <div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div v-if="loading" class="text-center py-20">
            <div class="animate-spin w-12 h-12 border-4 border-indigo-500 border-t-transparent rounded-full mx-auto mb-4"></div>
        </div>

        <template v-else-if="response">
            <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 mb-8">
                <div class="absolute top-0 right-0 w-48 h-48 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl font-bold text-white">{{ response.survey?.title }}</h1>
                    <p class="text-white/80 mt-1">Submitted {{ new Date(response.created_at).toLocaleString() }}</p>
                    <span :class="response.is_reviewed ? 'bg-green-500/80' : 'bg-yellow-500/80'"
                        class="inline-block mt-3 px-4 py-1.5 rounded-full text-xs font-medium text-white backdrop-blur-sm">
                        {{ response.is_reviewed ? '✓ Reviewed' : 'Pending Review' }}
                    </span>
                </div>
            </div>

            <div class="space-y-4">
                <div v-for="answer in response.answers" :key="answer.id"
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 hover:shadow-xl transition">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mb-3">{{ answer.question?.question_text }}</p>
                    <div class="text-gray-600 dark:text-gray-400">
                        <template v-if="answer.question?.type === 'checkboxes' && answer.answer_options">
                            <div class="flex flex-wrap gap-2">
                                <span v-for="opt in answer.answer_options" :key="opt"
                                    class="px-3 py-1.5 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 rounded-lg text-sm font-medium">
                                    {{ opt }}
                                </span>
                            </div>
                        </template>
                        <template v-else-if="answer.question?.type === 'rating'">
                            <div class="flex space-x-1">
                                <span v-for="n in 5" :key="n"
                                    :class="parseInt(answer.answer_text) >= n ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600'"
                                    class="text-2xl transition-all">★</span>
                                <span class="ml-2 text-gray-500 dark:text-gray-400 self-center">{{ answer.answer_text }}/5</span>
                            </div>
                        </template>
                        <template v-else>
                            <p class="text-gray-700 dark:text-gray-300">{{ answer.answer_text || 'No answer' }}</p>
                        </template>
                    </div>
                </div>
            </div>

            <div v-if="response.feedback?.length" class="mt-8">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">💬 Feedback</h2>
                <div v-for="fb in response.feedback" :key="fb.id"
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 mb-3">
                    <div class="flex items-center mb-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                            {{ fb.surveyer?.name?.charAt(0)?.toUpperCase() }}
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ fb.surveyer?.name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ new Date(fb.created_at).toLocaleString() }}</p>
                        </div>
                    </div>
                    <p class="text-gray-700 dark:text-gray-300">{{ fb.feedback }}</p>
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { useResponseStore } from '../../stores/response';

const route = useRoute();
const responseStore = useResponseStore();
const response = ref(null);
const loading = ref(true);

onMounted(async () => {
    response.value = await responseStore.fetchResponse(route.params.id);
    loading.value = false;
});
</script>
