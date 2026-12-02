<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';

import HeroSectionCard from '@/components/home/hero-section/HeroSectionCard.vue';
import StatsCard from '@/components/home/hero-section/StatsCard.vue';
import ContentModal from '@/components/shared/modals/content-modal/ContentModal.vue';
import { sectionUrl } from '@/lib/section';
import { content, t } from '@/lib/translations';
import type { HeroSectionCardInterface } from '@/types/app/interfaces/HeroSectionCardInterface';
import type { StatCardInterface } from '@/types/app/interfaces/StatCardInterface';

defineProps<{
    blueBuilding: string;
}>();

const statCards: StatCardInterface[] = [
    {
        id: 1,
        stat: '100+',
        description: 'home.hero.stats.customers',
    },
    {
        id: 2,
        stat: '10k+',
        description: 'home.hero.stats.properties',
    },
    {
        id: 3,
        stat: '16+',
        description: 'home.hero.stats.experience',
    },
];

const heroCards: HeroSectionCardInterface[] = [
    {
        id: 1,
        url: sectionUrl('search-property'),
        icon: 'HouseIcon',
        description: 'home.hero.cards.find_home',
    },
    {
        id: 2,
        url: sectionUrl('unlock-property-value'),
        icon: 'DollarSignIcon',
        description: 'home.hero.cards.property_value',
    },
    {
        id: 3,
        url: sectionUrl('effortless-property-management'),
        icon: 'BuildingIcon',
        description: 'home.hero.cards.property_management',
    },
    {
        id: 4,
        url: sectionUrl('smart-investments'),
        icon: 'LampIcon',
        description: 'home.hero.cards.smart_investments',
    },
];

const showModal: Ref<boolean> = ref<boolean>(false);
const openModal = (): void => {
    showModal.value = true;
};
</script>

<template>
    <section class="relative overflow-hidden bg-canvas text-ink">
        <div class="container mx-auto px-4 py-6 lg:py-8">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-2">
                <div>
                    <h1
                        class="mb-4 text-4xl leading-tight font-bold md:text-5xl md:leading-none lg:text-6xl"
                    >
                        {{ t('home.hero.title') }}
                    </h1>
                    <p class="mb-6 max-w-lg text-shade-300">
                        {{ t('home.hero.description') }}
                    </p>

                    <div class="mb-10 flex flex-wrap gap-4">
                        <button
                            class="rounded-md border border-shade-600 px-6 py-3 transition hover:bg-shade-800"
                            @click="openModal()"
                        >
                            {{ t('home.hero.learn_more') }}
                        </button>
                        <Link prefetch :href="sectionUrl('search-property')">
                            <button
                                class="rounded-md bg-purple-600 px-6 py-3 text-white transition hover:bg-purple-700"
                            >
                                {{ t('home.hero.browse') }}
                            </button>
                        </Link>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <StatsCard
                            v-for="statCard in statCards"
                            :card="statCard"
                            :key="statCard.id"
                        />
                    </div>
                </div>

                <div class="relative hidden lg:block">
                    <img
                        :src="blueBuilding"
                        :alt="t('home.hero.image')"
                        class="h-auto w-full rounded-2xl object-contain shadow-xl shadow-purple-900/25 dark:shadow-none"
                    />
                </div>
            </div>

            <div
                class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"
            >
                <HeroSectionCard
                    v-for="heroCard in heroCards"
                    :key="heroCard.id"
                    :card="heroCard"
                />
            </div>
        </div>
    </section>

    <ContentModal
        v-model="showModal"
        :title="content('modals').hero.title"
        :items="content('modals').hero.items"
    />
</template>
