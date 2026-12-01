<script setup lang="ts">
import NavigatingExperienceCard from '@/components/about/navigating-experience/NavigatingExperienceCard.vue';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import { t } from '@/lib/translations';
import type { NavigatingExperienceCardInterface } from '@/types/app/interfaces/NavigatingExperienceCardInterface';

const cards: NavigatingExperienceCardInterface[] = [
    {
        id: 1,
        title: 'about.experience.steps.discover.title',
        description: 'about.experience.steps.discover.description',
    },
    {
        id: 2,
        title: 'about.experience.steps.narrow.title',
        description: 'about.experience.steps.narrow.description',
    },
    {
        id: 3,
        title: 'about.experience.steps.guidance.title',
        description: 'about.experience.steps.guidance.description',
    },
    {
        id: 4,
        title: 'about.experience.steps.viewings.title',
        description: 'about.experience.steps.viewings.description',
    },
    {
        id: 5,
        title: 'about.experience.steps.decisions.title',
        description: 'about.experience.steps.decisions.description',
    },
    {
        id: 6,
        title: 'about.experience.steps.deal.title',
        description: 'about.experience.steps.deal.description',
    },
];
</script>

<template>
    <section
        class="w-full max-w-full overflow-x-hidden bg-canvas py-8 text-ink"
        id="navigating-experience"
    >
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-12 max-w-3xl md:mb-16">
                <ThreeStars />
                <h2 class="mb-6 text-2xl font-bold md:text-3xl">
                    {{ t('about.experience.title') }}
                </h2>
                <p class="leading-relaxed text-shade-400">
                    {{ t('about.experience.description') }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <NavigatingExperienceCard
                    v-for="card in cards"
                    :key="card.id"
                    :card="card"
                />
            </div>
        </div>
    </section>
</template>
