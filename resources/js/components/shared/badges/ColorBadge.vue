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
        :class="`inline-flex items-center rounded-md bg-${color}-100 px-2 py-1 text-xs font-medium uppercase text-${color}-700 ring-1 ring-${color}-600/30 ring-inset dark:bg-${color}-900/30 dark:text-${color}-400 dark:ring-${color}-500/50`"
    >
        <slot />
    </span>
</template>
