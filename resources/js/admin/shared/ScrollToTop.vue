<template>
    <button
        v-if="isVisible"
        type="button"
        @click.prevent="scrollToTop"
        class="fixed bottom-5 right-10 bg-secondary text-white h-12 w-12 rounded-full shadow-lg hover:bg-primary cursor-pointer transition"
    >
        <fa :icon="['fa', 'arrow-up']" />
    </button>
</template>

<script>
export default {
    data() {
        return {
            isVisible: false,
            contentAreaEl: null,
        };
    },

    mounted() {
        this.contentAreaEl = document.querySelector("#content__area");

        this.contentAreaEl.addEventListener("scroll", (e) => {
            this.isVisible = e.target.scrollTop > 200;
        });
    },

    methods: {
        scrollToTop() {
            this.contentAreaEl.scrollTo({
                top: 0,
                behavior: "smooth",
            });
        },
    },
};
</script>
