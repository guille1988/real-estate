<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';

import { show } from '@/actions/App/Http/Controllers/PropertyController';
import BathroomIcon from '@/components/icons/BathroomIcon.vue';
import BedroomIcon from '@/components/icons/BedroomIcon.vue';
import BuildingIcon from '@/components/icons/BuildingIcon.vue';
import NoPhoto from '@/components/shared/properties/NoPhoto.vue';
import { propertyTypeLabels } from '@/lib/propertyTypes';
import { t } from '@/lib/translations';
import type { IndexPropertyInterface } from '@/types/app/interfaces/IndexPropertyInterface';

const { card }: { card: IndexPropertyInterface } = defineProps<{
    card: IndexPropertyInterface;
}>();

const showFullDescription: Ref<boolean> = ref<boolean>(false);

const toggleShowFullDescription = (): void => {
    showFullDescription.value = !showFullDescription.value;
};

const getTitle = (): string =>
    card.canShowProperty ? card.title : t('properties.card.disabled');
</script>

<template>
    <div
        class="overflow-hidden rounded-xl border border-shade-800 bg-shade-900/50 transition-all duration-300 hover:-translate-y-1 hover:border-purple-900/30 hover:shadow-lg hover:shadow-purple-900/20"
    >
        <div class="relative overflow-hidden">
            <img
                v-if="card.lowQualityImage"
                :src="card.lowQualityImage"
                loading="lazy"
                decoding="async"
                :alt="card.title"
                class="h-48 w-full object-cover transition-transform duration-700 ease-in-out hover:scale-110 sm:h-56 md:h-64"
            />
            <NoPhoto v-else class="h-48 w-full pb-8 sm:h-56 md:h-64" />

            <div
                class="absolute right-0 bottom-0 left-0 bg-canvas/70 p-2 text-xs"
            >
                <p class="text-purple-600 dark:text-purple-400">
                    {{ card.caption }}
                </p>
            </div>
        </div>
        <div class="p-4 md:p-6">
            <h3
                class="mb-2 text-lg font-semibold transition-colors duration-300 group-hover:text-purple-600 md:text-xl dark:group-hover:text-purple-400"
            >
                {{ card.title }}
            </h3>
            <div class="mb-4">
                <p
                    class="text-xs text-shade-400 md:text-sm"
                    :class="{ 'line-clamp-2': !showFullDescription }"
                >
                    {{ card.description }}
                </p>
                <button
                    v-if="card.description.length > 100"
                    @click="toggleShowFullDescription()"
                    class="mt-1 text-xs text-purple-600 hover:text-purple-600 focus:outline-hidden dark:text-purple-500 dark:hover:text-purple-400"
                >
                    {{
                        showFullDescription
                            ? t('properties.card.read_less')
                            : t('properties.card.read_more')
                    }}
                </button>
            </div>

            <div class="mb-4 flex flex-wrap gap-2 md:mb-6 md:gap-4">
                <div class="flex items-center gap-1 md:gap-2">
                    <BedroomIcon class="h-4 w-4 text-shade-800 dark:text-ink" />
                    <span class="text-xs text-shade-400 md:text-sm">{{
                        t('properties.card.bedrooms', {
                            count: card.bedrooms,
                        })
                    }}</span>
                </div>
                <div class="flex items-center gap-1 md:gap-2">
                    <BathroomIcon class="h-4 w-4 text-ink" />
                    <span class="text-xs text-shade-400 md:text-sm">{{
                        t('properties.card.bathrooms', {
                            count: card.bathrooms,
                        })
                    }}</span>
                </div>
                <div class="flex items-center gap-1 md:gap-2">
                    <BuildingIcon
                        class="h-4 w-4 text-shade-800 dark:text-ink"
                    />
                    <span class="text-xs text-shade-400 md:text-sm">{{
                        t(propertyTypeLabels[card.type])
                    }}</span>
                </div>
            </div>

            <div
                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <p class="text-xs text-shade-400">
                        {{ t('properties.card.price') }}
                    </p>
                    <p class="text-lg font-semibold md:text-xl">
                        {{ card.price }}
                    </p>
                </div>
                <Link prefetch :href="show(card.uuid).url">
                    <button
                        class="w-full rounded-md bg-purple-600 px-4 py-2 text-xs text-white transition-colors duration-300 hover:bg-purple-500 disabled:cursor-not-allowed disabled:bg-purple-400 disabled:text-shade-300 disabled:hover:bg-purple-400 sm:w-auto md:px-6 md:py-3 md:text-sm"
                        :disabled="!card.canShowProperty"
                        :aria-disabled="!card.canShowProperty"
                        :title="getTitle()"
                    >
                        {{ t('properties.card.view') }}
                    </button>
                </Link>
            </div>
        </div>
    </div>
</template>
