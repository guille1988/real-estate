<template>
    <Layout>
        <ElevateExperience />
        <UnlockPropertyValue />
        <EffortlessPropertyManagement />
        <SmartInvestments />
    </Layout>
</template>

<script setup lang="ts">
import Layout from '@/components/layout/Layout.vue';
import EffortlessPropertyManagement from '@/components/services/effortless-property-management/EffortlessPropertyManagement.vue';
import ElevateExperience from '@/components/services/elevate-experience/ElevateExperience.vue';
import SmartInvestments from '@/components/services/smart-investments/SmartInvestments.vue';
import UnlockPropertyValue from '@/components/services/unlock-property-value/UnlockPropertyValue.vue';
</script>
