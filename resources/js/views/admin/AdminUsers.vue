<template>
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 mb-8">
            <div class="relative z-10">
                <h1 class="text-2xl font-bold text-white">User Management 👥</h1>
                <p class="mt-2 text-white/80">Manage all system users</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">All Users ({{ pagination?.total || 0 }})</h2>
            </div>

            <div v-if="loading" class="p-6 space-y-4">
                <div v-for="i in 5" :key="i" class="animate-pulse h-14 bg-gray-100 dark:bg-gray-700 rounded-xl"></div>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800/50">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Surveys</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Responses</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Joined</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold text-xs">{{ user.name.charAt(0) }}</div>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ user.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ user.email }}</td>
                            <td class="px-6 py-4">
                                <span :class="roleBadgeClass(user.role)" class="px-3 py-1 rounded-full text-xs font-medium">{{ user.role }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ user.surveys_count }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ user.responses_count }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ new Date(user.created_at).toLocaleDateString() }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <select v-if="user.id !== currentUserId" v-model="user.role" @change="updateRole(user)" :disabled="updating === user.id"
                                    class="text-xs px-2 py-1 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                    <option value="user">User</option>
                                    <option value="surveyer">Surveyer</option>
                                    <option value="admin">Admin</option>
                                </select>
                                <button v-if="user.id !== currentUserId" @click="deleteUser(user)" :disabled="updating === user.id"
                                    class="text-xs px-3 py-1.5 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition font-medium">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination v-if="pagination" :pagination="pagination" @page-change="loadUsers" />
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useAuthStore } from '../../stores/auth';
import api from '../../api/axios';
import Pagination from '../../components/Pagination.vue';

const authStore = useAuthStore();
const users = ref([]);
const loading = ref(true);
const updating = ref(null);
const currentUserId = ref(authStore.user?.id);
const pagination = ref(null);

function roleBadgeClass(role) {
    return role === 'admin' ? 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300'
        : role === 'surveyer' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300'
        : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300';
}

async function loadUsers(page = 1) {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/users', { params: { page } });
        if (data.data) {
            users.value = data.data;
            pagination.value = {
                currentPage: data.current_page,
                lastPage: data.last_page,
                total: data.total,
                perPage: data.per_page,
            };
        } else {
            users.value = data.users || data;
        }
    } finally {
        loading.value = false;
    }
}

async function updateRole(user) {
    updating.value = user.id;
    try {
        await api.put(`/admin/users/${user.id}`, { role: user.role });
        window.__toast?.('User role updated.', 'success');
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to update role.', 'error');
    } finally {
        updating.value = null;
    }
}

async function deleteUser(user) {
    if (!confirm(`Delete user ${user.name}? This action cannot be undone.`)) return;
    updating.value = user.id;
    try {
        await api.delete(`/admin/users/${user.id}`);
        users.value = users.value.filter(u => u.id !== user.id);
        window.__toast?.('User deleted.', 'success');
    } catch (e) {
        window.__toast?.(e.response?.data?.message || 'Failed to delete user.', 'error');
    } finally {
        updating.value = null;
    }
}

onMounted(() => loadUsers());
</script>
