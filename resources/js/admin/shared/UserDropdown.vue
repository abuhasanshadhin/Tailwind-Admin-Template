<template>
    <div class="relative" v-click-outside="() => (dropdownOpen = false)">
        <a
            href="#"
            @click.prevent="dropdownOpen = !dropdownOpen"
            class="flex items-center text-gray-700 dark:text-gray-400"
        >
            <span
                v-if="$admin('image')"
                class="flex items-center mr-3 overflow-hidden h-11 w-9"
            >
                <img
                    :src="$fileUrl($admin('image'))"
                    class="rounded-full"
                    alt="User"
                />
            </span>

            <span class="block mr-1 font-medium text-sm">
                {{ $admin("first_name") }}
            </span>

            <svg
                :class="{ 'rotate-180': dropdownOpen }"
                class="stroke-gray-500 dark:stroke-gray-400"
                width="18"
                height="20"
                viewBox="0 0 18 20"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M4.3125 8.65625L9 13.3437L13.6875 8.65625"
                    stroke=""
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
            </svg>
        </a>

        <!-- Dropdown Start -->
        <div
            v-show="dropdownOpen"
            class="absolute right-0 mt-[17px] flex w-[260px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark"
        >
            <div>
                <span
                    class="block font-medium text-gray-700 text-sm dark:text-gray-400"
                >
                    {{ $admin("first_name") }} {{ $admin("last_name") }}
                </span>
                <span
                    class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400"
                >
                    {{ $admin("email") }}
                </span>
            </div>

            <ul
                class="flex flex-col gap-1 pt-4 pb-3 border-b border-gray-200 dark:border-gray-800"
            >
                <li>
                    <a
                        href="#"
                        @click.prevent="
                            onClickDropdownItem(
                                { name: 'account_settings.form' },
                                $event
                            )
                        "
                        class="flex items-center gap-3 px-3 py-2 font-medium text-gray-700 rounded-lg group text-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                    >
                        <div class="text-xl">
                            <fa :icon="['fas', 'cog']" />
                        </div>
                        Account settings
                    </a>
                </li>
            </ul>
            <button
                type="button"
                @click.prevent="logout"
                class="flex items-center gap-3 cursor-pointer px-3 py-2 mt-3 font-medium text-gray-700 rounded-lg group text-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
            >
                <div class="text-xl">
                    <fa :icon="['fas', 'sign-out-alt']" />
                </div>
                Sign out
            </button>
        </div>
        <!-- Dropdown End -->
    </div>
</template>

<script>
import { logout } from "../_helpers";

export default {
    data() {
        return {
            dropdownOpen: false,
        };
    },

    methods: {
        logout,

        onClickDropdownItem(handler, e) {
            if (handler) {
                if (typeof handler === "function") {
                    handler(e);
                } else if (typeof handler === "object") {
                    this.$router.push(handler);
                }
            }
            this.dropdownOpen = false;
        },
    },
};
</script>
