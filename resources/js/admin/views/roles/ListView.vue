<template>
    <PageView
        :breadcrumb="[{ name: 'Manage Admin' }, { name: 'Role List' }]"
        :buttons="[
            {
                text: 'Add Role',
                icon: ['fas', 'plus'],
                handler: () => (isShowFormModal = true),
                permission: 'roles.add',
            },
        ]"
    >
        <DataTable
            :headers="table.headers"
            :loading="loading"
            text-align="center"
            :show-pagination="false"
            v-model:term="table.term"
            @updated="$updateUrlQuery"
            :actions="table.actions"
            :rows="roles"
        >
            <template #td:permission="{ item }">
                <template v-if="item.name === 'Super Admin'">All</template>
                <button
                    v-else
                    type="button"
                    @click.prevent="view(item)"
                    class="text-xs text-blue-500 font-semibold cursor-pointer"
                >
                    View
                </button>
            </template>
        </DataTable>
    </PageView>

    <FormModal
        v-model="isShowFormModal"
        :editableRole="editableRole"
        @saved="$refetchData(fetchRoles)"
    />

    <ViewModal v-model="isShowViewModal" :role="viewableRole" />
</template>

<script>
import Swal from "sweetalert2";
import { deepCopy } from "../../_helpers";
import PageView from "../../components/PageView.vue";
import DataTable from "../../components/DataTable.vue";
import FormModal from "./FormModal.vue";
import ViewModal from "./ViewModal.vue";

export default {
    name: "RoleListView",

    components: {
        PageView,
        DataTable,
        FormModal,
        ViewModal,
    },

    data() {
        return {
            table: {
                headers: [
                    { name: "Role Name", value: "name" },
                    { name: "Permission", value: "permission" },
                    { name: "Users", value: "users_count" },
                ],
                term: this.$urlQuery("term"),
                actions: [
                    {
                        color: "primary",
                        icon: ["fas", "edit"],
                        show: (role) => role.name !== "Super Admin",
                        handler: this.edit,
                        permission: "roles.edit",
                    },
                    {
                        color: "red",
                        icon: ["fas", "trash"],
                        show: (role) => role.name !== "Super Admin",
                        handler: this.delete,
                        permission: "roles.delete",
                    },
                ],
            },
            loading: false,
            roles: [],
            isShowFormModal: false,
            isShowViewModal: false,
            editableRole: null,
            viewableRole: null,
        };
    },

    mounted() {
        this.$fetchData((query) => {
            this.fetchRoles(query);
        });
    },

    methods: {
        async delete(role) {
            const { isConfirmed } = await Swal.fire({
                icon: "question",
                text: "If you remove this role won't be able to revert it. Do you want to continue?",
                showCancelButton: true,
                confirmButtonText: "Yes, remove",
            });

            if (isConfirmed) {
                const { data } = await this.$http(
                    "delete",
                    `/admin/roles/${role.id}`
                );

                if (data) {
                    this.$refetchData(this.fetchRoles);
                }
            }
        },

        edit(role) {
            this.editableRole = deepCopy(role);
            this.isShowFormModal = true;
        },

        view(role) {
            this.viewableRole = role;
            this.isShowViewModal = true;
        },

        async fetchRoles(params = {}) {
            this.loading = true;
            const { data } = await this.$http("get", "/admin/roles", {
                params: {
                    ...params,
                    with_permissions: true,
                    with_users_count: true,
                },
            });
            if (data) this.roles = data;
            this.loading = false;
        },
    },
};
</script>
