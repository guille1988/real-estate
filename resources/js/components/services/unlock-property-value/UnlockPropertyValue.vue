<script setup lang="ts">
import type { Ref } from 'vue';
import { ref } from 'vue';

import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import UnlockPropertyCard from '@/components/services/unlock-property-value/UnlockPropertyCard.vue';
import ContentModal from '@/components/shared/modals/content-modal/ContentModal.vue';
import { content, t } from '@/lib/translations';
import type { UnlockPropertyCardInterface } from '@/types/app/interfaces/UnlockPropertyCardInterface';

const firstThreeCards: UnlockPropertyCardInterface[] = [
    {
        id: 1,
        icon: 'ChartIcon',
        title: 'services.property_value.cards.valuation.title',
        description: 'services.property_value.cards.valuation.description',
    },
    {
        id: 2,
        icon: 'PieChartIcon',
        title: 'services.property_value.cards.marketing.title',
        description: 'services.property_value.cards.marketing.description',
    },
    {
        id: 3,
        icon: 'StackedPlatesIcon',
        title: 'services.property_value.cards.negotiation.title',
        description: 'services.property_value.cards.negotiation.description',
    },
];

const lastCard: UnlockPropertyCardInterface = {
    id: 4,
    icon: 'HornIcon',
    title: 'services.property_value.cards.closing.title',
    description: 'services.property_value.cards.closing.description',
};

const showModal: Ref<boolean> = ref<boolean>(false);

const openModal = (): void => {
    showModal.value = true;
};
</script>

<template>
    <section class="w-full bg-canvas py-8 text-ink" id="unlock-property-value">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-16 max-w-3xl">
                <ThreeStars />
                <h2 class="mb-4 text-3xl font-medium">
                    {{ t('services.property_value.title') }}
                </h2>
                <p class="leading-relaxed text-shade-400">
                    {{ t('services.property_value.description') }}
                </p>
            </div>

            <div
                class="mb-16 grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3"
            >
                <UnlockPropertyCard
                    v-for="card in firstThreeCards"
                    :key="card.id"
                    :card="card"
                />
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <UnlockPropertyCard :card="lastCard" />

                <div
                    class="border border-shade-neutral-800 bg-shade-neutral-900 p-6 md:col-span-2"
                >
                    <div
                        class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between"
                    >
                        <h2
                            class="mb-4 text-2xl font-medium sm:mb-0 lg:text-3xl"
                        >
                            {{ t('services.property_value.cta.title') }}
                        </h2>
                        <button
                            class="self-start bg-canvas px-6 py-3 text-white transition-colors duration-300 hover:bg-purple-900 sm:self-center"
                            @click="openModal()"
                        >
                            {{ t('services.learn_more') }}
                        </button>
                    </div>

                    <p class="text-shade-400">
                        {{ t('services.property_value.cta.description') }}
                    </p>
                </div>
            </div>
        </div>

        <ContentModal
            v-model="showModal"
            :title="content('modals').property_value.title"
            :items="content('modals').property_value.items"
        />
    </section>
</template>
