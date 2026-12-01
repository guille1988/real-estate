<script setup lang="ts">
import Gallery from '@/components/property-details/gallery/Gallery.vue';
import Inquire from '@/components/property-details/inquire/Inquire.vue';
import Pricing from '@/components/property-details/pricing/Pricing.vue';
import Faq from '@/components/shared/faq/Faq.vue';
import type { ShowPropertyInterface } from '@/types/app/interfaces/ShowPropertyInterface';

defineProps<{
    property: ShowPropertyInterface;
}>();
</script>

<template>
    <Gallery :property="property" />
    <Inquire :property-uuid="property.uuid" :title="property.title" />
    <Pricing
        :title="property.title"
        :price="property.price"
        :pricingDetails="property.pricingDetails"
    />
    <Faq />
</template>
