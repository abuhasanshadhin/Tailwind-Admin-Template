<template>
    <Modal v-if="role !== null" :title="`${role.name} Permissions`">
        <div class="text-sm space-y-2 dark:text-gray-400">
            <div
                v-for="group in permissionGroups"
                class="flex gap-3 border-b border-b-gray-300 pb-2 dark:border-b-gray-500"
            >
                <div class="min-w-40 font-semibold">
                    {{ group.name }}
                </div>
                <div v-for="permission in group.permissions" class="min-w-18">
                    {{ permission.display_name }}
                </div>
            </div>
        </div>
    </Modal>
</template>

<script>
import Modal from "../../components/Modal.vue";
import permission from "../../mixins/permission";

export default {
    components: {
        Modal,
    },

    mixins: [permission],

    props: {
        role: {
            type: [Object, null],
            default: null,
        },
    },

    computed: {
        permissionGroups() {
            if (this.role === null) return [];
            return this.getPermissionGroups(this.role.permissions);
        },
    },
};
</script>
