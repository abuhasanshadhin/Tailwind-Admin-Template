<template>
    <div class="flex justify-end">
        <ul class="bg-white rounded">
            <li class="inline-block">
                <span
                    class="rounded-l rounded-sm border border-gray-100 px-3 py-2 cursor-not-allowed no-underline text-gray-600 h-10"
                    v-if="isInFirstPage"
                >
                    &laquo;
                </span>
                <a
                    v-else
                    href="#"
                    @click.prevent="onClickFirstPage"
                    class="rounded-l rounded-sm border-t border-b border-l border-gray-100 px-3 py-2 text-gray-600 hover:bg-gray-100 no-underline"
                    role="button"
                    rel="prev"
                >
                    &laquo;
                </a>
            </li>

            <li class="inline-block">
                <button
                    type="button"
                    @click="onClickPreviousPage"
                    :disabled="isInFirstPage"
                    aria-label="Go to previous page"
                    class="rounded-sm border border-gray-100 px-3 py-2 hover:bg-gray-100 text-gray-600 no-underline mx-2 text-sm"
                    :class="{
                        'cursor-not-allowed': isInFirstPage,
                        'cursor-pointer': !isInFirstPage,
                    }"
                >
                    Previous
                </button>
            </li>

            <li v-for="page in pages" :key="page.name" class="inline-block">
                <span
                    v-if="isPageActive(page.name)"
                    class="rounded-sm border border-blue-100 px-3 py-2 bg-blue-100 no-underline text-blue-500 cursor-not-allowed mx-2"
                >
                    {{ page.name }}
                </span>
                <a
                    v-else
                    href="#"
                    @click.prevent="onClickPage(page.name)"
                    class="rounded-sm border border-gray-100 px-3 py-2 hover:bg-gray-100 text-gray-600 no-underline mx-2"
                    role="button"
                >
                    {{ page.name }}
                </a>
            </li>

            <li class="inline-block">
                <button
                    type="button"
                    @click="onClickNextPage"
                    :disabled="isInLastPage"
                    aria-label="Go to next page"
                    class="rounded-sm border border-gray-100 px-3 py-2 hover:bg-gray-100 text-gray-600 no-underline mx-2 text-sm"
                    :class="{
                        'cursor-not-allowed': isInLastPage,
                        'cursor-pointer': !isInLastPage,
                    }"
                >
                    Next
                </button>
            </li>

            <li class="inline-block">
                <a
                    v-if="!isInLastPage"
                    href="#"
                    @click.prevent="onClickLastPage"
                    class="rounded-r rounded-sm border border-gray-100 px-3 py-2 hover:bg-gray-100 text-gray-600 no-underline"
                    rel="next"
                    role="button"
                >
                    &raquo;
                </a>
                <span
                    v-else
                    class="rounded-r rounded-sm border border-gray-100 px-3 py-2 hover:bg-gray-100 text-gray-600 no-underline cursor-not-allowed"
                >
                    &raquo;
                </span>
            </li>
        </ul>
    </div>
</template>

<script>
export default {
    props: {
        maxVisibleButtons: {
            type: Number,
            default: 3,
        },
        total: {
            type: Number,
            required: true,
        },
        perPage: {
            type: Number,
            required: true,
        },
        currentPage: {
            type: Number,
            required: true,
        },
        hasMorePages: {
            type: Boolean,
            default: true,
        },
    },

    emits: ["change:page"],

    computed: {
        totalPages() {
            return Math.ceil(this.total / this.perPage);
        },
        startPage() {
            if (this.currentPage === 1) {
                return 1;
            }
            if (this.currentPage === this.totalPages) {
                return Math.max(
                    this.totalPages - this.maxVisibleButtons + 1,
                    1
                );
            }
            return Math.max(this.currentPage - 1, 1);
        },
        endPage() {
            return Math.min(
                this.startPage + this.maxVisibleButtons - 1,
                this.totalPages
            );
        },
        pages() {
            const range = [];
            for (let i = this.startPage; i <= this.endPage; i += 1) {
                range.push({
                    name: i,
                    isDisabled: i === this.currentPage,
                });
            }
            return range;
        },
        isInFirstPage() {
            return this.currentPage === 1;
        },
        isInLastPage() {
            return this.currentPage === this.totalPages;
        },
    },

    methods: {
        onClickFirstPage() {
            this.$emit("change:page", 1);
        },

        onClickPreviousPage() {
            this.$emit("change:page", this.currentPage - 1);
        },

        onClickPage(page) {
            this.$emit("change:page", page);
        },

        onClickNextPage() {
            this.$emit("change:page", this.currentPage + 1);
        },

        onClickLastPage() {
            this.$emit("change:page", this.totalPages);
        },

        isPageActive(page) {
            return this.currentPage === page;
        },
    },
};
</script>
