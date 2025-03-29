import { logout } from './_helpers';

export default [
    {
        name: 'Menu',
        items: [
            {
                name: 'Manage Admin',
                icon: ['fas', 'user-alt'],
                children: [
                    {
                        name: 'Role List',
                        icon: ['fas', 'users-cog'],
                        link: { name: 'roles' },
                        permission: 'roles.view',
                    },
                    {
                        name: 'Admin List',
                        icon: ['fas', 'users'],
                        link: { name: 'admins' },
                        permission: 'admins.view',
                    },
                ],
            },
            {
                name: 'Logout',
                icon: ['fas', 'sign-out-alt'],
                handler: logout,
            },
        ],
    },
];