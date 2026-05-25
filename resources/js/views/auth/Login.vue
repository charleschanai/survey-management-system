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

        <!-- Right side - login form -->
        <div class="flex-1 flex items-center justify-center p-8 bg-gray-50 dark:bg-gray-900">
            <div class="w-full max-w-md">
                <div class="text-center mb-8 lg:hidden">
                    <div class="text-4xl mb-3">📊</div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Survey Pulse</h1>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 border border-gray-200 dark:border-gray-700">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Welcome back</h2>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">Sign in to your account</p>

                    <form @submit.prevent="handleLogin" class="mt-8 space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">📧</span>
                                <input v-model="form.email" type="email" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">🔒</span>
                                <input v-model="form.password" :type="showPassword ? 'text' : 'password'" required
                                    class="block w-full pl-10 pr-12 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                                <button type="button" @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                    {{ showPassword ? '👁' : '👁‍🗨' }}
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input v-model="form.remember" type="checkbox"
                                    class="rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Remember me</span>
                            </label>
                            <router-link to="/forgot-password" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                                Forgot password?
                            </router-link>
                        </div>

                        <button type="submit" :disabled="loading"
                            class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-xl transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-indigo-500/25 hover:shadow-xl hover:shadow-indigo-500/30">
                            <span v-if="loading" class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                Signing in...
                            </span>
                            <span v-else>Sign in</span>
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
                        Don't have an account?
                        <router-link to="/register" class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 font-medium">
                            Create one
                        </router-link>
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
const showPassword = ref(false);
const loading = ref(false);

const form = reactive({
    email: '',
    password: '',
    remember: false,
});

async function handleLogin() {
    loading.value = true;
    try {
        const data = await authStore.login(form);
        if (data.requires_2fa) {
            router.push(`/login/2fa?email=${encodeURIComponent(form.email)}`);
            return;
        }
        window.__toast?.('Login successful! Welcome back.', 'success');
        router.push('/dashboard');
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Login failed. Please try again.', 'error');
    } finally {
        loading.value = false;
    }
}
</script>
