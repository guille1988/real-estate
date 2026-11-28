<template>
    <Layout>
        <GetInTouch />
        <LetsConnect :inquiry-types="inquiryTypes" :sources="sources" />
        <OfficeLocations :office-locations="officeLocations" />
        <Explore :assets="assets" />
    </Layout>
</template>

<script setup lang="ts">
import Explore from '@/components/contact/explore/Explore.vue';
import GetInTouch from '@/components/contact/get-in-touch/GetInTouch.vue';
import LetsConnect from '@/components/contact/lets-connect/LetsConnect.vue';
import OfficeLocations from '@/components/contact/office-locations/OfficeLocations.vue';
import Layout from '@/components/layout/Layout.vue';
import type { ContactMessageInquiryTypeEnum } from '@/types/app/enums/ContactMessageInquiryTypeEnum';
import type { ContactMessageSourceEnum } from '@/types/app/enums/ContactMessageSourceEnum';
import type { ContactAssetsInterface } from '@/types/app/interfaces/ContactAssetsInterface';
import type { OfficeLocationInterface } from '@/types/app/interfaces/OfficeLocationInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    assets: ContactAssetsInterface;
    officeLocations: OfficeLocationInterface[];
    inquiryTypes: OptionInterface<ContactMessageInquiryTypeEnum>[];
    sources: OptionInterface<ContactMessageSourceEnum>[];
}>();
</script>
