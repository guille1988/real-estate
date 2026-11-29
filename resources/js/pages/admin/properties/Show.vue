<script setup lang="ts">
import Show from '@/components/admin/properties/Show.vue';
import type { ShowPropertyInterface } from '@/types/admin/interfaces/ShowPropertyInterface';

defineProps<{
    property: ShowPropertyInterface;
}>();
</script>

<template>
    <Show :property="property" />
</template>
