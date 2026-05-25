import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import Login from '../views/auth/Login.vue';
import Register from '../views/auth/Register.vue';
import ForgotPassword from '../views/auth/ForgotPassword.vue';
import ResetPassword from '../views/auth/ResetPassword.vue';
import TwoFactorChallenge from '../views/auth/TwoFactorChallenge.vue';
import PublicSurvey from '../views/surveys/PublicSurvey.vue';
import Dashboard from '../views/Dashboard.vue';
import AvailableSurveys from '../views/surveys/AvailableSurveys.vue';
import TakeSurvey from '../views/surveys/TakeSurvey.vue';
import CreateSurvey from '../views/surveys/CreateSurvey.vue';
import EditSurvey from '../views/surveys/EditSurvey.vue';
import UserResponses from '../views/responses/UserResponses.vue';
import UserResponseDetail from '../views/responses/UserResponseDetail.vue';
import SurveyerResponses from '../views/responses/SurveyerResponses.vue';
import SurveyerResponseDetail from '../views/responses/SurveyerResponseDetail.vue';
import ReportsIndex from '../views/reports/ReportsIndex.vue';
import ReportDetail from '../views/reports/ReportDetail.vue';
import Profile from '../views/Profile.vue';
import AdminUsers from '../views/admin/AdminUsers.vue';
import AdminSurveys from '../views/admin/AdminSurveys.vue';

const routes = [
    { path: '/login', name: 'login', component: Login, meta: { guest: true } },
    { path: '/register', name: 'register', component: Register, meta: { guest: true } },
    { path: '/forgot-password', name: 'forgot-password', component: ForgotPassword, meta: { guest: true } },
    { path: '/reset-password/:token', name: 'reset-password', component: ResetPassword, meta: { guest: true } },
    { path: '/login/2fa', name: 'login.2fa', component: TwoFactorChallenge, meta: { guest: true } },
    { path: '/public/surveys/:uuid', name: 'public.surveys.show', component: PublicSurvey, meta: { guest: true } },
    { path: '/', redirect: '/dashboard' },
    {
        path: '/dashboard',
        name: 'dashboard',
        component: Dashboard,
        meta: { auth: true },
    },
    {
        path: '/surveys',
        name: 'surveys.available',
        component: AvailableSurveys,
        meta: { auth: true, role: 'user' },
    },
    {
        path: '/surveys/:id',
        name: 'surveys.show',
        component: TakeSurvey,
        meta: { auth: true, role: 'user' },
    },
    {
        path: '/surveyer/surveys/create',
        name: 'surveyer.surveys.create',
        component: CreateSurvey,
        meta: { auth: true, role: 'surveyer' },
    },
    {
        path: '/surveyer/surveys/:id/edit',
        name: 'surveyer.surveys.edit',
        component: EditSurvey,
        meta: { auth: true, role: 'surveyer' },
    },
    {
        path: '/responses',
        name: 'user.responses.index',
        component: UserResponses,
        meta: { auth: true, role: 'user' },
    },
    {
        path: '/responses/:id',
        name: 'user.responses.show',
        component: UserResponseDetail,
        meta: { auth: true },
    },
    {
        path: '/surveyer/responses',
        name: 'surveyer.responses.index',
        component: SurveyerResponses,
        meta: { auth: true, role: 'surveyer' },
    },
    {
        path: '/surveyer/responses/:id',
        name: 'surveyer.responses.show',
        component: SurveyerResponseDetail,
        meta: { auth: true, role: 'surveyer' },
    },
    {
        path: '/surveyer/reports',
        name: 'surveyer.reports.index',
        component: ReportsIndex,
        meta: { auth: true, role: 'surveyer' },
    },
    {
        path: '/surveyer/reports/:id',
        name: 'surveyer.reports.show',
        component: ReportDetail,
        meta: { auth: true, role: 'surveyer' },
    },
    {
        path: '/profile',
        name: 'profile',
        component: Profile,
        meta: { auth: true },
    },
    // Admin routes
    {
        path: '/admin/users',
        name: 'admin.users',
        component: AdminUsers,
        meta: { auth: true, role: 'admin' },
    },
    {
        path: '/admin/surveys',
        name: 'admin.surveys',
        component: AdminSurveys,
        meta: { auth: true, role: 'admin' },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore();

    if (!authStore.user) {
        await authStore.fetchUser();
    }

    const isAuthenticated = authStore.isAuthenticated;
    const isUser = authStore.isUser;
    const isSurveyer = authStore.isSurveyer;
    const isAdmin = authStore.isAdmin;

    if (to.meta.guest && isAuthenticated) {
        return next('/dashboard');
    }

    if (to.meta.auth && !isAuthenticated) {
        return next('/login');
    }

    if (to.meta.role === 'admin' && !isAdmin) {
        return next('/dashboard');
    }
    if (to.meta.role === 'surveyer' && !isSurveyer) {
        return next('/dashboard');
    }
    if (to.meta.role === 'user' && !isUser) {
        return next('/dashboard');
    }

    next();
});

export default router;
