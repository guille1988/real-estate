<script setup lang="ts">
import PropertyController from '@/actions/App/Http/Controllers/PropertyController';
import ServiceController from '@/actions/App/Http/Controllers/ServiceController';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import ElevateExperienceCard from '@/components/services/elevate-experience/ElevateExperienceCard.vue';
import { t } from '@/lib/translations';
import type { HeroSectionCardInterface } from '@/types/app/interfaces/HeroSectionCardInterface';

const getServiceSection = (section: string): string =>
    ServiceController.url() + section;

const cards: HeroSectionCardInterface[] = [
    {
        id: 1,
        url: PropertyController.index.url(),
        icon: 'HouseIcon',
        description: 'services.elevate.cards.find_home',
    },
    {
        id: 2,
        url: getServiceSection('#unlock-property-value'),
        icon: 'DollarSignIcon',
        description: 'services.elevate.cards.property_value',
    },
    {
        id: 3,
        url: getServiceSection('#effortless-property-management'),
        icon: 'BuildingIcon',
        description: 'services.elevate.cards.property_management',
    },
    {
        id: 4,
        url: getServiceSection('#smart-investments'),
        icon: 'LampIcon',
        description: 'services.elevate.cards.smart_investments',
    },
];
</script>

<template>
    <section class="w-full bg-canvas py-8 text-ink" id="elevate-experience">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-12 max-w-3xl">
                <ThreeStars />
                <h2 class="mb-4 text-3xl font-medium">
                    {{ t('services.elevate.title') }}
                </h2>
                <p class="text-shade-400">
                    {{ t('services.elevate.description') }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <ElevateExperienceCard
                    v-for="card in cards"
                    :key="card.id"
                    :card="card"
                />
            </div>
        </div>
    </section>
</template>
