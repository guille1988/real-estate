<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

import DashboardController from '@/actions/App/Http/Controllers/Admin/DashboardController';
import RealEstateIcon from '@/components/icons/RealEstateIcon.vue';

const appName: string = import.meta.env.VITE_APP_NAME || 'Laravel';
</script>

<template>
    <Link
        :href="DashboardController.url()"
        class="flex h-16 shrink-0 items-center"
    >
        <RealEstateIcon />
        &nbsp;&nbsp;&nbsp;&nbsp;
        <b class="text-lg font-black text-ink"> {{ appName }} </b>
    </Link>
</template>
