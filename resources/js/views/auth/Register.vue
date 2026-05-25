<template>
    <div class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 relative overflow-hidden">
            <div class="absolute inset-0 bg-black/20"></div>
            <div class="relative z-10 flex flex-col justify-center items-center w-full p-12 text-white">
                <div class="text-center">
                    <div class="text-6xl mb-6">🚀</div>
                    <h1 class="text-4xl font-bold mb-4">Join Survey Pulse</h1>
                    <p class="text-xl text-white/80 max-w-md">Start creating powerful surveys and collecting valuable insights today</p>
                    <div class="mt-12 space-y-4">
                        <div class="flex items-center space-x-4 bg-white/10 p-4 rounded-2xl backdrop-blur-sm">
                            <span class="text-2xl">📋</span>
                            <div class="text-left"><div class="font-medium">Create Surveys</div><div class="text-sm text-white/70">Drag-and-drop builder</div></div>
                        </div>
                        <div class="flex items-center space-x-4 bg-white/10 p-4 rounded-2xl backdrop-blur-sm">
                            <span class="text-2xl">📊</span>
                            <div class="text-left"><div class="font-medium">Analytics</div><div class="text-sm text-white/70">Real-time insights</div></div>
                        </div>
                        <div class="flex items-center space-x-4 bg-white/10 p-4 rounded-2xl backdrop-blur-sm">
                            <span class="text-2xl">🤝</span>
                            <div class="text-left"><div class="font-medium">Feedback</div><div class="text-sm text-white/70">Review & respond</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 flex items-center justify-center p-8 bg-gray-50 dark:bg-gray-900">
            <div class="w-full max-w-md">
                <div class="text-center mb-8 lg:hidden">
                    <div class="text-4xl mb-3">🚀</div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Create Account</h1>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 border border-gray-200 dark:border-gray-700">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Get started</h2>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">Create your account</p>

                    <form @submit.prevent="handleRegister" class="mt-8 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name</label>
                            <input v-model="form.name" type="text" required
                                class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                            <input v-model="form.email" type="email" required
                                class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                                <input v-model="form.password" type="password" required minlength="8"
                                    class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm</label>
                                <input v-model="form.password_confirmation" type="password" required
                                    class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">I want to</label>
                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" @click="form.role = 'user'"
                                    :class="['p-4 rounded-xl border-2 text-center transition-all duration-200',
                                        form.role === 'user'
                                            ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/30 dark:border-indigo-400'
                                            : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500']">
                                    <div class="text-3xl mb-1">📋</div>
                                    <div class="font-medium text-sm text-gray-900 dark:text-white">Take Surveys</div>
                                    <div class="text-xs text-gray-500">Respondent</div>
                                </button>
                                <button type="button" @click="form.role = 'surveyer'"
                                    :class="['p-4 rounded-xl border-2 text-center transition-all duration-200',
                                        form.role === 'surveyer'
                                            ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/30 dark:border-indigo-400'
                                            : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500']">
                                    <div class="text-3xl mb-1">📊</div>
                                    <div class="font-medium text-sm text-gray-900 dark:text-white">Create Surveys</div>
                                    <div class="text-xs text-gray-500">Survey Creator</div>
                                </button>
                            </div>
                        </div>

                        <button type="submit" :disabled="loading"
                            class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-xl transition-all duration-200 disabled:opacity-50 shadow-lg shadow-indigo-500/25 hover:shadow-xl">
                            <span v-if="loading" class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                </svg>
                                Creating account...
                            </span>
                            <span v-else>Create Account</span>
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
                        Already have an account?
                        <router-link to="/login" class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 font-medium">Sign in</router-link>
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';

const router = useRouter();
const authStore = useAuthStore();
const loading = ref(false);
const form = reactive({
    name: '', email: '', password: '', password_confirmation: '', role: 'user',
});

async function handleRegister() {
    loading.value = true;
    try {
        await authStore.register(form);
        window.__toast?.('Account created successfully!', 'success');
        router.push('/dashboard');
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Registration failed.', 'error');
    } finally {
        loading.value = false;
    }
}
</script>
