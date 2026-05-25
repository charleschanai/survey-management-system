<template>
    <div :class="['min-h-screen transition-colors duration-300', darkMode ? 'dark bg-gray-900' : 'bg-gray-50']">
        <template v-if="isAuthPage">
            <router-view />
            <Toast />
        </template>

        <template v-else>
            <aside :class="['fixed inset-y-0 left-0 z-30 w-64 transform transition-all duration-300 ease-in-out',
                darkMode ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                'border-r shadow-lg',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']">
                <div class="flex items-center justify-between h-16 px-6 border-b" :class="darkMode ? 'border-gray-700' : 'border-gray-200'">
                    <h1 class="text-xl font-bold bg-gradient-to-r from-indigo-400 to-purple-500 bg-clip-text text-transparent">
                        Survey Pulse
                    </h1>
                    <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <nav class="mt-4 px-3 space-y-1 overflow-y-auto" style="max-height: calc(100vh - 200px);">
                    <p v-if="navSections.length > 0" v-for="section in navSections" :key="section.label">
                        <p v-if="section.label" class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ section.label }}</p>
                        <router-link v-for="item in section.items" :key="item.path" :to="item.path"
                            :class="['flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 mb-0.5',
                                isActive(item.path)
                                    ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300 shadow-sm'
                                    : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700/50']">
                            <span class="mr-3 text-lg">{{ item.icon }}</span>
                            {{ item.label }}
                        </router-link>
                    </p>
                </nav>

                <div class="absolute bottom-0 left-0 right-0 p-4 border-t" :class="darkMode ? 'border-gray-700' : 'border-gray-200'">
                    <div class="flex items-center space-x-3 px-4 py-3 rounded-xl" :class="darkMode ? 'bg-gray-700/50' : 'bg-gray-100'">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold text-sm">
                            {{ authStore.user?.name?.charAt(0)?.toUpperCase() }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate" :class="darkMode ? 'text-gray-200' : 'text-gray-900'">{{ authStore.user?.name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ authStore.user?.role }}</p>
                        </div>
                    </div>
                </div>
            </aside>

            <div v-if="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-20 lg:hidden"></div>

            <div class="lg:pl-64 flex flex-col min-h-screen">
                <header :class="['sticky top-0 z-10 h-16 border-b transition-colors duration-300',
                    darkMode ? 'bg-gray-800/80 border-gray-700 backdrop-blur-lg' : 'bg-white/80 border-gray-200 backdrop-blur-lg']">
                    <div class="flex items-center justify-between h-full px-4 sm:px-6">
                        <div class="flex items-center space-x-3">
                            <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </button>
                            <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                                <span class="font-medium text-gray-900 dark:text-gray-200">{{ currentPageTitle }}</span>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <button @click="toggleDarkMode"
                                class="p-2 rounded-lg transition-colors duration-200"
                                :class="darkMode ? 'bg-gray-700 text-yellow-400 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                                <svg v-if="darkMode" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <svg v-else class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/></svg>
                            </button>

                            <button @click="handleLogout"
                                class="flex items-center space-x-2 px-4 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/30 transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span class="hidden sm:inline">Logout</span>
                            </button>
                        </div>
                    </div>
                </header>

                <main class="flex-1">
                    <router-view v-slot="{ Component }">
                        <transition name="page" mode="out-in">
                            <component :is="Component" />
                        </transition>
                    </router-view>
                </main>
            </div>
            <Toast />
        </template>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from './stores/auth';
import Toast from './components/Toast.vue';

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();

const sidebarOpen = ref(false);
const darkMode = ref(localStorage.getItem('theme') === 'dark');

const isAuthPage = computed(() => {
    return ['login', 'register', 'forgot-password', 'reset-password'].includes(route.name);
});

const currentPageTitle = computed(() => {
    const titles = {
        'dashboard': authStore.isSurveyer ? 'Surveyer Dashboard' : 'Dashboard',
        'surveys.available': 'Available Surveys',
        'surveys.show': 'Take Survey',
        'surveyer.surveys.create': 'Create Survey',
        'surveyer.surveys.edit': 'Edit Survey',
        'user.responses.index': 'My Responses',
        'user.responses.show': 'Response Details',
        'surveyer.responses.index': 'All Responses',
        'surveyer.responses.show': 'Response Details',
        'surveyer.reports.index': 'Reports',
        'surveyer.reports.show': 'Report Details',
        'profile': 'Profile Settings',
        'admin.users': 'User Management',
        'admin.surveys': 'All Surveys',
    };
    return titles[route.name] || 'Survey Pulse';
});

const navSections = computed(() => {
    const sections = [];

    const mainItems = [{ path: '/dashboard', label: 'Dashboard', icon: '📊' }];

    if (authStore.isUser && !authStore.isAdmin) {
        sections.push({
            label: '',
            items: [
                ...mainItems,
                { path: '/surveys', label: 'Available Surveys', icon: '📋' },
                { path: '/responses', label: 'My Responses', icon: '📝' },
            ],
        });
    }

    if (authStore.isSurveyer) {
        sections.push({
            label: 'Surveyer',
            items: [
                ...(authStore.isAdmin ? mainItems : []),
                { path: '/surveyer/surveys/create', label: 'Create Survey', icon: '✨' },
                { path: '/surveyer/responses', label: 'Responses', icon: '📨' },
                { path: '/surveyer/reports', label: 'Reports', icon: '📈' },
            ],
        });
    }

    if (authStore.isAdmin) {
        sections.push({
            label: 'Admin',
            items: [
                { path: '/admin/users', label: 'Users', icon: '👥' },
                { path: '/admin/surveys', label: 'All Surveys', icon: '📋' },
            ],
        });
    }

    sections.push({
        label: '',
        items: [{ path: '/profile', label: 'Profile', icon: '👤' }],
    });

    return sections;
});

function isActive(path) {
    return route.path === path || (path !== '/dashboard' && route.path.startsWith(path));
}

function toggleDarkMode() {
    darkMode.value = !darkMode.value;
    localStorage.setItem('theme', darkMode.value ? 'dark' : 'light');
}

watch(darkMode, (val) => {
    document.documentElement.classList.toggle('dark', val);
}, { immediate: true });

function handleLogout() {
    authStore.user = null;
    window.location.href = '/logout';
}
</script>

<style>
.page-enter-active, .page-leave-active {
    transition: all 0.3s ease;
}
.page-enter-from {
    opacity: 0;
    transform: translateY(10px);
}
.page-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}
</style>
