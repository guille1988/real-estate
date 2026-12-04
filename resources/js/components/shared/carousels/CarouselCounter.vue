<script setup lang="ts">
import { t } from '@/lib/translations';
import type { CarouselCounterScreenInterface } from '@/types/app/interfaces/CarouselCounterScreenInterface';

const { currentIndex, total }: { currentIndex: number; total: number } =
    defineProps<{
        currentIndex: number;
        total: number;
    }>();

/*
 * The cards a row shows on each screen, as the width classes of the cards of the
 * carousels that use this counter (w-full md:w-1/2 lg:w-1/3 3xl:w-1/4 4xl:w-1/5)
 * say. The CSS shows the number of the current screen, so the server renders the
 * right one before the carousel measures anything.
 */
const screens: CarouselCounterScreenInterface[] = [
    { cards: 1, visibility: 'md:hidden' },
    { cards: 2, visibility: 'hidden md:inline lg:hidden' },
    { cards: 3, visibility: 'hidden lg:inline 3xl:hidden' },
    { cards: 4, visibility: 'hidden 3xl:inline 4xl:hidden' },
    { cards: 5, visibility: 'hidden 4xl:inline' },
];

const padded = (number: number): string => number.toString().padStart(2, '0');

const lastVisibleCard = (cards: number): string =>
    padded(Math.min(currentIndex + cards, total));
</script>

<template>
    <p class="text-xs text-shade-400 md:text-sm">
        <span
            v-for="screen in screens"
            :key="screen.cards"
            :class="screen.visibility"
        >
            {{
                t('shared.carousel.counter', {
                    current: lastVisibleCard(screen.cards),
                    total: padded(total),
                })
            }}
        </span>
    </p>
</template>
