<script setup lang="ts">
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import GetInTouchCard from '@/components/contact/get-in-touch/GetInTouchCard.vue';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import { t } from '@/lib/translations';
import type { GetInTouchCardInterface } from '@/types/app/interfaces/GetInTouchCardInterface';

const cards: ComputedRef<GetInTouchCardInterface[]> = computed(
    (): GetInTouchCardInterface[] => [
        {
            id: 1,
            link: 'mailto:info@realestate.com',
            icon: 'EmailIcon',
            label: 'info@realestate.com',
        },
        {
            id: 2,
            link: 'tel:+11234567890',
            icon: 'PhoneIcon',
            label: '+1(123) 456-7890',
        },
        {
            id: 3,
            link: 'https://maps.app.goo.gl/WiF8c82wfXatGE7k8',
            icon: 'LocalizationIcon',
            label: t('contact.get_in_touch.main_headquarters'),
        },
        {
            id: 4,
            link: 'https://www.linkedin.com',
            icon: 'LinkedinIcon',
            label: 'LinkedIn',
        },
    ],
);
</script>

<template>
    <section class="w-full bg-canvas py-16 text-ink" id="get-in-touch">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-12 max-w-3xl">
                <ThreeStars />
                <h2 class="mb-4 text-3xl font-medium">
                    {{ t('contact.get_in_touch.title') }}
                </h2>
                <p class="text-shade-400">
                    {{ t('contact.get_in_touch.description') }}
                </p>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <GetInTouchCard
                    v-for="card in cards"
                    :key="card.id"
                    :card="card"
                />
            </div>
        </div>
    </section>
</template>
