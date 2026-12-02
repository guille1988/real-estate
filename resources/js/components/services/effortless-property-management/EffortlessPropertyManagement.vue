<script setup lang="ts">
import type { Ref } from 'vue';
import { ref } from 'vue';

import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import EffortlessPropertyManagementCard from '@/components/services/effortless-property-management/EffortlessPropertyManagementCard.vue';
import ContentModal from '@/components/shared/modals/content-modal/ContentModal.vue';
import { content, t } from '@/lib/translations';
import type { EffortlessPropertyCardInterface } from '@/types/app/interfaces/EffortlessPropertyCardInterface';

const firstThreeCards: EffortlessPropertyCardInterface[] = [
    {
        id: 1,
        icon: 'GridIcon',
        title: 'services.property_management.cards.tenants.title',
        description: 'services.property_management.cards.tenants.description',
    },
    {
        id: 2,
        icon: 'ChartIcon',
        title: 'services.property_management.cards.maintenance.title',
        description:
            'services.property_management.cards.maintenance.description',
    },
    {
        id: 3,
        icon: 'StarIcon',
        title: 'services.property_management.cards.finances.title',
        description: 'services.property_management.cards.finances.description',
    },
];

const lastCard: EffortlessPropertyCardInterface = {
    id: 4,
    icon: 'SunIcon',
    title: 'services.property_management.cards.legal.title',
    description: 'services.property_management.cards.legal.description',
};

const showModal: Ref<boolean> = ref<boolean>(false);

const openModal = (): void => {
    showModal.value = true;
};
</script>

<template>
    <section
        class="w-full bg-canvas py-8 text-ink"
        id="effortless-property-management"
    >
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-16 max-w-3xl">
                <ThreeStars />
                <h2 class="mb-4 text-3xl font-medium">
                    {{ t('services.property_management.title') }}
                </h2>
                <p class="leading-relaxed text-shade-400">
                    {{ t('services.property_management.description') }}
                </p>
            </div>

            <div
                class="mb-16 grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3"
            >
                <EffortlessPropertyManagementCard
                    v-for="card in firstThreeCards"
                    :key="card.id"
                    :card="card"
                />
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <EffortlessPropertyManagementCard :card="lastCard" />

                <div
                    class="border border-shade-neutral-800 bg-shade-neutral-900 p-6 md:col-span-2"
                >
                    <div
                        class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between"
                    >
                        <h2
                            class="mb-4 text-2xl font-medium sm:mb-0 lg:text-3xl"
                        >
                            {{ t('services.property_management.cta.title') }}
                        </h2>
                        <button
                            class="self-start bg-canvas px-6 py-3 text-ink transition-colors duration-300 sm:self-center"
                            @click="openModal()"
                        >
                            {{ t('services.learn_more') }}
                        </button>
                    </div>

                    <p class="text-shade-400">
                        {{ t('services.property_management.cta.description') }}
                    </p>
                </div>
            </div>
        </div>

        <ContentModal
            v-model="showModal"
            :title="content('modals').property_management.title"
            :items="content('modals').property_management.items"
        />
    </section>
</template>
