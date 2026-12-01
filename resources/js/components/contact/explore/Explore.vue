<script setup lang="ts">
import ExploreCard from '@/components/contact/explore/ExploreCard.vue';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import { t } from '@/lib/translations';
import type { ContactAssetsInterface } from '@/types/app/interfaces/ContactAssetsInterface';
import type { ExploreCardInterface } from '@/types/app/interfaces/ExploreCardInterface';

const { assets }: { assets: ContactAssetsInterface } = defineProps<{
    assets: ContactAssetsInterface;
}>();

const cards: ExploreCardInterface[] = [
    {
        id: 1,
        image: assets.office,
        alt: 'contact.explore.office',
        isSplit: false,
    },
    {
        id: 2,
        image: assets.team,
        alt: 'contact.explore.team',
        isSplit: false,
    },
    {
        id: 3,
        image: assets.workingTeam,
        alt: 'contact.explore.team_working',
        isSplit: false,
    },
    {
        id: 4,
        image: assets.teamManPortrait,
        alt: 'contact.explore.man_portrait',
        isSplit: true,
    },
    {
        id: 5,
        image: assets.teamWomanPortrait,
        alt: 'contact.explore.woman_portrait',
        isSplit: true,
    },
    {
        id: 6,
        image: assets.handshake,
        alt: 'contact.explore.handshake',
        isSplit: false,
    },
];

const filterCardsById = (ids: number | Array<number>): ExploreCardInterface[] =>
    cards.filter((card: ExploreCardInterface) =>
        Array.isArray(ids) ? ids.includes(card.id) : card.id === ids,
    );
</script>

<template>
    <section class="w-full bg-canvas pt-16 pb-12" id="explore-real-state">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <ExploreCard
                    v-for="card in filterCardsById([1, 2, 3])"
                    :key="card.id"
                    :card="card"
                    class="mb-4 md:mb-0"
                />
                <div
                    class="flex h-auto flex-col space-y-4 space-x-0 md:h-64 md:flex-row md:space-y-0 md:space-x-4"
                >
                    <ExploreCard
                        v-for="card in filterCardsById([4, 5])"
                        :key="card.id"
                        :card="card"
                    />
                </div>
                <ExploreCard
                    v-for="card in filterCardsById(6)"
                    :key="card.id"
                    :card="card"
                    class="order-3 md:order-4"
                />
                <div
                    class="order-4 mt-8 flex h-auto flex-col md:order-3 md:h-64"
                >
                    <ThreeStars />

                    <h2 class="mt-2 text-2xl font-medium text-ink md:text-3xl">
                        {{ t('contact.explore.title') }}
                    </h2>

                    <p
                        class="mt-8 text-base leading-relaxed text-shade-400 md:text-lg md:leading-7"
                    >
                        {{ t('contact.explore.description') }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
