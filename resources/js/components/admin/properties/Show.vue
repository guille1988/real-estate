<script setup lang="ts">
import PropertyController from '@/actions/App/Http/Controllers/Admin/PropertyController';
import ColorBadge from '@/components/shared/badges/ColorBadge.vue';
import BackToIndexButton from '@/components/shared/buttons/BackToIndexButton.vue';
import { propertyTypeLabels } from '@/lib/propertyTypes';
import { t } from '@/lib/translations';
import type { ShowPropertyInterface } from '@/types/admin/interfaces/ShowPropertyInterface';
import { PropertyTypeColors } from '@/types/app/enums/PropertyTypeEnum';

const { property }: { property: ShowPropertyInterface } = defineProps<{
    property: ShowPropertyInterface;
}>();
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col overflow-hidden rounded-xl bg-canvas p-4 text-ink md:p-6"
    >
        <div class="flex min-h-0 flex-1 flex-col">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h1 class="text-base font-semibold text-ink">
                        {{ t('admin.properties.show.title') }}
                    </h1>
                    <p class="mt-2 text-sm text-shade-300">
                        {{ t('admin.details') }}
                    </p>
                </div>
                <BackToIndexButton :url="PropertyController.index.url()" />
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
                                {{ property.uuid }}
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm">{{
                                t('admin.fields.title')
                            }}</label>
                            <div
                                class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                            >
                                {{ property.title }}
                            </div>
                        </div>

                        <div>
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="mb-2 block text-sm">{{
                                        t('admin.fields.location')
                                    }}</label>
                                    <div
                                        class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                    >
                                        {{ property.location }}
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm">{{
                                        t('admin.fields.type')
                                    }}</label>
                                    <ColorBadge
                                        :color="
                                            PropertyTypeColors[property.type]
                                        "
                                        >{{
                                            t(propertyTypeLabels[property.type])
                                        }}</ColorBadge
                                    >
                                </div>
                            </div>
                        </div>

                        <div v-if="property.caption">
                            <label class="mb-2 block text-sm">{{
                                t('admin.fields.caption')
                            }}</label>
                            <div
                                class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                            >
                                {{ property.caption }}
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm">{{
                                t('admin.fields.address')
                            }}</label>
                            <div
                                class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                            >
                                {{ property.address }}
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
                                        {{ property.bathrooms }}
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm">{{
                                        t('admin.fields.bedrooms')
                                    }}</label>
                                    <div
                                        class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                    >
                                        {{ property.bedrooms }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="mb-2 block text-sm">{{
                                        t('admin.fields.area')
                                    }}</label>
                                    <div
                                        class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                    >
                                        {{ property.area }}
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm">{{
                                        t('admin.fields.price')
                                    }}</label>
                                    <div
                                        class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                    >
                                        {{ property.price }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm">{{
                                t('admin.fields.is_featured')
                            }}</label>
                            <div
                                class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                            >
                                {{
                                    property.isFeatured
                                        ? t('shared.filters.yes')
                                        : t('shared.filters.no')
                                }}
                            </div>
                        </div>

                        <div v-if="property.createdAt">
                            <label class="mb-2 block text-sm">{{
                                t('admin.fields.created_at')
                            }}</label>
                            <div
                                class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                            >
                                {{ property.createdAt }}
                            </div>
                        </div>

                        <div v-if="property.updatedAt">
                            <label class="mb-2 block text-sm">{{
                                t('admin.fields.updated_at')
                            }}</label>
                            <div
                                class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                            >
                                {{ property.updatedAt }}
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm">{{
                                t('admin.fields.description')
                            }}</label>
                            <div
                                class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm whitespace-pre-line text-shade-300"
                            >
                                {{ property.description }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
