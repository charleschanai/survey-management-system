<template>
    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-indigo-950">
        <div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div v-if="loading" class="text-center py-20">
                <div class="animate-spin w-12 h-12 border-4 border-indigo-500 border-t-transparent rounded-full mx-auto mb-4"></div>
                <p class="text-gray-500 dark:text-gray-400">Loading survey...</p>
            </div>

            <div v-else-if="error" class="text-center py-20">
                <div class="text-6xl mb-4">📋</div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Survey Not Available</h2>
                <p class="text-gray-500 dark:text-gray-400">{{ error }}</p>
            </div>

            <template v-else-if="survey">
                <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 mb-8">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                    <div class="relative z-10">
                        <h1 class="text-2xl font-bold text-white">{{ survey.title }}</h1>
                        <p v-if="survey.description" class="mt-2 text-white/80">{{ survey.description }}</p>
                        <p class="mt-3 text-white/60 text-sm">{{ survey.questions.length }} questions</p>

                        <div class="mt-6">
                            <div class="flex justify-between text-white/80 text-sm mb-1">
                                <span>Progress</span>
                                <span>{{ progressPercent }}%</span>
                            </div>
                            <div class="w-full h-2.5 bg-white/20 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-green-300 to-green-400 rounded-full transition-all duration-500 ease-out"
                                    :style="{ width: progressPercent + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <ConfettiEffect v-if="showConfetti" />

                <div v-if="success" class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 p-6 rounded-xl mb-6 text-center">
                    <div class="text-4xl mb-2">🎉</div>
                    <p class="text-lg font-semibold">{{ success }}</p>
                </div>

                <form v-else @submit.prevent="handleSubmit" class="space-y-6">
                    <div v-for="(question, idx) in visibleQuestions" :key="question.id"
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 hover:shadow-xl transition-all duration-200">
                        <div class="flex items-start mb-4">
                            <span class="flex-shrink-0 w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-500 text-white rounded-xl flex items-center justify-center text-sm font-bold mr-3">
                                {{ idx + 1 }}
                            </span>
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 dark:text-white">{{ question.question_text }}</h3>
                                <span v-if="question.is_required" class="text-xs text-red-500 mt-1">* Required</span>
                            </div>
                        </div>

                        <input v-if="question.type === 'short_answer'" v-model="answers[question.id]"
                            type="text" :required="question.is_required"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition"
                            placeholder="Your answer...">

                        <textarea v-if="question.type === 'paragraph'" v-model="answers[question.id]"
                            rows="3" :required="question.is_required"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition"
                            placeholder="Write your answer..."></textarea>

                        <div v-if="question.type === 'multiple_choice' || question.type === 'yes_no'" class="space-y-2">
                            <label v-for="option in question.type === 'yes_no' ? ['Yes', 'No'] : question.options" :key="option"
                                class="flex items-center p-4 border-2 border-gray-200 dark:border-gray-600 rounded-xl hover:border-indigo-300 dark:hover:border-indigo-500 cursor-pointer transition-all has-checked:border-indigo-500 has-checked:bg-indigo-50 dark:has-checked:bg-indigo-900/20">
                                <input type="radio" :name="`q_${question.id}`" :value="option"
                                    v-model="answers[question.id]"
                                    class="text-indigo-600 focus:ring-indigo-500"
                                    :required="question.is_required">
                                <span class="ml-3 text-gray-700 dark:text-gray-300">{{ option }}</span>
                            </label>
                        </div>

                        <div v-if="question.type === 'checkboxes'" class="space-y-2">
                            <label v-for="option in question.options" :key="option"
                                class="flex items-center p-4 border-2 border-gray-200 dark:border-gray-600 rounded-xl hover:border-indigo-300 dark:hover:border-indigo-500 cursor-pointer transition-all">
                                <input type="checkbox" :value="option"
                                    :checked="answers[question.id]?.includes(option)"
                                    @change="toggleCheckbox(question.id, option)"
                                    class="text-indigo-600 focus:ring-indigo-500 rounded">
                                <span class="ml-3 text-gray-700 dark:text-gray-300">{{ option }}</span>
                            </label>
                        </div>

                        <select v-if="question.type === 'dropdown'" v-model="answers[question.id]"
                            :required="question.is_required"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
                            <option value="" disabled>Select an option</option>
                            <option v-for="option in question.options" :key="option" :value="option">{{ option }}</option>
                        </select>

                        <div v-if="question.type === 'rating'" class="flex space-x-2">
                            <button v-for="n in 5" :key="n" type="button"
                                @click="answers[question.id] = String(n)"
                                :class="['w-12 h-12 rounded-xl font-bold transition-all duration-200 transform hover:scale-110',
                                    parseInt(answers[question.id]) >= n
                                        ? 'bg-gradient-to-br from-indigo-500 to-purple-500 text-white shadow-lg'
                                        : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-600']">
                                {{ n }}
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" :disabled="submitting"
                            class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 disabled:opacity-50 shadow-lg hover:shadow-xl">
                            <span v-if="submitting" class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                Submitting...
                            </span>
                            <span v-else>Submit Survey</span>
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>
</template>

<script setup>
import { onMounted, computed, reactive, ref } from 'vue';
import { useRoute } from 'vue-router';
import { useSurveyStore } from '../../stores/survey';
import ConfettiEffect from '../../components/ConfettiEffect.vue';

const route = useRoute();
const surveyStore = useSurveyStore();

const survey = ref(null);
const answers = reactive({});
const loading = ref(true);
const error = ref(null);
const submitting = ref(false);
const success = ref(null);
const showConfetti = ref(false);

const visibleQuestions = computed(() => {
    if (!survey.value) return [];
    return survey.value.questions.filter(q => {
        if (!q.conditions) return true;
        const controllingAnswer = answers[q.conditions.question_id];
        return controllingAnswer !== undefined
            && controllingAnswer !== null
            && controllingAnswer !== ''
            && String(controllingAnswer) === String(q.conditions.value);
    });
});

const answeredCount = computed(() => {
    return visibleQuestions.value.filter(q => {
        const ans = answers[q.id];
        if (q.type === 'checkboxes') return ans && Array.isArray(ans) && ans.length > 0;
        return ans !== undefined && ans !== null && ans !== '';
    }).length;
});

const progressPercent = computed(() => {
    const total = visibleQuestions.value.length;
    if (total === 0) return 0;
    return Math.round((answeredCount.value / total) * 100);
});

function toggleCheckbox(questionId, option) {
    if (!answers[questionId]) answers[questionId] = [];
    const idx = answers[questionId].indexOf(option);
    idx > -1 ? answers[questionId].splice(idx, 1) : answers[questionId].push(option);
}

async function handleSubmit() {
    submitting.value = true;
    try {
        const data = await surveyStore.submitPublicSurvey(route.params.uuid, answers);
        success.value = data.message;
        showConfetti.value = true;
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to submit.', 'error');
    } finally {
        submitting.value = false;
    }
}

onMounted(async () => {
    try {
        survey.value = await surveyStore.fetchPublicSurvey(route.params.uuid);
    } catch (e) {
        error.value = e.response?.data?.message || 'This survey is not available or has been closed.';
    } finally {
        loading.value = false;
    }
});
</script>
