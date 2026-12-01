<script setup lang="ts">
import ColorBadge from '@/components/shared/badges/ColorBadge.vue';
const {
    badge,
    mapping,
    label,
}: {
    badge: string;
    mapping?: Record<string, string> | undefined;
    label?: string | undefined;
} = defineProps<{
    badge: string;
    mapping?: Record<string, string>;
    label?: string;
}>();

const getColor = (): string => {
    if (mapping && mapping[badge]) {
        return mapping[badge];
    }

    return 'green';
};

const getBadge = (): string => (label ?? badge).replace(/_/g, ' ');
</script>

<template>
    <td class="px-4 py-5 text-sm whitespace-nowrap text-shade-400">
        <ColorBadge :color="getColor()">{{ getBadge() }}</ColorBadge>
    </td>
</template>
