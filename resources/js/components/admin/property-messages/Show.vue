<script setup lang="ts">
import PropertyMessageController from '@/actions/App/Http/Controllers/Admin/PropertyMessageController';
import ColorBadge from '@/components/shared/badges/ColorBadge.vue';
import BackToIndexButton from '@/components/shared/buttons/BackToIndexButton.vue';
import { budgetLabel } from '@/lib/badgeLabels';
import { propertyTypeLabels } from '@/lib/propertyTypes';
import { t } from '@/lib/translations';
import type { ShowPropertyMessageInterface } from '@/types/admin/interfaces/ShowPropertyMessageInterface';
import { PropertyMessageBudgetColors } from '@/types/app/enums/PropertyMessageBudgetEnum';
import { PropertyTypeColors } from '@/types/app/enums/PropertyTypeEnum';

const { propertyMessage }: { propertyMessage: ShowPropertyMessageInterface } =
    defineProps<{
        propertyMessage: ShowPropertyMessageInterface;
    }>();

const getBudgetLabel = (): string => budgetLabel(propertyMessage.budget);
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-ink">
                    {{ t('admin.property_messages.show.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.details') }}
                </p>
            </div>
            <BackToIndexButton :url="PropertyMessageController.index.url()" />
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
                            {{ propertyMessage.uuid }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.first_name')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                        >
                            {{ propertyMessage.firstName }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.email')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                        >
                            {{ propertyMessage.email }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.last_name')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm whitespace-pre-line text-shade-300"
                        >
                            {{ propertyMessage.lastName }}
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="mb-2 block text-sm">{{
                                t('admin.fields.phone')
                            }}</label>
                            <div
                                class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                            >
                                {{ propertyMessage.phone }}
                            </div>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm">{{
                                t('admin.fields.read_at')
                            }}</label>
                            <div
                                class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                            >
                                {{ propertyMessage.readAt }}
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.bathrooms')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ propertyMessage.bathrooms }}
                                </div>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.bedrooms')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ propertyMessage.bedrooms }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.budget')
                                }}</label>
                                <ColorBadge
                                    :color="
                                        PropertyMessageBudgetColors[
                                            propertyMessage.budget
                                        ]
                                    "
                                >
                                    {{ getBudgetLabel() }}
                                </ColorBadge>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.property_type')
                                }}</label>
                                <ColorBadge
                                    :color="
                                        PropertyTypeColors[
                                            propertyMessage.propertyType
                                        ]
                                    "
                                >
                                    {{
                                        t(
                                            propertyTypeLabels[
                                                propertyMessage.propertyType
                                            ],
                                        )
                                    }}
                                </ColorBadge>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.location')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                        >
                            {{ propertyMessage.location }}
                        </div>
                    </div>

                    <div
                        v-if="
                            propertyMessage.createdAt &&
                            propertyMessage.updatedAt
                        "
                    >
                        <div class="grid grid-cols-2 gap-6">
                            <div v-if="propertyMessage.createdAt">
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.created_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ propertyMessage.createdAt }}
                                </div>
                            </div>
                            <div v-if="propertyMessage.updatedAt">
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.updated_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ propertyMessage.updatedAt }}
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
                            {{ propertyMessage.message }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
