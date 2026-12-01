<script setup lang="ts">
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import { t } from '@/lib/translations';
import type { ValueCardInterface } from '@/types/app/interfaces/ValueCardInterface';

import ValueCard from './ValueCard.vue';
const cards: ValueCardInterface[] = [
    {
        id: 1,
        icon: 'PadlockIcon',
        title: 'about.values.trust.title',
        description: 'about.values.trust.description',
    },
    {
        id: 2,
        icon: 'GraduationHatIcon',
        title: 'about.values.excellence.title',
        description: 'about.values.excellence.description',
    },
    {
        id: 3,
        icon: 'PeopleIcon',
        title: 'about.values.client_centric.title',
        description: 'about.values.client_centric.description',
    },
    {
        id: 4,
        icon: 'StarIcon',
        title: 'about.values.commitment.title',
        description: 'about.values.commitment.description',
    },
];
</script>

<template>
    <section
        class="w-full max-w-full overflow-x-hidden bg-canvas py-8 pb-4 text-ink"
        id="values"
    >
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="flex flex-col gap-8 lg:flex-row lg:gap-16">
                <div class="lg:w-1/3">
                    <ThreeStars />
                    <h2 class="mb-6 text-2xl font-bold md:text-3xl">
                        {{ t('about.values.title') }}
                    </h2>
                    <p class="leading-relaxed text-shade-400">
                        {{ t('about.values.description') }}
                    </p>
                </div>

                <div class="lg:w-2/3">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <ValueCard
                            v-for="card in cards"
                            :key="card.id"
                            :card="card"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
