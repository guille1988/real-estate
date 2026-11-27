<template>
    <section
        class="bg-black py-8 pb-4 text-white md:py-8 md:pb-4"
        id="testimonials"
    >
        <div class="container mx-auto px-4">
            <div
                class="mb-8 flex flex-col gap-6 md:mb-12 md:flex-row md:items-start md:justify-between"
            >
                <div class="max-w-2xl">
                    <ThreeStars />
                    <div class="mb-4 flex items-center gap-2">
                        <h2 class="text-2xl font-bold md:text-3xl">
                            What Our Clients Say
                        </h2>
                    </div>

                    <p
                        class="whitespace-normal text-sm text-gray-400 md:text-base lg:whitespace-nowrap"
                    >
                        Read the success stories and heartfelt testimonials from
                        our valued clients. Discover why they chose Real estate
                        for their real estate needs.
                    </p>
                </div>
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
                            v-for="testimonial in testimonials"
                            :key="testimonial.uuid"
                            class="flex-shrink-0 pr-4 md:pr-6"
                            :class="{
                                'w-full': screenSize === ScreenSizeEnum.Mobile,
                                'w-1/2': screenSize === ScreenSizeEnum.Tablet,
                                'w-1/3': screenSize === ScreenSizeEnum.Desktop,
                            }"
                            ref="slideItems"
                        >
                            <ClientTestimonialCard :card="testimonial" />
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
import ClientTestimonialCard from '@/Components/Home/ClientTestimonials/ClientTestimonialCard.vue';
import ChevronIcon from '@/Components/Icons/ChevronIcon.vue';
import ThreeStars from '@/Components/Icons/ThreeStarsIcon.vue';
import { useCarousel } from '@/Composables/useCarousel';
import { ChevronDirectionEnum } from '@/Types/App/Enums/ChevronDirectionEnum';
import { ScreenSizeEnum } from '@/Types/App/Enums/ScreenSizeEnum';
import { CarouselInterface } from '@/Types/App/Interfaces/CarouselInterface';
import { TestimonialInterface } from '@/Types/App/Interfaces/TestimonialInterface';

const { testimonials }: { testimonials: TestimonialInterface[] } = defineProps<{
    testimonials: TestimonialInterface[];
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
    itemCount: (): number => testimonials.length,
    cardsPerScreen: {
        [ScreenSizeEnum.Mobile]: 1,
        [ScreenSizeEnum.Tablet]: 2,
        [ScreenSizeEnum.Desktop]: 3,
    },
});
</script>
