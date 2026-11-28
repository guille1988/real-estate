<template>
    <Layout>
        <HeroSection :blue-building="assets.blueBuilding" />
        <FeaturedProperties :properties="properties" />
        <ClientTestimonials :testimonials="testimonials" />
        <Faq :faq="faq" />
    </Layout>
</template>

<script setup lang="ts">
import ClientTestimonials from '@/components/home/client-testimonials/ClientTestimonials.vue';
import FeaturedProperties from '@/components/home/featured-properties/FeaturedProperties.vue';
import HeroSection from '@/components/home/hero-section/HeroSection.vue';
import Layout from '@/components/layout/Layout.vue';
import Faq from '@/components/shared/faq/Faq.vue';
import type { FaqInterface } from '@/types/app/interfaces/FaqInterface';
import type { HomeAssetsInterface } from '@/types/app/interfaces/HomeAssetsInterface';
import type { IndexPropertyPaginatedInterface } from '@/types/app/interfaces/IndexPropertyPaginatedInterface';
import type { TestimonialInterface } from '@/types/app/interfaces/TestimonialInterface';

defineProps<{
    assets: HomeAssetsInterface;
    properties: IndexPropertyPaginatedInterface;
    testimonials: TestimonialInterface[];
    faq: FaqInterface[];
}>();
</script>
