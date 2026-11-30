<script setup lang="ts">
import SocialLinkIcon from '@/components/icons/SocialLinkIcon.vue';
import type { SocialLinkInterface } from '@/types/app/interfaces/SocialLinkInterface';

const { socialLink }: { socialLink: SocialLinkInterface } = defineProps<{
    socialLink: SocialLinkInterface;
}>();
</script>

<template>
    <a
        :href="socialLink.url"
        target="_blank"
        rel="noopener noreferrer"
        :aria-label="socialLink.label"
        class="text-gray-400 hover:text-white"
    >
        <SocialLinkIcon :icon="socialLink.icon" />
    </a>
</template>
