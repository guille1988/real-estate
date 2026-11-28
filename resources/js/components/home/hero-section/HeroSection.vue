<template>
    <section class="relative overflow-hidden bg-black text-white">
        <div class="container mx-auto px-4 py-6 lg:py-8">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-2">
                <div>
                    <h1
                        class="mb-4 text-4xl leading-tight font-bold md:text-5xl md:leading-none lg:text-6xl"
                    >
                        Discover Your Dream Property with Real estate
                    </h1>
                    <p class="mb-6 max-w-lg text-gray-300">
                        Your journey to finding the perfect property begins
                        here. Explore our listings to find the home that matches
                        your dreams.
                    </p>

                    <div class="mb-10 flex flex-wrap gap-4">
                        <button
                            class="rounded-md border border-gray-600 px-6 py-3 transition hover:bg-gray-800"
                            @click="openModal()"
                        >
                            Learn More
                        </button>
                        <Link prefetch :href="sectionUrl('search-property')">
                            <button
                                class="rounded-md bg-purple-600 px-6 py-3 transition hover:bg-purple-700"
                            >
                                Browse Properties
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
                        alt="Modern blue building"
                        class="h-auto w-full object-contain"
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

    <HeroSectionModal v-model="showModal" />
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';

import HeroSectionModal from '@/components/home/hero-section/hero-section-modal/HeroSectionModal.vue';
import HeroSectionCard from '@/components/home/hero-section/HeroSectionCard.vue';
import StatsCard from '@/components/home/hero-section/StatsCard.vue';
import { sectionUrl } from '@/lib/section';
import type { HeroSectionCardInterface } from '@/types/app/interfaces/HeroSectionCardInterface';
import type { StatCardInterface } from '@/types/app/interfaces/StatCardInterface';

defineProps<{
    blueBuilding: string;
}>();

const statCards: StatCardInterface[] = [
    {
        id: 1,
        stat: '100+',
        description: 'Happy Customers',
    },
    {
        id: 2,
        stat: '10k+',
        description: 'Properties For Clients',
    },
    {
        id: 3,
        stat: '16+',
        description: 'Years Of Experience',
    },
];

const heroCards: HeroSectionCardInterface[] = [
    {
        id: 1,
        url: sectionUrl('search-property'),
        icon: 'HouseIcon',
        description: 'Find Your Dream Home',
    },
    {
        id: 2,
        url: sectionUrl('unlock-property-value'),
        icon: 'DollarSignIcon',
        description: 'Unlock Property Value',
    },
    {
        id: 3,
        url: sectionUrl('effortless-property-management'),
        icon: 'BuildingIcon',
        description: 'Effortless Property Management',
    },
    {
        id: 4,
        url: sectionUrl('smart-investments'),
        icon: 'LampIcon',
        description: 'Smart Investments, Informed Decisions',
    },
];

const showModal: Ref<boolean> = ref<boolean>(false);
const openModal = (): void => {
    showModal.value = true;
};
</script>
