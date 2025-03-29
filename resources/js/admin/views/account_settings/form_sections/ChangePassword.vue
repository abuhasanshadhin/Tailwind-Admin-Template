<template>
    <form @submit.prevent="submit" method="post">
        <vInput
            label="Current Password"
            v-model="form.current_password"
            model-key="form.current_password"
            required
        />
        <vInput
            label="New Password"
            v-model="form.new_password"
            model-key="form.new_password"
            required
        />
        <vInput
            label="Confirm Password"
            v-model="form.confirm_password"
            model-key="form.confirm_password"
            required
        />
        <vButton
            type="submit"
            text="Update"
            :icon="['fas', 'save']"
            :loading="processing"
        />
    </form>
</template>

<script>
import validation from "../../../mixins/validation";
import vInput from "../../../components/vInput.vue";
import vButton from "../../../components/vButton.vue";
import { logout } from "../../../_helpers";

export default {
    components: {
        vInput,
        vButton,
    },

    mixins: [validation],

    data() {
        return {
            form: {
                current_password: "",
                new_password: "",
                confirm_password: "",
            },
            processing: false,
        };
    },

    methods: {
        submit() {
            this.$validate().then(async (success) => {
                if (!success) return;
                this.processing = true;

                const { data } = await this.$http(
                    "put",
                    "/admin/update_password",
                    this.form
                );

                this.processing = false;

                if (data) {
                    setTimeout(() => {
                        logout();
                    }, 1000);
                }
            });
        },
    },

    validators: {
        "form.current_password": function (value) {
            return this.$validator(value).required();
        },
        "form.new_password": function (value) {
            return this.$validator(value).required().minLength(8).maxLength(20);
        },
        "form.confirm_password": function (value) {
            return this.$validator(value)
                .required()
                .match(this.form.new_password);
        },
    },
};
</script>
