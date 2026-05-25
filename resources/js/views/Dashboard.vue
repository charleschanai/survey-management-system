<template>
    <UserDashboard v-if="authStore.isUser" />
    <SurveyerDashboard v-else-if="authStore.isSurveyer" />
</template>

<script setup>
import { useAuthStore } from '../stores/auth';
import UserDashboard from './UserDashboard.vue';
import SurveyerDashboard from './SurveyerDashboard.vue';

const authStore = useAuthStore();
</script>
