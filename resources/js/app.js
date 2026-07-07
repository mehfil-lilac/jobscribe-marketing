import './bootstrap';
import '../css/app.css';

import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import { createPinia } from 'pinia';

import App from './App.vue';

// Import views
import LoginView from './views/Auth/Login.vue';
import DashboardLayout from './layouts/DashboardLayout.vue';
import DashboardView from './views/Dashboard/Index.vue';
import RolesView from './views/Roles/Index.vue';
import StaffsView from './views/Staffs/Index.vue';
import DesignationsView from './views/Designations/Index.vue';
import LeadsView from './views/Leads/Index.vue';
import RegionsView from './views/Regions/Index.vue';
import FranchisesView from './views/Franchises/Index.vue';
import FranchiseTrackView from './views/Franchises/Track.vue';
import SettingsView from './views/Settings/Index.vue';

// Define routes
const routes = [
    { path: '/', component: LoginView, name: 'login' },
    { 
        path: '/dashboard', 
        component: DashboardLayout,
        children: [
            { path: '', component: DashboardView, name: 'dashboard' },
            { path: '/leads', component: LeadsView, name: 'leads' },
            { path: '/roles', component: RolesView, name: 'roles' },
            { path: '/staffs', component: StaffsView, name: 'staffs' },
            { path: '/designations', component: DesignationsView, name: 'designations' },
            { path: '/regions', component: RegionsView, name: 'regions' },
            { path: '/franchises', redirect: '/franchises/list' },
            { path: '/franchises/list', component: FranchisesView, name: 'franchises.list' },
            { path: '/franchises/kanban', component: FranchisesView, name: 'franchises.kanban' },
            { path: '/franchises/:id/track', component: FranchiseTrackView, name: 'franchises.track' },
            { path: '/settings', component: SettingsView, name: 'settings' },
        ]
    },
];

// Create router instance
const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Create Pinia store
const pinia = createPinia();

// Mount Vue app
const app = createApp(App);
app.use(router);
app.use(pinia);
app.mount('#app');
