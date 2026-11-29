<script setup lang="ts">
import Index from '@/components/admin/contact-messages/Index.vue';
import type { IndexContactMessageInterface } from '@/types/admin/interfaces/IndexContactMessageInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { ContactMessageInquiryTypeEnum } from '@/types/app/enums/ContactMessageInquiryTypeEnum';
import type { ContactMessageSourceEnum } from '@/types/app/enums/ContactMessageSourceEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    contactMessages: PaginatedInterface<IndexContactMessageInterface>;
    inquiryTypes: OptionInterface<ContactMessageInquiryTypeEnum>[];
    sources: OptionInterface<ContactMessageSourceEnum>[];
}>();
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
    >
        <Index
            :contactMessages="contactMessages"
            :inquiry-types="inquiryTypes"
            :sources="sources"
        />
    </div>
</template>
