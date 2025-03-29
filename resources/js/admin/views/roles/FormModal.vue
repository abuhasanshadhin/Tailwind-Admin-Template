<template>
    <Modal title="Role" ref="modal" @close="onModalClose">
        <form @submit.prevent="submit" method="post">
            <vInput
                label="Role Name"
                v-model="form.name"
                model-key="form.name"
                required
            />

            <div class="space-y-2">
                <div class="text-sm text-gray-700 dark:text-gray-400">
                    Permission <span class="text-red-500">*</span>
                </div>
                <div class="space-y-3">
                    <div
                        v-for="group in permissionGroups"
                        class="flex gap-3 border-b border-b-gray-300 pb-2 dark:border-b-gray-500"
                    >
                        <Checkbox
                            :label="group.name"
                            label-class="font-semibold"
                            v-model="group.isAllChecked"
                            @change="(checked) => toggleGroup(group, checked)"
                            class="min-w-40"
                        />
                        <div class="flex flex-wrap gap-3">
                            <Checkbox
                                v-for="permission in group.permissions"
                                :key="permission.id"
                                :label="permission.display_name"
                                v-model="form.permissions"
                                @change="() => updateGroupStatus(group)"
                                :value="permission.id"
                                class="min-w-18"
                            />
                        </div>
                    </div>
                </div>
                <Error v-if="validation.hasError('form.permissions')">
                    {{ validation.firstError("form.permissions") }}
                </Error>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <vButton
                    type="button"
                    @click.prevent="$refs.modal.close()"
                    text="Cancel"
                    color="white"
                    :icon="['fas', 'undo']"
                />
                <vButton
                    type="submit"
                    :text="form.id ? 'Update' : 'Submit'"
                    :loading="processing"
                    :icon="['fas', 'save']"
                />
            </div>
        </form>
    </Modal>
</template>

<script>
import permission from "../../mixins/permission";
import validation from "../../mixins/validation";
import Modal from "../../components/Modal.vue";
import vInput from "../../components/vInput.vue";
import Checkbox from "../../components/Checkbox.vue";
import Error from "../../components/Error.vue";
import vButton from "../../components/vButton.vue";

const form = {
    name: "",
    permissions: [],
};

export default {
    components: {
        Modal,
        vInput,
        Checkbox,
        Error,
        vButton,
    },

    mixins: [permission, validation],

    props: {
        editableRole: {
            type: [Object, null],
            default: null,
        },
    },

    emits: ["saved"],

    data() {
        return {
            form: { ...form },
            processing: false,
            permissionGroups: [],
        };
    },

    watch: {
        editableRole: function (role) {
            if (role === null) return;
            this.form.id = role.id;
            this.form.name = role.name;
            this.form.permissions = role.permissions.map((x) => x.id);
            this.permissionGroups.forEach(this.updateGroupStatus);
        },
    },

    mounted() {
        this.fetchPermissions();
    },

    methods: {
        submit() {
            this.$validate().then(async (success) => {
                if (!success) return;
                this.processing = true;
                const id = this.form.id || null;
                const method = id ? "put" : "post";
                const url = id ? `/admin/roles/${id}` : "/admin/roles";

                const { data } = await this.$http(method, url, this.form);
                this.processing = false;

                if (data) {
                    this.$refs.modal.close();
                    this.$emit("saved", data);
                }
            });
        },

        toggleGroup(group, checked) {
            if (checked) {
                this.form.permissions = [
                    ...new Set([
                        ...this.form.permissions,
                        ...group.permissions.map((x) => x.id),
                    ]),
                ];
            } else {
                this.form.permissions = this.form.permissions.filter(
                    (permission) => {
                        return !group.permissions
                            .map((x) => x.id)
                            .includes(permission);
                    }
                );
            }
        },

        updateGroupStatus(group) {
            group.isAllChecked = group.permissions.every((permission) => {
                return this.form.permissions.includes(permission.id);
            });
        },

        async fetchPermissions() {
            const { data } = await this.$http("get", "/admin/permissions");
            this.permissionGroups = this.getPermissionGroups(data);
        },

        onModalClose() {
            this.form = { ...form };
            this.permissionGroups.forEach((x) => {
                x.isAllChecked = false;
            });
            this.validation.reset();
        },
    },

    validators: {
        "form.name": function (value) {
            return this.$validator(value).required().maxLength(255);
        },
        "form.permissions": function (value) {
            return this.$validator(value).required();
        },
    },
};
</script>
