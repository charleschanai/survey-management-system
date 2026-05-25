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
                    <div class="flex items-center space-x-2 mt-2 text-white/80">
                        <div class="w-8 h-8 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center text-sm font-bold">
                            {{ response.user?.name?.charAt(0)?.toUpperCase() }}
                        </div>
                        <span>{{ response.user?.name }}</span>
                    </div>
                    <p class="text-white/60 text-sm mt-1">{{ new Date(response.created_at).toLocaleString() }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <div v-for="answer in response.answers" :key="answer.id"
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mb-3">{{ answer.question?.question_text }}</p>
                    <div class="text-gray-600 dark:text-gray-400">
                        <template v-if="answer.question?.type === 'checkboxes' && answer.answer_options">
                            <div class="flex flex-wrap gap-2">
                                <span v-for="opt in answer.answer_options" :key="opt"
                                    class="px-3 py-1.5 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 rounded-lg text-sm font-medium">{{ opt }}</span>
                            </div>
                        </template>
                        <template v-else-if="answer.question?.type === 'rating'">
                            <div class="flex space-x-1">
                                <span v-for="n in 5" :key="n"
                                    :class="parseInt(answer.answer_text) >= n ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600'" class="text-2xl">★</span>
                                <span class="ml-2 self-center">{{ answer.answer_text }}/5</span>
                            </div>
                        </template>
                        <template v-else>
                            <p class="text-gray-700 dark:text-gray-300">{{ answer.answer_text || 'No answer' }}</p>
                        </template>
                    </div>
                </div>
            </div>

            <div class="mt-8 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">💬 Add Feedback</h2>
                <form @submit.prevent="handleFeedback">
                    <textarea v-model="feedbackText" rows="3" required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition"
                        placeholder="Write your feedback..."></textarea>
                    <button type="submit" :disabled="fbSubmitting"
                        class="mt-3 px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all disabled:opacity-50 shadow-md">
                        {{ fbSubmitting ? 'Saving...' : 'Submit Feedback' }}
                    </button>
                </form>

                <div v-if="response.feedback?.length" class="mt-6 space-y-3">
                    <h3 class="font-medium text-gray-900 dark:text-white">Previous Feedback</h3>
                    <div v-for="fb in response.feedback" :key="fb.id"
                        class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-100 dark:border-gray-600">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-lg flex items-center justify-center text-white text-xs font-bold">
                                {{ fb.surveyer?.name?.charAt(0)?.toUpperCase() }}
                            </div>
                            <div class="ml-2">
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ fb.surveyer?.name }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400 ml-2">{{ new Date(fb.created_at).toLocaleString() }}</span>
                            </div>
                        </div>
                        <p class="text-gray-700 dark:text-gray-300 text-sm">{{ fb.feedback }}</p>
                    </div>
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
const feedbackText = ref('');
const fbSubmitting = ref(false);

async function handleFeedback() {
    fbSubmitting.value = true;
    try {
        const data = await responseStore.addFeedback(route.params.id, feedbackText.value);
        window.__toast?.(data.message, 'success');
        feedbackText.value = '';
        response.value = await responseStore.fetchSurveyerResponse(route.params.id);
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to add feedback.', 'error');
    } finally { fbSubmitting.value = false; }
}

onMounted(async () => {
    response.value = await responseStore.fetchSurveyerResponse(route.params.id);
    loading.value = false;
});
</script>
