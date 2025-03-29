<template>
    <Modal title="Admin" ref="modal" width="700px" @close="onModalClose">
        <form @submit.prevent="submit" method="post">
            <div class="grid grid-cols-12 gap-x-5">
                <vInput
                    label="First Name"
                    v-model="form.first_name"
                    model-key="form.first_name"
                    class="col-span-12 sm:col-span-6"
                    required
                />
                <vInput
                    label="Last Name"
                    v-model="form.last_name"
                    model-key="form.last_name"
                    class="col-span-12 sm:col-span-6"
                    required
                />
                <vInput
                    type="email"
                    label="Email"
                    v-model="form.email"
                    model-key="form.email"
                    class="col-span-12 sm:col-span-6"
                    required
                />
                <vInput
                    type="password"
                    label="Password"
                    v-model="form.password"
                    model-key="form.password"
                    class="col-span-12 sm:col-span-6"
                    :required="!form.id"
                />
                <vInput
                    label="Roles"
                    model-key="form.roles"
                    class="col-span-12"
                    required
                >
                    <Multiselect
                        label="name"
                        :multiple="true"
                        v-model="form.roles"
                        :options="roles"
                        track-by="id"
                    />
                </vInput>
            </div>
            <div class="flex justify-end gap-3 mt-3">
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
import validation from "../../mixins/validation";
import Modal from "../../components/Modal.vue";
import vInput from "../../components/vInput.vue";
import Multiselect from "../../plugins/multiselect";
import vButton from "../../components/vButton.vue";

const form = {
    first_name: "",
    last_name: "",
    email: "",
    password: "",
    roles: [],
};

export default {
    components: {
        Modal,
        vInput,
        Multiselect,
        vButton,
    },

    mixins: [validation],

    props: {
        editableAdmin: {
            type: [Object, null],
            default: null,
        },
    },

    emits: ["saved"],

    data() {
        return {
            form: { ...form },
            processing: false,
            roles: [],
        };
    },

    watch: {
        editableAdmin: function (admin) {
            if (admin === null) return;
            ["id", ...Object.keys(form)].forEach((key) => {
                this.form[key] = admin[key];
            });
        },
    },

    mounted() {
        this.fetchRoles();
    },

    methods: {
        submit() {
            this.$validate().then(async (success) => {
                if (!success) return;
                this.processing = true;
                const id = this.form.id || null;
                const method = id ? "put" : "post";
                const url = id ? `/admin/admins/${id}` : "/admin/admins";

                const { data } = await this.$http(method, url, {
                    ...this.form,
                    roles: this.form.roles.map((x) => x.id),
                });

                this.processing = false;

                if (data) {
                    this.$refs.modal.close();
                    this.$emit("saved", data);
                }
            });
        },

        async fetchRoles() {
            const { data } = await this.$http("get", "/admin/roles");
            this.roles = data;
        },

        onModalClose() {
            this.form = { ...form };
            this.validation.reset();
        },
    },

    validators: {
        "form.first_name": function (value) {
            return this.$validator(value).required().maxLength(255);
        },
        "form.last_name": function (value) {
            return this.$validator(value).required().maxLength(255);
        },
        "form.email": function (value) {
            return this.$validator(value).required().email().maxLength(255);
        },
        "form.password": function (value) {
            if (this.form.id) {
                return value
                    ? this.$validator(value).minLength(8).maxLength(255)
                    : null;
            }
            return this.$validator(value)
                .required()
                .minLength(8)
                .maxLength(255);
        },
        "form.roles": function (value) {
            return this.$validator(value).required();
        },
    },
};
</script>
