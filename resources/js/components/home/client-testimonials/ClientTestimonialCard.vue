<script setup lang="ts">
import StarIcon from '@/components/icons/StarIcon.vue';
import type { TestimonialInterface } from '@/types/app/interfaces/TestimonialInterface';

const { card }: { card: TestimonialInterface } = defineProps<{
    card: TestimonialInterface;
}>();
</script>

<template>
    <div
        class="rounded-xl border border-shade-800 bg-shade-900/50 p-6 transition-all duration-300 hover:-translate-y-1 hover:border-purple-900/30 hover:shadow-lg hover:shadow-purple-900/20"
    >
        <div class="mb-4 flex gap-1">
            <StarIcon
                v-for="star in 5"
                :key="star"
                class="h-5 w-5 fill-current text-yellow-600 dark:text-yellow-400"
            />
        </div>

        <h3 class="mb-4 text-xl font-semibold">{{ card.title }}</h3>
        <p class="mb-6 text-shade-400">
            {{ card.description }}
        </p>

        <div class="flex items-center gap-3">
            <img
                :src="card.thumbnail"
                loading="lazy"
                decoding="async"
                :alt="card.name"
                class="h-10 w-10 rounded-full object-cover"
            />
            <div>
                <h4 class="font-semibold">{{ card.name }}</h4>
                <p class="text-sm text-shade-400">{{ card.location }}</p>
            </div>
        </div>
    </div>
</template>
