<template>
    <div :class="classes.container" class="rounded-xl border">
        <div class="flex items-start gap-3">
            <div :class="classes.icon" class="-mt-0.5">
                <fa :icon="['fas', alertIcon]" />
            </div>
            <div>
                <h4
                    class="mb-1 text-sm font-semibold text-gray-800 dark:text-white/90"
                >
                    {{ type === "success" ? "Success" : "Error" }}
                </h4>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ message }}
                </p>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        type: {
            type: String,
            required: true, // success|error
        },
        message: {
            type: String,
            required: true,
        },
    },

    computed: {
        alertIcon() {
            const icons = {
                success: "check-circle",
                error: "exclamation-circle",
            };

            return icons[this.type] || null;
        },

        classes() {
            const types = {
                success: {
                    container:
                        "border-success-500 bg-success-50 p-4 dark:border-success-500/30 dark:bg-success-500/15",
                    icon: "text-success-500",
                },
                error: {
                    container:
                        "border-error-500 bg-error-50 p-4 dark:border-error-500/30 dark:bg-error-500/15",
                    icon: "text-error-500",
                },
            };

            return types[this.type] || null;
        },
    },
};
</script>
