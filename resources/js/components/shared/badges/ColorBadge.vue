<script setup lang="ts">
/*
 * The colors are built from a name at runtime, so the safelist of
 * resources/css/app.css lists the classes each color needs.
 */
const { color }: { color: string } = defineProps<{
    color: string;
}>();
</script>

<template>
    <span
        :class="`inline-flex items-center rounded-md bg-${color}-900/30 px-2 py-1 text-xs font-medium uppercase text-${color}-400 ring-1 ring-inset ring-${color}-500/50`"
    >
        <slot />
    </span>
</template>
