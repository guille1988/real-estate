<script setup lang="ts">
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import { t } from '@/lib/translations';
import type { PricingCardInterface } from '@/types/app/interfaces/PricingCardInterface';

import PricingCard from './PricingCard.vue';

defineProps<{
    title: string;
    price: string;
    pricingDetails: PricingCardInterface[];
}>();
</script>

<template>
    <section class="w-full bg-canvas py-8 text-ink">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-10 max-w-4xl">
                <ThreeStars />
                <h2 class="mb-4 text-3xl font-medium">
                    {{ t('property.pricing.title') }}
                </h2>
                <p class="mb-6 text-shade-400">
                    {{ t('property.pricing.description', { title }) }}
                </p>

                <div
                    class="mb-10 border border-shade-neutral-700 bg-shade-neutral-900/50 p-4"
                >
                    <p class="text-sm text-shade-400">
                        <span class="font-semibold">{{
                            t('property.pricing.note')
                        }}</span>
                        {{ t('property.pricing.note_text') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div>
                    <h3 class="mb-2 text-sm text-shade-400 uppercase">
                        {{ t('property.pricing.listing_price') }}
                    </h3>
                    <p class="text-3xl font-medium">
                        {{ price }}
                    </p>
                </div>

                <div class="space-y-8 md:col-span-2">
                    <PricingCard
                        v-for="(card, cardIndex) in pricingDetails"
                        :key="cardIndex"
                        :card="card"
                    />
                </div>
            </div>
        </div>
    </section>
</template>
