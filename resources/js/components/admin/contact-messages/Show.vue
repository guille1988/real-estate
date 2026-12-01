<script setup lang="ts">
import ContactMessageController from '@/actions/App/Http/Controllers/Admin/ContactMessageController';
import ColorBadge from '@/components/shared/badges/ColorBadge.vue';
import BackToIndexButton from '@/components/shared/buttons/BackToIndexButton.vue';
import { inquiryTypeLabels, sourceLabels } from '@/lib/badgeLabels';
import { t } from '@/lib/translations';
import type { ShowContactMessageInterface } from '@/types/admin/interfaces/ShowContactMessageInterface';
import { ContactMessageInquiryTypeColors } from '@/types/app/enums/ContactMessageInquiryTypeEnum';
import { ContactMessageSourceColors } from '@/types/app/enums/ContactMessageSourceEnum';

const { contactMessage }: { contactMessage: ShowContactMessageInterface } =
    defineProps<{
        contactMessage: ShowContactMessageInterface;
    }>();
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-ink">
                    {{ t('admin.contact_messages.show.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.details') }}
                </p>
            </div>
            <BackToIndexButton :url="ContactMessageController.index.url()" />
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
                            {{ contactMessage.uuid }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.first_name')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                        >
                            {{ contactMessage.firstName }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.email')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                        >
                            {{ contactMessage.email }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.last_name')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm whitespace-pre-line text-shade-300"
                        >
                            {{ contactMessage.lastName }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.phone')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm whitespace-pre-line text-shade-300"
                        >
                            {{ contactMessage.phone }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.read_at')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm whitespace-pre-line text-shade-300"
                        >
                            {{ contactMessage.readAt }}
                        </div>
                    </div>

                    <div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.property_type')
                                }}</label>
                                <ColorBadge
                                    :color="
                                        ContactMessageInquiryTypeColors[
                                            contactMessage.inquiryType
                                        ]
                                    "
                                >
                                    {{
                                        t(
                                            inquiryTypeLabels[
                                                contactMessage.inquiryType
                                            ],
                                        )
                                    }}
                                </ColorBadge>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.source')
                                }}</label>
                                <ColorBadge
                                    :color="
                                        ContactMessageSourceColors[
                                            contactMessage.source
                                        ]
                                    "
                                >
                                    {{ t(sourceLabels[contactMessage.source]) }}
                                </ColorBadge>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="
                            contactMessage.createdAt && contactMessage.updatedAt
                        "
                    >
                        <div class="grid grid-cols-2 gap-6">
                            <div v-if="contactMessage.createdAt">
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.created_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ contactMessage.createdAt }}
                                </div>
                            </div>
                            <div v-if="contactMessage.updatedAt">
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.updated_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ contactMessage.updatedAt }}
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
                            {{ contactMessage.message }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
