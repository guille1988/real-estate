<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Index
                :contactMessages="contactMessages"
                :inquiry-types="inquiryTypes"
                :sources="sources"
            />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Index from '@/Components/Admin/ContactMessages/Index.vue';
import Layout from '@/Components/Admin/Layout/Layout.vue';
import { IndexContactMessageInterface } from '@/Types/Admin/Interfaces/IndexContactMessageInterface';
import { PaginatedInterface } from '@/Types/Admin/Interfaces/PaginatedInterface';
import { ContactMessageInquiryTypeEnum } from '@/Types/App/Enums/ContactMessageInquiryTypeEnum';
import { ContactMessageSourceEnum } from '@/Types/App/Enums/ContactMessageSourceEnum';
import { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    contactMessages: PaginatedInterface<IndexContactMessageInterface>;
    inquiryTypes: OptionInterface<ContactMessageInquiryTypeEnum>[];
    sources: OptionInterface<ContactMessageSourceEnum>[];
}>();
</script>
