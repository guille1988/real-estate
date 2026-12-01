<script setup lang="ts">
import ClientTestimonials from '@/components/home/client-testimonials/ClientTestimonials.vue';
import FeaturedProperties from '@/components/home/featured-properties/FeaturedProperties.vue';
import HeroSection from '@/components/home/hero-section/HeroSection.vue';
import Faq from '@/components/shared/faq/Faq.vue';
import type { HomeAssetsInterface } from '@/types/app/interfaces/HomeAssetsInterface';
import type { IndexPropertyPaginatedInterface } from '@/types/app/interfaces/IndexPropertyPaginatedInterface';

defineProps<{
    assets: HomeAssetsInterface;
    properties: IndexPropertyPaginatedInterface;
    testimonialPhotos: Record<string, string>;
}>();
</script>

<template>
    <HeroSection :blue-building="assets.blueBuilding" />
    <FeaturedProperties :properties="properties" />
    <ClientTestimonials :photos="testimonialPhotos" />
    <Faq />
</template>
