import { createRouter, createWebHistory } from "vue-router";
import { adminCan } from "../_helpers";
import toast from '../plugins/izitoast';

const router = createRouter({
    history: createWebHistory('admin/app'),
    routes: [
        {
            path: '/',
            component: () => import('../views/HomeView.vue'),
            name: 'home',
        },
        {
            path: '/roles',
            component: () => import('../views/roles/ListView.vue'),
            name: 'roles',
            meta: {
                permission: 'roles.view',
            },
        },
        {
            path: '/admins',
            component: () => import('../views/admins/ListView.vue'),
            name: 'admins',
            meta: {
                permission: 'admins.view',
            },
        },
        {
            path: '/account-settings',
            component: () => import('../views/account_settings/FormView.vue'),
            name: 'account_settings.form',
        }
    ],
});

router.beforeEach(({ meta: { permission } }) => {
    if (permission && !adminCan(permission)) {
        toast.error({ message: 'User does not have the right permissions.' });
        return { name: 'home' };
    }
});

export default router;