<template>
    <Layout>
        <Gallery :property="property" />
        <Inquire :property-uuid="property.uuid" :title="property.title" />
        <Pricing
            :price="property.price"
            :pricingDetails="property.pricingDetails"
        />
        <Faq :faq="faq" />
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/components/layout/Layout.vue';
import Gallery from '@/components/property-details/gallery/Gallery.vue';
import Inquire from '@/components/property-details/inquire/Inquire.vue';
import Pricing from '@/components/property-details/pricing/Pricing.vue';
import Faq from '@/components/shared/faq/Faq.vue';
import type { FaqInterface } from '@/types/app/interfaces/FaqInterface';
import type { ShowPropertyInterface } from '@/types/app/interfaces/ShowPropertyInterface';

defineProps<{
    property: ShowPropertyInterface;
    faq: FaqInterface[];
}>();
</script>
