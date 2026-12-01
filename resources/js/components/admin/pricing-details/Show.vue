<script setup lang="ts">
import PricingDetailController from '@/actions/App/Http/Controllers/Admin/PricingDetailController';
import ColorBadge from '@/components/shared/badges/ColorBadge.vue';
import BackToIndexButton from '@/components/shared/buttons/BackToIndexButton.vue';
import { pricingDetailCategoryLabels } from '@/lib/badgeLabels';
import { t } from '@/lib/translations';
import { PricingDetailCategoryColors } from '@/types/admin/enums/PricingDetailCategoryEnum';
import type { ShowPricingDetailInterface } from '@/types/admin/interfaces/ShowPricingDetailInterface';

const { pricingDetail }: { pricingDetail: ShowPricingDetailInterface } =
    defineProps<{
        pricingDetail: ShowPricingDetailInterface;
    }>();
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-ink">
                    {{ t('admin.pricing_details.show.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.details') }}
                </p>
            </div>
            <BackToIndexButton :url="PricingDetailController.index.url()" />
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
                            {{ pricingDetail.uuid }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.name')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                        >
                            {{ pricingDetail.name }}
                        </div>
                    </div>

                    <div>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.category')
                                }}</label>
                                <ColorBadge
                                    :color="
                                        PricingDetailCategoryColors[
                                            pricingDetail.category
                                        ]
                                    "
                                    >{{
                                        t(
                                            pricingDetailCategoryLabels[
                                                pricingDetail.category
                                            ],
                                        )
                                    }}</ColorBadge
                                >
                            </div>
                            <div>
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.price')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ pricingDetail.price }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="
                            pricingDetail.createdAt && pricingDetail.updatedAt
                        "
                        class="md:col-start-2"
                    >
                        <div class="grid grid-cols-2 gap-6">
                            <div v-if="pricingDetail.createdAt">
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.created_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ pricingDetail.createdAt }}
                                </div>
                            </div>
                            <div v-if="pricingDetail.updatedAt">
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.updated_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ pricingDetail.updatedAt }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm">{{
                            t('admin.fields.description')
                        }}</label>
                        <div
                            class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm whitespace-pre-line text-shade-300"
                        >
                            {{ pricingDetail.description }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
