<script setup lang="ts">
defineProps<{
    text: string | number;
}>();
</script>

<template>
    <td class="px-4 py-5 text-sm whitespace-nowrap text-gray-400">
        <div class="text-white">
            {{ text }}
        </div>
    </td>
</template>
