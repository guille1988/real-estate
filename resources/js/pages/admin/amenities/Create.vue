<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Create :properties="properties" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Create from '@/components/admin/amenities/Create.vue';
import Layout from '@/components/admin/layout/Layout.vue';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    properties: OptionInterface<number | string>[];
}>();
</script>
