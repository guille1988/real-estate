<script setup lang="ts">
import AchievementCard from '@/components/about/achievements/AchievementCard.vue';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import { t } from '@/lib/translations';
import type { AchievementCardInterface } from '@/types/app/interfaces/AchievementCardInterface';

const cards: AchievementCardInterface[] = [
    {
        id: 1,
        title: 'about.achievements.excellence.title',
        content: 'about.achievements.excellence.content',
    },
    {
        id: 2,
        title: 'about.achievements.clients.title',
        content: 'about.achievements.clients.content',
    },
    {
        id: 3,
        title: 'about.achievements.recognition.title',
        content: 'about.achievements.recognition.content',
    },
];
</script>

<template>
    <section
        class="w-full max-w-full overflow-x-hidden bg-canvas py-8 pt-4 text-ink"
        id="achievements"
    >
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-12 max-w-3xl md:mb-16">
                <ThreeStars />
                <h2 class="mb-6 text-2xl font-bold md:text-3xl">
                    {{ t('about.achievements.title') }}
                </h2>
                <p class="leading-relaxed text-shade-400">
                    {{ t('about.achievements.description') }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <AchievementCard
                    v-for="card in cards"
                    :key="card.id"
                    :card="card"
                />
            </div>
        </div>
    </section>
</template>
