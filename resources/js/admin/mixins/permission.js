export default {
    methods: {
        getPermissionGroups(permissions) {
            const groups = {};

            permissions.forEach((permission) => {
                const group = permission.group_name;

                if (!groups[group]) {
                    groups[group] = {
                        name: group,
                        isAllChecked: false,
                        permissions: [],
                    };
                }
                groups[group].permissions.push(permission);
            });

            return Object.values(groups);
        },
    },
}