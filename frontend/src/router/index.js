import { createRouter, createWebHistory } from 'vue-router';

import LoginView from '../views/LoginView.vue';
import DashboardView from '../views/DashboardView.vue';
import TaskView from '../views/TaskView.vue';
import HistoryView from '../views/HistoryView.vue';
import ArchivedView from '../views/ArchivedView.vue';

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
        path: '/',
        redirect: '/dashboard'
    },
    {
        path: '/login',
        name: 'login',
        component: LoginView
    },
    {
        path: '/dashboard',
        name: 'dashboard',
        component: DashboardView
    },
    {
        path: '/tasks/new',
        name: 'new-task',
        component: TaskView
    },
    {
        path: '/tasks/:id/edit',
        name: 'edit-task',
        component: TaskView
    },
    {
        path: '/history',
        name: 'history',
        component: HistoryView
    },
    {
        path: '/archived',
        name: 'archived',
        component: ArchivedView
    }
  ]
})

export default router