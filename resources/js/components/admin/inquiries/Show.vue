<script setup lang="ts">
import InquiryController from '@/actions/App/Http/Controllers/Admin/InquiryController';
import BackToIndexButton from '@/components/shared/buttons/BackToIndexButton.vue';
import { t } from '@/lib/translations';
import type { ShowInquiryInterface } from '@/types/admin/interfaces/ShowInquiryInterface';

const { inquiry }: { inquiry: ShowInquiryInterface } = defineProps<{
    inquiry: ShowInquiryInterface;
}>();
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-ink">
                    {{ t('admin.inquiries.show.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.details') }}
                </p>
            </div>
            <BackToIndexButton :url="InquiryController.index.url()" />
        </div>

        <div class="mt-8 flex min-h-0 flex-1 flex-col">
            <div
                class="min-h-0 flex-1 space-y-8 overflow-auto pr-3 pb-8 md:pr-4"
            >
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.uuid')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                        >
                            {{ inquiry.uuid }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.first_name')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                        >
                            {{ inquiry.firstName }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.email')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                        >
                            {{ inquiry.email }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.last_name')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm whitespace-pre-line text-shade-300"
                        >
                            {{ inquiry.lastName }}
                        </div>
                    </div>

                    <div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.phone')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ inquiry.phone }}
                                </div>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.read_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ inquiry.readAt }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="inquiry.createdAt && inquiry.updatedAt">
                        <div class="grid grid-cols-2 gap-6">
                            <div v-if="inquiry.createdAt">
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.created_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ inquiry.createdAt }}
                                </div>
                            </div>
                            <div v-if="inquiry.updatedAt">
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.updated_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ inquiry.updatedAt }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.message')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm whitespace-pre-line text-shade-300"
                        >
                            {{ inquiry.message }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
