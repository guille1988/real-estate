<template>
    <section
        class="w-full max-w-full overflow-x-hidden bg-black py-8 text-white"
        id="clients"
    >
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-12 max-w-3xl md:mb-16">
                <ThreeStars />
                <h2 class="mb-6 text-2xl font-bold md:text-3xl">
                    Our Valued Clients
                </h2>
                <p class="leading-relaxed text-gray-400">
                    At Real estate, we have had the privilege of working with a
                    diverse range of clients across various industries. Here are
                    some of the clients we've had the pleasure of serving.
                </p>
            </div>

            <div class="mb-8 overflow-hidden">
                <Transition
                    appear
                    enter-active-class="transition-opacity duration-200 ease-out"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="transition-opacity duration-200 ease-in"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        ref="sliderTrack"
                        class="flex transition-transform duration-500 ease-in-out"
                        :style="{
                            transform: `translateX(-${translateX}px)`,
                        }"
                    >
                        <div
                            v-for="card in clients"
                            :key="card.uuid"
                            class="flex-shrink-0 pr-6"
                            :class="{
                                'w-full': screenSize === ScreenSizeEnum.Mobile,
                                'w-1/2':
                                    screenSize === ScreenSizeEnum.Tablet ||
                                    screenSize === ScreenSizeEnum.Desktop,
                            }"
                            ref="slideItems"
                        >
                            <ClientCard :card="card" />
                        </div>
                    </div>
                </Transition>
            </div>

            <div class="flex justify-end">
                <div class="flex gap-2">
                    <button
                        class="border border-gray-800 p-1.5 transition-colors duration-300 md:p-2"
                        :class="{
                            'hover:bg-gray-800': canGoBack,
                            'cursor-not-allowed opacity-50': !canGoBack,
                        }"
                        @click="previousSlide"
                        :disabled="!canGoBack"
                        aria-label="Previous slide"
                    >
                        <ChevronIcon :direction="ChevronDirectionEnum.Left" />
                    </button>
                    <button
                        class="border border-gray-800 p-1.5 transition-colors duration-300 md:p-2"
                        :class="{
                            'hover:bg-gray-800': canGoForward,
                            'cursor-not-allowed opacity-50': !canGoForward,
                        }"
                        @click="nextSlide"
                        :disabled="!canGoForward"
                        aria-label="Next slide"
                    >
                        <ChevronIcon :direction="ChevronDirectionEnum.Right" />
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup lang="ts">
import ClientCard from '@/Components/About/Clients/ClientCard.vue';
import ChevronIcon from '@/Components/Icons/ChevronIcon.vue';
import ThreeStars from '@/Components/Icons/ThreeStarsIcon.vue';
import { useCarousel } from '@/Composables/useCarousel';
import { ChevronDirectionEnum } from '@/Types/App/Enums/ChevronDirectionEnum';
import { ScreenSizeEnum } from '@/Types/App/Enums/ScreenSizeEnum';
import { CarouselInterface } from '@/Types/App/Interfaces/CarouselInterface';
import { ClientInterface } from '@/Types/App/Interfaces/ClientInterface';

const { clients }: { clients: ClientInterface[] } = defineProps<{
    clients: ClientInterface[];
}>();

const {
    sliderTrack,
    slideItems,
    translateX,
    screenSize,
    canGoBack,
    canGoForward,
    nextSlide,
    previousSlide,
}: CarouselInterface = useCarousel({
    itemCount: (): number => clients.length,
    cardsPerScreen: {
        [ScreenSizeEnum.Mobile]: 1,
        [ScreenSizeEnum.Tablet]: 2,
        [ScreenSizeEnum.Desktop]: 2,
    },
});
</script>
