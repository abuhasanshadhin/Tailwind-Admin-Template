<template>
    <Spinner v-if="loading" size="lg" position="center" />
    <form v-else @submit.prevent="submit" method="post">
        <vInput
            label="First Name"
            v-model="form.first_name"
            model-key="form.first_name"
            required
        />
        <vInput
            label="Last Name"
            v-model="form.last_name"
            model-key="form.last_name"
            required
        />
        <vInput
            label="Email"
            v-model="form.email"
            model-key="form.email"
            required
        />
        <vInput
            label="Image"
            model-key="form.image"
            help-text="Maximum file size should be 1MB and image 100x100"
        >
            <Dropzone v-model="form.image" />
        </vInput>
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
import Spinner from "../../../components/Spinner.vue";
import vInput from "../../../components/vInput.vue";
import Dropzone from "../../../components/Dropzone.vue";
import vButton from "../../../components/vButton.vue";

export default {
    components: {
        Spinner,
        vInput,
        Dropzone,
        vButton,
    },

    mixins: [validation],

    data() {
        return {
            form: {
                first_name: "",
                last_name: "",
                email: "",
                image: null,
            },
            loading: false,
            processing: false,
        };
    },

    mounted() {
        this.fetchGeneralInfo();
    },

    methods: {
        submit() {
            this.$validate().then(async (success) => {
                if (!success) return;
                this.processing = true;
                const formData = new FormData();

                Object.keys(this.form).forEach((key) => {
                    if (this.form[key] === null) return;
                    formData.append(key, this.form[key]);
                });

                const { data } = await this.$http(
                    "post",
                    "/admin/account_info/update",
                    formData
                );

                this.processing = false;

                if (data) {
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            });
        },

        async fetchGeneralInfo() {
            this.loading = true;
            const { data } = await this.$http("get", "/admin/account_info");
            this.loading = false;

            if (data) {
                Object.keys(this.form).forEach((key) => {
                    this.form[key] = data[key];
                });
            }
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
        "form.image": function (value) {
            return this.$fileValidator(value, {
                dimensions: { max: [100, 100] },
            });
        },
    },
};
</script>
