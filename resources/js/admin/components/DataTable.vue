<template>
    <div class="flex flex-wrap justify-between gap-3 px-3">
        <div v-if="showPagination" class="flex items-center gap-x-1 text-sm">
            <div class="dark:text-gray-300">Show</div>
            <select
                v-model="pagination.per_page"
                @change="onLimitChanged"
                class="h-[32px] px-2 border border-gray-400 rounded text-sm dark:bg-gray-300"
            >
                <option v-for="i in [10, 25, 50, 100]" :value="i">
                    {{ i }}
                </option>
            </select>
            <div class="dark:text-gray-300">entries</div>
        </div>
        <div v-else class="font-semibold dark:text-white">
            Total: {{ rows.length }}
        </div>
        <slot name="top:right">
            <div class="flex flex-wrap items-center gap-3">
                <slot name="top:right:start" :termInputClass="termInputClass">
                    <input
                        type="text"
                        v-if="showTermInput"
                        v-model="termValue"
                        :class="termInputClass"
                        placeholder="Search"
                    />
                </slot>
                <div class="flex gap-x-2">
                    <vButton
                        @click.prevent="resetAll"
                        :icon="['fas', 'undo']"
                    />
                    <vButton
                        v-if="hasMoreFilters"
                        @click.prevent="showMoreFilters = !showMoreFilters"
                        :icon="['fas', 'filter']"
                        color="white"
                    />
                </div>
                <slot name="top:right:end"></slot>
            </div>
        </slot>
    </div>
    <div
        v-if="hasMoreFilters && showMoreFilters"
        class="px-3 flex gap-3 flex-wrap"
    >
        <slot class="filters:more"></slot>
    </div>
    <div class="overflow-x-auto p-3">
        <table class="min-w-full border border-gray-300">
            <thead>
                <tr>
                    <th
                        v-if="showSerial"
                        class="text-sm border border-gray-300 px-4 py-2 dark:text-gray-300"
                    >
                        SL
                    </th>
                    <th
                        v-for="(header, index) in headers"
                        class="border border-gray-300 px-4 py-2"
                        :key="index"
                    >
                        <div class="flex justify-between items-center">
                            <div
                                :class="[
                                    header.thClass,
                                    columnTextAlign(header),
                                ]"
                                class="flex-1 text-sm dark:text-gray-300"
                            >
                                {{ header.name }}
                            </div>
                            <div
                                v-if="header.sortable === true"
                                @click="sortBy(header)"
                                class="flex text-gray-400"
                                role="button"
                            >
                                <fa
                                    :icon="['fas', 'arrow-down']"
                                    size="xs"
                                    :class="{
                                        'text-gray-900 dark:text-gray-600':
                                            sortAttribute === header.value &&
                                            sortOrder === 'desc',
                                    }"
                                />
                                <fa
                                    :icon="['fas', 'arrow-up']"
                                    size="xs"
                                    :class="{
                                        'text-gray-900 dark:text-gray-600':
                                            sortAttribute === header.value &&
                                            sortOrder === 'asc',
                                    }"
                                />
                            </div>
                        </div>
                    </th>
                    <th
                        v-if="showAction"
                        class="text-sm border border-gray-300 px-4 py-2 dark:text-gray-300"
                    >
                        Action
                    </th>
                </tr>
            </thead>
            <tbody v-if="loading">
                <tr>
                    <td :colspan="colspanCount" class="h-[50vh]">
                        <Spinner size="lg" class="flex justify-center" />
                    </td>
                </tr>
            </tbody>
            <tbody v-else-if="rows.length > 0">
                <tr
                    v-for="(row, i) in rows"
                    :class="
                        i % 2 === 0
                            ? 'bg-gray-100 dark:bg-gray-800'
                            : 'bg-white dark:bg-gray-900'
                    "
                    :key="i"
                >
                    <td
                        v-if="showSerial"
                        class="border border-gray-300 px-4 py-1.5 text-sm dark:text-gray-300 text-center"
                    >
                        {{ getSerial(i) }}
                    </td>
                    <td
                        v-for="(header, j) in headers"
                        class="border border-gray-300 px-4 py-1.5 text-sm dark:text-gray-300"
                        :class="[header.tdClass, columnTextAlign(header)]"
                        :key="j"
                    >
                        <slot
                            :name="getSlotName(header, j)"
                            :item="row"
                            :index="i"
                        >
                            {{ getValue(header, row, i) }}
                        </slot>
                    </td>
                    <td
                        v-if="showAction"
                        class="border border-gray-300 px-4 py-1.5 dark:text-gray-300 text-center"
                    >
                        <div class="flex justify-center gap-x-1">
                            <template v-for="action in actions">
                                <button
                                    type="button"
                                    v-if="$isObjShow(action, [row, i])"
                                    @click.prevent="
                                        action.handler(row, i, $event)
                                    "
                                    :disabled="
                                        resolveValue(action.disabled, row, i)
                                    "
                                    class="rounded px-2 cursor-pointer"
                                    :class="[
                                        action.className,
                                        typeof action.color === 'string'
                                            ? actionColors[action.color]
                                            : '',
                                    ]"
                                >
                                    <fa
                                        v-if="action.icon"
                                        :icon="action.icon"
                                        size="xs"
                                    />
                                    <template v-if="action.name">
                                        {{ resolveValue(action.name, row, i) }}
                                    </template>
                                </button>
                            </template>
                        </div>
                    </td>
                </tr>
            </tbody>
            <tbody v-else>
                <tr>
                    <td
                        :colspan="colspanCount"
                        class="text-center text-sm h-[30vh]"
                    >
                        {{ emptyTableText }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div
        v-if="showPagination"
        class="flex flex-wrap justify-between gap-y-3 px-3"
    >
        <div class="text-sm dark:text-gray-300">
            Showing {{ pagination.from || 0 }} to {{ pagination.to || 0 }} of
            {{ pagination.total || 0 }} entries
        </div>
        <Pagination
            v-if="pagination.total"
            :total="pagination.total"
            :current-page="pagination.current_page"
            :per-page="pagination.per_page"
            @change:page="onPageChanged"
        />
    </div>
</template>

<script>
import Spinner from "./Spinner.vue";
import Pagination from "./Pagination.vue";
import vButton from "./vButton.vue";

export default {
    components: {
        Spinner,
        Pagination,
        vButton,
    },

    props: {
        headers: {
            type: Array,
            required: true,
        },
        rows: {
            type: Array,
            required: true,
        },
        pagination: {
            type: Object,
            default: {
                current_page: 1,
                from: 0,
                to: 0,
                per_page: 10,
                total: 0,
            },
        },
        showPagination: {
            type: Boolean,
            default: true,
        },
        actions: {
            type: Array,
            default: [],
        },
        showSerial: {
            type: Boolean,
            default: true,
        },
        showAction: {
            type: Boolean,
            default: true,
        },
        loading: {
            type: Boolean,
            default: false,
        },
        textAlign: {
            type: String,
            default: "left",
        },
        term: {
            type: String,
            default: "",
        },
        hasMoreFilters: {
            type: Boolean,
            default: false,
        },
        emptyTableText: {
            type: String,
            default: "No data found",
        },
    },

    emits: [
        "updated",
        "change:page",
        "change:sort",
        "change:limit",
        "update:term",
        "click:reset",
    ],

    data() {
        return {
            sortAttribute: "",
            sortOrder: "",
            termTimeoutId: null,
            showMoreFilters: false,
            actionColors: {
                primary: "bg-primary text-white",
                blue: "bg-blue-500 text-white",
                red: "bg-red-500 text-white",
                white: "bg-white border",
            },
            termInputClass:
                "h-[32px] px-2 border border-gray-400 text-sm focus:outline-1 focus:outline-blue-500 rounded dark:text-white dark:placeholder:text-gray-300",
        };
    },

    computed: {
        termValue: {
            get() {
                return this.term;
            },
            set(value) {
                this.$emit("update:term", value);
            },
        },
        showTermInput() {
            return !Boolean(this.$slots["top:right:start"]);
        },
        colspanCount() {
            let count = this.headers.length;
            count += this.showSerial ? 1 : 0;
            count += this.showAction ? 1 : 0;
            return count;
        },
    },

    watch: {
        termValue: function () {
            if (!this.showTermInput) return;
            if (this.termTimeoutId) clearTimeout(this.termTimeoutId);
            this.termTimeoutId = setTimeout(() => {
                this.pagination.current_page = 1;
                this.emitOnUpdated();
            }, 500);
        },
    },

    methods: {
        resetAll() {
            this.termValue = "";
            this.$emit("click:reset");
        },

        getSlotName(header, index, prefix = "td") {
            return typeof header.value === "string"
                ? `${prefix}:${header.value}`
                : `${prefix}:${index}`;
        },

        getValue(header, row, index) {
            return typeof header.value === "function"
                ? header.value(row, index)
                : this.dataGet(row, header.value);
        },

        sortBy(header) {
            if (typeof header.value === "string") {
                this.sortAttribute = header.value;
                this.sortOrder = this.sortOrder === "asc" ? "desc" : "asc";
                this.emitOnUpdated();
                this.$emit("change:sort", {
                    sort_by: this.sortAttribute,
                    sort_order: this.sortOrder,
                });
            }
        },

        onPageChanged(page) {
            this.pagination.current_page = page;
            this.$emit("change:page", page);
            this.emitOnUpdated();
        },

        onLimitChanged() {
            this.pagination.current_page = 1;
            this.$emit("change:limit", this.pagination.per_page);
            this.emitOnUpdated();
        },

        emitOnUpdated() {
            const data = {};

            if (this.showPagination) {
                data.page = this.pagination.current_page;
                data.per_page = this.pagination.per_page;
            }

            if (this.sortAttribute && this.sortOrder) {
                data.sort_by = this.sortAttribute;
                data.sort_order = this.sortOrder;
            }

            if (this.showTermInput) {
                data.term = this.termValue;
            }

            this.$emit("updated", data);
        },

        getSerial(index) {
            const { current_page, per_page } = this.pagination;
            return (current_page - 1) * per_page + index + 1;
        },

        columnTextAlign(header) {
            const aligns = {
                left: "text-left",
                center: "text-center",
                right: "text-right",
            };

            return (
                aligns[header.align] || aligns[this.textAlign] || "text-left"
            );
        },
    },
};
</script>
