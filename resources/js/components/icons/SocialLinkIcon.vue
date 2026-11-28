<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        :class="getClass()"
    >
        <component :is="getComponent()" />
    </svg>
</template>

<script setup lang="ts">
import type { Component } from 'vue';

import FacebookPath from '@/components/icons/paths/FacebookPath.vue';
import LinkedinPath from '@/components/icons/paths/LinkedinPath.vue';
import XPath from '@/components/icons/paths/XPath.vue';
import YoutubePath from '@/components/icons/paths/YoutubePath.vue';
import { SocialLinkIconEnum } from '@/types/app/enums/SocialLinkIconEnum';

const { icon }: { icon: SocialLinkIconEnum } = defineProps<{
    icon: SocialLinkIconEnum;
}>();

const getComponent = (): Component => {
    const paths: Record<SocialLinkIconEnum, Component> = {
        [SocialLinkIconEnum.Facebook]: FacebookPath,
        [SocialLinkIconEnum.Linkedin]: LinkedinPath,
        [SocialLinkIconEnum.X]: XPath,
        [SocialLinkIconEnum.Youtube]: YoutubePath,
    };

    return paths[icon];
};

const getClass = (): string => {
    const width = icon === SocialLinkIconEnum.X ? '4' : '5';

    return `h-5 w-${width}`;
};
</script>
