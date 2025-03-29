<template>
    <PageView
        :breadcrumb="[{ name: 'Manage Admin' }, { name: 'Admin List' }]"
        :buttons="[
            {
                text: 'Add Admin',
                icon: ['fas', 'plus'],
                handler: () => (isShowFormModal = true),
                permission: 'admins.add',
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
            :rows="admins"
        />
    </PageView>

    <FormModal
        v-model="isShowFormModal"
        :editableAdmin="editableAdmin"
        @saved="$refetchData(fetchAdmins)"
    />
</template>

<script>
import Swal from "sweetalert2";
import { deepCopy } from "../../_helpers";
import PageView from "../../components/PageView.vue";
import DataTable from "../../components/DataTable.vue";
import FormModal from "./FormModal.vue";

export default {
    components: {
        PageView,
        DataTable,
        FormModal,
    },

    data() {
        return {
            table: {
                headers: [
                    {
                        name: "Name",
                        value: ({ first_name, last_name }) => {
                            return `${first_name} ${last_name}`;
                        },
                    },
                    { name: "Email", value: "email" },
                    {
                        name: "Roles",
                        value: ({ roles }) => {
                            return roles.map((x) => x.name).join(", ");
                        },
                    },
                ],
                term: this.$urlQuery("term"),
                actions: [
                    {
                        color: "primary",
                        icon: ["fas", "edit"],
                        handler: this.edit,
                        permission: "admins.edit",
                    },
                    {
                        color: "red",
                        icon: ["fas", "trash"],
                        handler: this.delete,
                        permission: "admins.delete",
                    },
                ],
            },
            loading: false,
            admins: [],
            isShowFormModal: false,
            editableAdmin: null,
        };
    },

    mounted() {
        this.$fetchData((query) => {
            this.fetchAdmins(query);
        });
    },

    methods: {
        async delete(admin) {
            const { isConfirmed } = await Swal.fire({
                icon: "question",
                text: "If you remove this admin won't be able to revert it. Do you want to continue?",
                showCancelButton: true,
                confirmButtonText: "Yes, remove",
            });

            if (isConfirmed) {
                const { data } = await this.$http(
                    "delete",
                    `/admin/admins/${admin.id}`
                );

                if (data) {
                    this.$refetchData(this.fetchAdmins);
                }
            }
        },

        edit(admin) {
            this.editableAdmin = deepCopy(admin);
            this.isShowFormModal = true;
        },

        async fetchAdmins(params = {}) {
            this.loading = true;
            const { data } = await this.$http("get", "/admin/admins", {
                params,
            });
            if (data) this.admins = data;
            this.loading = false;
        },
    },
};
</script>
