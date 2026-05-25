<template>
    <div class="min-h-screen flex">
        <!-- Left side - gradient with brand -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 relative overflow-hidden">
            <div class="absolute inset-0 bg-black/20"></div>
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
            <div class="relative z-10 flex flex-col justify-center items-center w-full p-12 text-white">
                <div class="text-center">
                    <div class="text-6xl mb-6">📊</div>
                    <h1 class="text-4xl font-bold mb-4">Survey Pulse</h1>
                    <p class="text-xl text-white/80 max-w-md">Powerful survey management platform with real-time analytics and insights</p>
                    <div class="mt-12 grid grid-cols-3 gap-6 text-center">
                        <div class="p-4 bg-white/10 rounded-2xl backdrop-blur-sm">
                            <div class="text-3xl font-bold">7</div>
                            <div class="text-sm text-white/70">Question Types</div>
                        </div>
                        <div class="p-4 bg-white/10 rounded-2xl backdrop-blur-sm">
                            <div class="text-3xl font-bold">📊</div>
                            <div class="text-sm text-white/70">Analytics</div>
                        </div>
                        <div class="p-4 bg-white/10 rounded-2xl backdrop-blur-sm">
                            <div class="text-3xl font-bold">🔒</div>
                            <div class="text-sm text-white/70">Secure</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right side - 2FA form -->
        <div class="flex-1 flex items-center justify-center p-8 bg-gray-50 dark:bg-gray-900">
            <div class="w-full max-w-md">
                <div class="text-center mb-8 lg:hidden">
                    <div class="text-4xl mb-3">📊</div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Survey Pulse</h1>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 border border-gray-200 dark:border-gray-700">
                    <div class="text-center">
                        <div class="text-4xl mb-4">🔐</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Two-Factor Authentication</h2>
                        <p class="text-gray-500 dark:text-gray-400 mt-2">Enter the verification code sent to your email</p>
                    </div>

                    <form @submit.prevent="handleSubmit" class="mt-8 space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 text-center">
                                Verification Code
                            </label>
                            <div class="flex justify-center gap-2">
                                <input
                                    v-for="(digit, index) in 6"
                                    :key="index"
                                    :ref="el => { if (el) digitInputs[index] = el }"
                                    v-model="digits[index]"
                                    type="text"
                                    maxlength="1"
                                    inputmode="numeric"
                                    pattern="[0-9]"
                                    autocomplete="one-time-code"
                                    @input="onDigitInput(index, $event)"
                                    @keydown.backspace="onDigitBackspace(index, $event)"
                                    @keydown.delete="onDigitBackspace(index, $event)"
                                    @paste="onPaste"
                                    class="w-12 h-14 text-center text-xl font-bold border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
                                >
                            </div>
                        </div>

                        <div v-if="email" class="text-center text-sm text-gray-500 dark:text-gray-400">
                            Code sent to <span class="font-medium text-gray-700 dark:text-gray-300">{{ email }}</span>
                        </div>

                        <div v-if="error" class="p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl text-sm text-red-600 dark:text-red-400 text-center">
                            {{ error }}
                        </div>

                        <button type="submit" :disabled="loading || digits.some(d => !d)"
                            class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-xl transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-indigo-500/25 hover:shadow-xl hover:shadow-indigo-500/30">
                            <span v-if="loading" class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                Verifying...
                            </span>
                            <span v-else>Verify</span>
                        </button>
                    </form>

                    <div class="mt-6 text-center">
                        <router-link to="/login" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 font-medium">
                            ← Back to login
                        </router-link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, nextTick } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();

const email = ref(route.query.email || '');
const loading = ref(false);
const error = ref('');
const digits = reactive(Array(6).fill(''));
const digitInputs = ref([]);

onMounted(() => {
    nextTick(() => {
        digitInputs.value[0]?.focus();
    });
});

function onDigitInput(index, event) {
    const value = event.target.value;
    digits[index] = value.replace(/[^0-9]/g, '').slice(0, 1);
    if (digits[index] && index < 5) {
        digitInputs.value[index + 1]?.focus();
    }
}

function onDigitBackspace(index, event) {
    if (!digits[index] && index > 0) {
        digitInputs.value[index - 1]?.focus();
    }
}

function onPaste(event) {
    event.preventDefault();
    const pasted = (event.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 6);
    for (let i = 0; i < 6; i++) {
        digits[i] = pasted[i] || '';
    }
    const nextEmpty = digits.findIndex(d => !d);
    const focusIndex = nextEmpty === -1 ? 5 : nextEmpty;
    nextTick(() => {
        digitInputs.value[focusIndex]?.focus();
    });
}

async function handleSubmit() {
    const code = digits.join('');
    if (code.length !== 6) return;

    loading.value = true;
    error.value = '';

    try {
        await authStore.verifyTwoFactor(code);
        window.__toast?.('Verification successful!', 'success');
        router.push('/dashboard');
    } catch (e) {
        error.value = e.response?.data?.message || 'Invalid verification code. Please try again.';
        digits.fill('');
        nextTick(() => {
            digitInputs.value[0]?.focus();
        });
    } finally {
        loading.value = false;
    }
}
</script>
