<template>
    <div v-if="sizeClasses" :class="[sizeClasses.container, positionClasses]">
        <div
            :class="sizeClasses.spinner"
            class="animate-spin rounded-full border-solid border-primary border-t-transparent"
        ></div>
    </div>
</template>

<script>
export default {
    props: {
        size: {
            type: String, // full|sm|lg
            default: "sm",
        },
        position: {
            type: String,
            default: "", // center
        },
    },

    computed: {
        sizeClasses() {
            const sizes = {
                full: {
                    container:
                        "fixed left-0 top-0 z-999999 flex h-screen w-screen items-center justify-center bg-white dark:bg-black",
                    spinner: "h-16 w-16 border-4",
                },
                lg: { container: "", spinner: "h-12 w-12 border-2" },
                md: { container: "", spinner: "h-8 w-8 border-2" },
                sm: { container: "", spinner: "h-4 w-4 border-2" },
            };

            return sizes[this.size] || null;
        },
        positionClasses() {
            const positions = {
                center: "flex justify-center items-center min-h-[60vh]",
            };

            return positions[this.position] || null;
        },
    },
};
</script>
