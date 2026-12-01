<script setup lang="ts">
import AmenityController from '@/actions/App/Http/Controllers/Admin/AmenityController';
import BackToIndexButton from '@/components/shared/buttons/BackToIndexButton.vue';
import { t } from '@/lib/translations';
import type { ShowAmenityInterface } from '@/types/admin/interfaces/ShowAmenityInterface';

const { amenity }: { amenity: ShowAmenityInterface } = defineProps<{
    amenity: ShowAmenityInterface;
}>();
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-ink">
                    {{ t('admin.amenities.show.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.details') }}
                </p>
            </div>
            <BackToIndexButton :url="AmenityController.index.url()" />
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
                            {{ amenity.uuid }}
                        </div>
                    </div>
                    <div
                        v-if="amenity.createdAt && amenity.updatedAt"
                        class="md:col-start-2"
                    >
                        <div class="grid grid-cols-2 gap-6">
                            <div v-if="amenity.createdAt">
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.created_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ amenity.createdAt }}
                                </div>
                            </div>
                            <div v-if="amenity.updatedAt">
                                <label class="mb-2 block text-sm">{{
                                    t('admin.fields.updated_at')
                                }}</label>
                                <div
                                    class="rounded border border-shade-700 bg-canvas/70 p-3 text-sm text-shade-300"
                                >
                                    {{ amenity.updatedAt }}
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
                            {{ amenity.description }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
