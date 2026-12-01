<script setup lang="ts">
defineProps<{
    text: string | number;
}>();
</script>

<template>
    <td class="px-4 py-5 text-sm whitespace-nowrap text-shade-400">
        <div class="text-ink">
            {{ text }}
        </div>
    </td>
</template>
