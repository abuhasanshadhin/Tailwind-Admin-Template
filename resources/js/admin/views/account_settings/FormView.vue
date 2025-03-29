<template>
    <PageView :breadcrumb="[{ name: 'Account Settings' }]">
        <div class="grid grid-cols-12 gap-5">
            <div class="col-span-12 sm:col-span-6">
                <div class="border border-gray-300 rounded p-4">
                    <AccountInfo />
                </div>
            </div>
            <div class="col-span-12 sm:col-span-6">
                <div class="border border-gray-300 rounded p-4">
                    <ChangePassword />
                </div>
            </div>
        </div>
    </PageView>
</template>

<script>
import PageView from "../../components/PageView.vue";
import AccountInfo from "./form_sections/AccountInfo.vue";
import ChangePassword from "./form_sections/ChangePassword.vue";

export default {
    components: {
        PageView,
        AccountInfo,
        ChangePassword,
    },
};
</script>
