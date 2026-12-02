<script setup lang="ts">
import type { Ref } from 'vue';
import { ref } from 'vue';

import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import SmartInvestmentsCard from '@/components/services/smart-investments/SmartInvestmentsCard.vue';
import ContentModal from '@/components/shared/modals/content-modal/ContentModal.vue';
import { content, t } from '@/lib/translations';
import type { SmartInvestmentsCardInterface } from '@/types/app/interfaces/SmartInvestmentsCardInterface';

const cards: SmartInvestmentsCardInterface[] = [
    {
        id: 1,
        icon: 'ChartIcon',
        title: 'services.smart_investments.cards.market.title',
        description: 'services.smart_investments.cards.market.description',
    },
    {
        id: 2,
        icon: 'FlameIcon',
        title: 'services.smart_investments.cards.roi.title',
        description: 'services.smart_investments.cards.roi.description',
    },
    {
        id: 3,
        icon: 'LampIcon',
        title: 'services.smart_investments.cards.strategies.title',
        description: 'services.smart_investments.cards.strategies.description',
    },
    {
        id: 4,
        icon: 'SunIcon',
        title: 'services.smart_investments.cards.diversification.title',
        description:
            'services.smart_investments.cards.diversification.description',
    },
];

const showModal: Ref<boolean> = ref<boolean>(false);

const openModal = (): void => {
    showModal.value = true;
};
</script>

<template>
    <section class="w-full bg-canvas py-8 text-ink" id="smart-investments">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-3">
                <div class="lg:col-span-1">
                    <div class="mb-8">
                        <ThreeStars />
                        <h2 class="mb-4 text-3xl font-medium">
                            {{ t('services.smart_investments.title.first_line')
                            }}<br />
                            {{
                                t(
                                    'services.smart_investments.title.second_line',
                                )
                            }}
                        </h2>
                        <p class="mb-8 text-shade-400">
                            {{ t('services.smart_investments.description') }}
                        </p>
                    </div>

                    <div
                        class="mb-8 border border-shade-neutral-800 bg-shade-800/50 p-6 lg:mb-0"
                    >
                        <h3 class="mb-8 text-center text-xl font-medium">
                            {{ t('services.smart_investments.cta.title') }}
                        </h3>
                        <p class="mx-4 mb-10 text-shade-400">
                            {{
                                t('services.smart_investments.cta.description')
                            }}
                        </p>
                        <div class="text-center">
                            <button
                                class="rounded-md bg-canvas px-6 py-3 text-ink transition-colors duration-300 hover:bg-shade-neutral-800"
                                @click="openModal()"
                            >
                                {{ t('services.learn_more') }}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid gap-8 lg:col-span-2 lg:grid-cols-2">
                    <SmartInvestmentsCard
                        v-for="card in cards"
                        :key="card.id"
                        :card="card"
                    />
                </div>
            </div>
        </div>

        <ContentModal
            v-model="showModal"
            :title="content('modals').smart_investments.title"
            :items="content('modals').smart_investments.items"
        />
    </section>
</template>
